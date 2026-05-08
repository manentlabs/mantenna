<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\Akun;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class NeracaController extends Controller
{

    private array $descendantCache = [];

    private function getDescendantIds(int $parentId): array
    {
        if (isset($this->descendantCache[$parentId])) {
            return $this->descendantCache[$parentId];
        }
        $ids      = [$parentId];
        $children = Akun::where('parent_id', $parentId)->pluck('id')->toArray();
        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDescendantIds($childId));
        }
        return $this->descendantCache[$parentId] = $ids;
    }

    private function resetCache(): void
    {
        $this->descendantCache = [];
    }

    private function getSaldo(int $akunId, ?string $dari, ?string $sampai, bool $normalDebet = true): float
    {
        $ids = $this->getDescendantIds($akunId);

        $query = Jurnal::whereIn('akun_id', $ids)
            ->when($dari,   fn($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('tanggal', '<=', $sampai));

        $debet  = (float) (clone $query)->sum('debet');
        $kredit = (float) (clone $query)->sum('kredit');

        // Jumlahkan pajak semua leaf di bawah akun ini
        $pajak  = (float) Akun::whereIn('id', $ids)->sum('pajak');

        $saldo = $normalDebet ? ($debet - $kredit) : ($kredit - $debet);

        // Pajak mengurangi saldo (nilai absolut pajak selalu positif di DB)
        return $saldo - $pajak;
    }

    private function getSaldoAwal(int $akunId): float
    {
        $ids = $this->getDescendantIds($akunId);
        return (float) Akun::whereIn('id', $ids)->sum('saldo_awal');
    }

    private function getSHU(?string $dari, ?string $sampai): float
    {
        $totalPendapatan = 0.0;
        foreach (Akun::whereNull('parent_id')->where('tipe_akun', 'pendapatan')->get() as $akun) {
            $totalPendapatan += $this->getSaldo($akun->id, $dari, $sampai, false);
        }

        $totalBeban = 0.0;
        foreach (Akun::whereNull('parent_id')->where('tipe_akun', 'beban')->get() as $akun) {
            $totalBeban += $this->getSaldo($akun->id, $dari, $sampai, true);
        }

        return $totalPendapatan - $totalBeban;
    }

    private function getSHUAwal(): float
    {
        $totalPendapatan = 0.0;
        foreach (Akun::whereNull('parent_id')->where('tipe_akun', 'pendapatan')->get() as $akun) {
            $totalPendapatan += $this->getSaldoAwal($akun->id);
        }

        $totalBeban = 0.0;
        foreach (Akun::whereNull('parent_id')->where('tipe_akun', 'beban')->get() as $akun) {
            $totalBeban += $this->getSaldoAwal($akun->id);
        }

        return $totalPendapatan - $totalBeban;
    }

    private function buildNode(Akun $akun, ?string $dari, ?string $sampai, bool $normalDebet): array
    {
        $children = Akun::where('parent_id', $akun->id)->orderBy('kode_akun')->get();

        if ($children->isEmpty()) {
            // Leaf: hitung langsung
            return [
                'id'           => $akun->id,
                'kode_akun'    => $akun->kode_akun,
                'nama_akun'    => $akun->nama_akun,
                'children'     => [],
                'total'        => $this->getSaldo($akun->id, $dari, $sampai, $normalDebet),
                'total_awal'   => (float) $akun->saldo_awal,
                'is_leaf'      => true,
            ];
        }

        // Parent: rekursi
        $childNodes = [];
        foreach ($children as $child) {
            $childNodes[] = $this->buildNode($child, $dari, $sampai, $normalDebet);
        }

        return [
            'id'         => $akun->id,
            'kode_akun'  => $akun->kode_akun,
            'nama_akun'  => $akun->nama_akun,
            'children'   => $childNodes,
            'total'      => array_sum(array_column($childNodes, 'total')),
            'total_awal' => array_sum(array_column($childNodes, 'total_awal')),
            'is_leaf'    => false,
        ];
    }

	private function flattenLeaves(array $nodes, int $depth = 0, bool $skipSelf = false): array
	{
		$result = [];
		foreach ($nodes as $node) {
			if ($skipSelf) {
				$result = array_merge($result, $this->flattenLeaves($node['children'], $depth));
				$skipSelf = false;
				continue;
			}

			if ($node['is_leaf']) {
				// ✅ Skip akun leaf yang total berjalan & total awal keduanya nol
				if ($node['total'] == 0 && $node['total_awal'] == 0) {
					continue;
				}

				$result[] = [
					'id'         => $node['id'],
					'kode_akun'  => $node['kode_akun'],
					'nama_akun'  => $node['nama_akun'],
					'total'      => $node['total'],
					'total_awal' => $node['total_awal'],
					'depth'      => $depth,
					'is_parent'  => false,
				];
			} else {
				$children = $this->flattenLeaves($node['children'], $depth + 1);

				// ✅ Skip sub-heading (non-leaf) jika seluruh anaknya juga kosong
				if (empty($children)) {
					continue;
				}

				$result[] = [
					'id'         => $node['id'],
					'kode_akun'  => $node['kode_akun'],
					'nama_akun'  => $node['nama_akun'],
					'total'      => null,
					'total_awal' => null,
					'depth'      => $depth,
					'is_parent'  => true,
				];
				$result = array_merge($result, $children);
			}
		}
		return $result;
	}

    private function buildSeksi(string $tipe, ?string $dari, ?string $sampai, bool $normalDebet = true): array
    {
        $roots = Akun::whereNull('parent_id')
            ->where('tipe_akun', $tipe)
            ->orderBy('kode_akun')
            ->get();

        if ($roots->isEmpty()) {
            return ['groups' => [], 'total' => 0.0, 'total_awal' => 0.0];
        }

        $groups = [];

        foreach ($roots as $root) {
            $subGrups = Akun::where('parent_id', $root->id)->orderBy('kode_akun')->get();

            if ($subGrups->isEmpty()) {
                // Root langsung punya leaf — flatten children saja, skip root node itu sendiri
                $node        = $this->buildNode($root, $dari, $sampai, $normalDebet);
                $labelJumlah = $root->keterangan ?? 'Jumlah ' . ucwords(strtolower($root->nama_akun));

                $groups[$root->kode_akun] = [
                    'kode_akun'  => $root->kode_akun,
                    'label'      => strtoupper($root->nama_akun),
                    'jumlah'     => $labelJumlah,
                    'rows'       => $this->flattenLeaves($node['is_leaf'] ? [$node] : $node['children']),
                    'total'      => $node['total'],
                    'total_awal' => $node['total_awal'],
                ];
                continue;
            }

            foreach ($subGrups as $subGrup) {
                $node        = $this->buildNode($subGrup, $dari, $sampai, $normalDebet);
                $labelJumlah = $subGrup->keterangan ?? 'Jumlah ' . ucwords(strtolower($subGrup->nama_akun));

                // Flatten: jika sub-grup punya children, langsung ambil children-nya
                // agar sub-grup itu sendiri tidak muncul sebagai baris 'parent' duplikat
                $rows = $node['is_leaf']
                    ? [$node]                    // sub-grup langsung leaf (jarang terjadi)
                    : $this->flattenLeaves($node['children']); // skip sub-grup sendiri

                $groups[$subGrup->kode_akun] = [
                    'kode_akun'  => $subGrup->kode_akun,
                    'label'      => strtoupper($subGrup->nama_akun),
                    'jumlah'     => $labelJumlah,
                    'rows'       => $rows,
                    'total'      => $node['total'],
                    'total_awal' => $node['total_awal'],
                ];
            }
        }

        $groups = array_filter($groups, function ($grup) {
			return !empty($grup['rows']) || $grup['total'] != 0 || $grup['total_awal'] != 0;
		});

		return [
			'groups'     => $groups,
			'total'      => array_sum(array_column($groups, 'total')),
			'total_awal' => array_sum(array_column($groups, 'total_awal')),
		];
    }

    private function buildNeraca(?string $dari, ?string $sampai): array
    {
        $this->resetCache();

        // ── Aktiva ────────────────────────────────────────────────────────────
        $seksiAset      = $this->buildSeksi('aset', $dari, $sampai, true);
        $aset           = $seksiAset['groups'];
        $totalAset      = $seksiAset['total'];
        $totalAsetAwal  = $seksiAset['total_awal'];

        // ── Kewajiban / Hutang ────────────────────────────────────────────────
        $seksiKewajiban      = $this->buildSeksi('kewajiban', $dari, $sampai, false);
        $kewajiban           = $seksiKewajiban['groups'];
        $totalKewajiban      = $seksiKewajiban['total'];
        $totalKewajibanAwal  = $seksiKewajiban['total_awal'];

        // ── Ekuitas / Modal (tanpa SHU) ───────────────────────────────────────
        $seksiModal      = $this->buildSeksi('modal', $dari, $sampai, false);
        $grupModal       = $seksiModal['groups'];
        $totalModal      = $seksiModal['total'];
        $totalModalAwal  = $seksiModal['total_awal'];

        $rowsModal = [];
        foreach ($grupModal as $grup) {
            $rowsModal = array_merge($rowsModal, $grup['rows']);
        }

        // ── SHU ───────────────────────────────────────────────────────────────
        $shu     = $this->getSHU($dari, $sampai);
        $shuAwal = $this->getSHUAwal();

        // ── Totals ────────────────────────────────────────────────────────────
        $totalEkuitas        = $totalModal      + $shu;
        $totalEkuitasAwal    = $totalModalAwal   + $shuAwal;
        $totalKewajibanModal = $totalKewajiban   + $totalEkuitas;
        $totalKewajibanModalAwal = $totalKewajibanAwal + $totalEkuitasAwal;

        return compact(
            'aset',      'totalAset',      'totalAsetAwal',
            'kewajiban', 'totalKewajiban', 'totalKewajibanAwal',
            'grupModal', 'rowsModal',
            'totalModal', 'totalModalAwal',
            'shu',        'shuAwal',
            'totalEkuitas',     'totalEkuitasAwal',
            'totalKewajibanModal', 'totalKewajibanModalAwal'
        );
    }

	public function index(Request $request)
    {
        // 1. Ambil data pengaturan untuk saldo awal mutasi
        $pengaturan = Pengaturan::first();
        $tglAwalMutasi = $pengaturan ? $pengaturan->tgl_awal : Carbon::now()->startOfYear()->toDateString();

        // 2. Tentukan Mode: 'tahunan' atau 'mutasi'
        $mode = $request->get('mode', 'mutasi');

        if ($mode === 'tahunan') {
            // MODE TAHUNAN: Membandingkan akhir tahun ini dengan akhir tahun lalu
            $tahun  = $request->get('tahun', date('Y'));
            $dari   = Carbon::create($tahun, 1, 1)->toDateString();
            $sampai = Carbon::create($tahun, 12, 31)->toDateString();
            
            // Kolom pembanding adalah akhir tahun sebelumnya
            $labelBerjalan   = "31 Desember " . $tahun;
            $labelSebelumnya = "31 Desember " . ($tahun - 1);
            
            // Catatan: buildNeraca Anda menggunakan getSaldoAwal() yang mengambil kolom saldo_awal di tabel akun.
            // Untuk laporan tahunan yang murni, idealnya kolom 'total_awal' diisi saldo akhir tahun lalu.
            $berjalan = $this->buildNeraca($dari, $sampai);
        } else {
            // MODE MUTASI (Default): Membandingkan Saldo Awal (tabel pengaturan) dengan Tanggal Sampai
            $dari   = $tglAwalMutasi; 
            $sampai = $request->filled('sampai') ? $request->sampai : Carbon::now()->toDateString();

            $berjalan = $this->buildNeraca($dari, $sampai);

            $labelBerjalan   = Carbon::parse($sampai)->translatedFormat('d F Y');
            $labelSebelumnya = "Saldo Awal (" . Carbon::parse($tglAwalMutasi)->translatedFormat('d F Y') . ")";
        }

        return view('bendahara.neraca.index', compact(
            'berjalan',
            'labelBerjalan', 'labelSebelumnya',
            'dari', 'sampai', 'mode'
        ));
    }

    public function export(Request $request)
    {
        $pengaturan = Pengaturan::first();
        $tglAwalMutasi = $pengaturan ? $pengaturan->tgl_awal : Carbon::now()->startOfYear()->toDateString();
		$dari = $request->dari;
		$sampai = $request->sampai;
        
        $mode = $request->get('mode', 'mutasi');
        $nomorSurat = $request->get('nomor', '---');
        $tanggalCetak = $request->filled('tanggal')
                        ? Carbon::parse($request->tanggal)->isoFormat('D MMMM Y')
                        : Carbon::now()->isoFormat('D MMMM Y');

        if ($mode === 'tahunan') {
            $tahun  = $request->get('tahun', date('Y'));
            $dari   = Carbon::create($tahun, 1, 1)->toDateString();
            $sampai = Carbon::create($tahun, 12, 31)->toDateString();
            $labelBerjalan   = "31 Desember " . $tahun;
            $labelSebelumnya = "31 Desember " . ($tahun - 1);
        } else {
            $dari   = $tglAwalMutasi;
            $sampai = $request->get('sampai', date('Y-m-d'));
            $labelBerjalan   = Carbon::parse($sampai)->translatedFormat('d F Y');
            $labelSebelumnya = "Saldo Awal (" . Carbon::parse($tglAwalMutasi)->translatedFormat('d F Y') . ")";
        }

        $berjalan = $this->buildNeraca($dari, $sampai);
        $namaFile = 'laporan-neraca-' . $mode . '-' . date('Y-m-d');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.neraca.export-pdf', compact(
                'dari', 'sampai', 'berjalan', 'labelBerjalan', 'labelSebelumnya',
                'nomorSurat', 'tanggalCetak'
            ))->setPaper('a4', 'landscape');
            return $pdf->download($namaFile . '.pdf');
        }

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\NeracaExport(
                    $berjalan,
                    $labelBerjalan, $labelSebelumnya,
                    $nomorSurat, $tanggalCetak
                ),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }
}
<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use App\Models\Transaksi;
use App\Models\RencanaAnggaran;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class RencanaAnggaranController extends Controller
{
    // ── Helper: total realisasi akun dalam 1 tahun ───────────────────────
    private function getRealisasi(int $akunId, int $tahun): float
    {
        return (float) Transaksi::where(function ($q) use ($akunId) {
                $q->where('akun_debet_id', $akunId)
                  ->orWhere('akun_kredit_id', $akunId);
            })
            ->whereYear('tanggal', $tahun)
            ->sum('jumlah');
    }

    // ── Helper: rencana akun untuk tahun tertentu ────────────────────────
    private function getRencana(int $akunId, int $tahun): float
    {
        $r = RencanaAnggaran::where('akun_id', $akunId)
                            ->where('tahun', $tahun)
                            ->first();
        return $r ? (float) $r->jumlah : 0;
    }

    // ── Build data laporan ───────────────────────────────────────────────
    private function buildLaporan(int $tahunRealisasi): array
    {
        $tahunRencanaBefore = $tahunRealisasi;      // kolom Rencana tahun berjalan
        $tahunRencanaNext   = $tahunRealisasi + 1;  // kolom Rencana tahun berikutnya

        $buildGroup = function (string $parentKode) use ($tahunRencanaBefore, $tahunRealisasi, $tahunRencanaNext): array {
            $parent = Akun::where('kode_akun', $parentKode)->first();
            if (!$parent) return ['items' => [], 'totalRencanaBefore' => 0, 'totalRealisasi' => 0, 'totalRencanaNext' => 0];

            $children = Akun::where('parent_id', $parent->id)->orderBy('kode_akun')->get();

            $items = [];
            foreach ($children as $akun) {
                $rencanaBefore = $this->getRencana($akun->id, $tahunRencanaBefore);
                $realisasi     = $this->getRealisasi($akun->id, $tahunRealisasi);
                $rencanaNext   = $this->getRencana($akun->id, $tahunRencanaNext);

                // Hitung persentase: (rencanaNext - realisasi) / realisasi * 100
                $persentase = $realisasi != 0
                    ? round((($rencanaNext - $realisasi) / abs($realisasi)) * 100, 2)
                    : ($rencanaNext != 0 ? 100 : 0);

                $items[] = [
                    'akun_id'       => $akun->id,
                    'kode_akun'     => $akun->kode_akun,
                    'nama'          => $akun->nama_akun,
                    'rencanaBefore' => $rencanaBefore,
                    'realisasi'     => $realisasi,
                    'rencanaNext'   => $rencanaNext,
                    'persentase'    => $persentase,
                ];
            }

            return [
                'items'               => $items,
                'totalRencanaBefore'  => array_sum(array_column($items, 'rencanaBefore')),
                'totalRealisasi'      => array_sum(array_column($items, 'realisasi')),
                'totalRencanaNext'    => array_sum(array_column($items, 'rencanaNext')),
            ];
        };

        $pendapatan = $buildGroup('4000');
        $beban      = $buildGroup('5000');

        // SHU
        $shuRencanaBefore = $pendapatan['totalRencanaBefore'] - $beban['totalRencanaBefore'];
        $shuRealisasi     = $pendapatan['totalRealisasi']     - $beban['totalRealisasi'];
        $shuRencanaNext   = $pendapatan['totalRencanaNext']   - $beban['totalRencanaNext'];
        $shuPersentase    = $shuRealisasi != 0
            ? round((($shuRencanaNext - $shuRealisasi) / abs($shuRealisasi)) * 100, 2)
            : 0;

        return compact(
            'pendapatan', 'beban',
            'shuRencanaBefore', 'shuRealisasi', 'shuRencanaNext', 'shuPersentase',
            'tahunRencanaBefore', 'tahunRealisasi', 'tahunRencanaNext'
        );
    }

    // ── Index ────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $tahun     = (int) ($request->tahun ?? Carbon::now()->year);
        $data      = $this->buildLaporan($tahun);
        $daftarTahun = range(Carbon::now()->year - 3, Carbon::now()->year + 1);

        // Akun pendapatan & beban untuk form input rencana
        $akunPendapatan = Akun::whereHas('parent', fn($q) => $q->where('kode_akun', '4000'))
                              ->orderBy('kode_akun')->get();
        $akunBeban      = Akun::whereHas('parent', fn($q) => $q->where('kode_akun', '5000'))
                              ->orderBy('kode_akun')->get();

        // Existing rencana untuk pre-fill form
        $rencanaExisting = RencanaAnggaran::whereIn('tahun', [$tahun, $tahun + 1])
                                          ->get()
                                          ->keyBy(fn($r) => $r->akun_id . '_' . $r->tahun);

        return view('bendahara.rencana-anggaran.index', compact(
            'data', 'tahun', 'daftarTahun',
            'akunPendapatan', 'akunBeban', 'rencanaExisting'
        ));
    }

    // ── Save rencana anggaran (upsert) ───────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'tahun'         => 'required|integer|min:2000|max:2100',
            'rencana'       => 'required|array',
            'rencana.*'     => 'nullable|numeric|min:0',
        ]);

        $tahun = (int) $request->tahun;

        foreach ($request->rencana as $akunId => $jumlah) {
            if ($jumlah === null || $jumlah === '') continue;

            RencanaAnggaran::updateOrCreate(
                ['akun_id' => $akunId, 'tahun' => $tahun],
                ['jumlah'  => (float) $jumlah]
            );
        }

        return back()->with('success', "Rencana anggaran tahun {$tahun} berhasil disimpan.");
    }

    // ── Export ───────────────────────────────────────────────────────────
    public function export(Request $request)
    {
        $tahun    = (int) ($request->tahun ?? Carbon::now()->year);
        $data     = $this->buildLaporan($tahun);
        $namaFile = 'rencana-realisasi-anggaran-' . $tahun;

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.rencana-anggaran.export-pdf', compact('data', 'tahun'))
                      ->setPaper('a4', 'potrait');
            return $pdf->download($namaFile . '.pdf');
        }

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\RencanaAnggaranExport($data, $tahun),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }
}
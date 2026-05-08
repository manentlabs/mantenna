<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Akun;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class CatatanKeuanganController extends Controller
{
    /**
     * Total transaksi dalam periode untuk satu akun.
     */
    private function getTotal(int $akunId, ?string $dari, ?string $sampai, ?string $unit = null): float
    {
        return (float) Transaksi::where(function ($q) use ($akunId) {
                $q->where('akun_debet_id', $akunId)
                  ->orWhere('akun_kredit_id', $akunId);
            })
            ->when($unit,   fn($q) => $q->whereRaw('LOWER(unit_usaha) = ?', [strtolower($unit)]))
            ->when($dari,   fn($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->sum('jumlah');
    }

    /**
     * Total transaksi SEBELUM periode (untuk saldo awal).
     */
    private function getTotalSebelum(int $akunId, ?string $dari, ?string $unit = null): float
    {
        if (!$dari) return 0;
        return (float) Transaksi::where(function ($q) use ($akunId) {
                $q->where('akun_debet_id', $akunId)
                  ->orWhere('akun_kredit_id', $akunId);
            })
            ->when($unit, fn($q) => $q->whereRaw('LOWER(unit_usaha) = ?', [strtolower($unit)]))
            ->whereDate('tanggal', '<', $dari)
            ->sum('jumlah');
    }

    /**
     * Cek apakah blok memiliki nilai (tidak semua nol).
     * Akun ditampilkan jika saldo awal, penambahan, pengurangan, atau saldo akhir != 0.
     */
    private function hasNilai(array $blok): bool
    {
        return $blok['saldoAwal'] != 0
            || $blok['penambahan'] != 0
            || $blok['pengurangan'] != 0
            || $blok['saldoAkhir'] != 0;
    }

    /**
     * Bangun semua catatan secara dinamis dari chart of accounts.
     * Hanya menampilkan akun yang memiliki nilai.
     */
    private function buildCatatan(?string $dari, ?string $sampai, ?string $unit = null): array
    {
        $tglAwal = $dari   ? Carbon::parse($dari)->subDay()->isoFormat('D MMMM Y') : '-';
        $tglAkhi = $sampai ? Carbon::parse($sampai)->isoFormat('D MMMM Y')         : '-';
        $tahun   = $sampai ? Carbon::parse($sampai)->format('Y')                    : date('Y');

        $catatan = [];
        $nomor   = 1;

        // ────────────────────────────────────────────────────────────────
        // 1. KAS — semua akun di bawah 1100 yang mengandung "kas"
        // ────────────────────────────────────────────────────────────────
        $parentKas = Akun::where('kode_akun', '1100')->first();
        if ($parentKas) {
            $akunKas  = Akun::where('parent_id', $parentKas->id)
                            ->whereRaw('LOWER(nama_akun) LIKE ?', ['%kas%'])
                            ->orderBy('kode_akun')->get();

            $akunBank = Akun::where('parent_id', $parentKas->id)
                            ->whereRaw('LOWER(nama_akun) LIKE ?', ['%bank%'])
                            ->orderBy('kode_akun')->get();

            $blokKas = [];

            foreach ($akunKas as $ak) {
                $saldoAwal   = (float)($ak->saldo_awal ?? 0) + $this->getTotalSebelum($ak->id, $dari, $unit);
                $penerimaan  = $this->getTotal($ak->id, $dari, $sampai, $unit);
                $jumlah      = $saldoAwal + $penerimaan;
                $pengeluaran = 0;
                $saldoAkhir  = $jumlah;

                $blok = [
                    'nama'            => $ak->nama_akun,
                    'labelSaldoAwal'  => "Saldo {$ak->nama_akun} Per {$tglAwal}",
                    'labelPenambahan' => "Penerimaan s.d {$tglAkhi}",
                    'labelPengurangan'=> "Pengeluaran s.d {$tglAkhi}",
                    'labelSaldoAkhir' => "Saldo {$ak->nama_akun} {$tglAkhi}",
                    'saldoAwal'       => $saldoAwal,
                    'penambahan'      => $penerimaan,
                    'jumlah'          => $jumlah,
                    'pengurangan'     => $pengeluaran,
                    'saldoAkhir'      => $saldoAkhir,
                ];

                // Hanya tambahkan jika ada nilai
                if ($this->hasNilai($blok)) {
                    $blokKas[] = $blok;
                }
            }

            foreach ($akunBank as $ak) {
                $saldoAwal  = (float)($ak->saldo_awal ?? 0) + $this->getTotalSebelum($ak->id, $dari, $unit);
                $penambahan = $this->getTotal($ak->id, $dari, $sampai, $unit);
                $jumlah     = $saldoAwal + $penambahan;
                $pengeluaran = 0;
                $saldoAkhir  = $jumlah;

                $blok = [
                    'nama'            => $ak->nama_akun,
                    'labelSaldoAwal'  => "Saldo {$ak->nama_akun} Per {$tglAwal}",
                    'labelPenambahan' => "Penambahan s.d {$tglAkhi}",
                    'labelPengurangan'=> "Pengeluaran s.d {$tglAkhi}",
                    'labelSaldoAkhir' => "Saldo per s.d {$tglAkhi}",
                    'saldoAwal'       => $saldoAwal,
                    'penambahan'      => $penambahan,
                    'jumlah'          => $jumlah,
                    'pengurangan'     => $pengeluaran,
                    'saldoAkhir'      => $saldoAkhir,
                ];

                if ($this->hasNilai($blok)) {
                    $blokKas[] = $blok;
                }
            }

            // Tampilkan seksi Kas hanya jika ada minimal satu blok berisi nilai
            if (count($blokKas) > 0) {
                $catatan[] = ['nomor' => $nomor++, 'judul' => 'Kas dan Setara Kas', 'blok' => $blokKas];
            }
        }

        // ────────────────────────────────────────────────────────────────
        // 2. PIUTANG — akun yang mengandung "piutang"
        // ────────────────────────────────────────────────────────────────
        $akunPiutang = Akun::whereRaw('LOWER(nama_akun) LIKE ?', ['%piutang%'])
                           ->whereNotNull('parent_id')
                           ->orderBy('kode_akun')
                           ->get();

        foreach ($akunPiutang as $ak) {
            $saldoAwal   = (float)($ak->saldo_awal ?? 0) + $this->getTotalSebelum($ak->id, $dari, $unit);
            $penambahan  = $this->getTotal($ak->id, $dari, $sampai, $unit);
            $jumlah      = $saldoAwal + $penambahan;
            $pengurangan = 0;
            $saldoAkhir  = $jumlah;

            $blok = [
                'nama'            => $ak->nama_akun,
                'labelSaldoAwal'  => "Saldo Per {$tglAwal}",
                'labelPenambahan' => "Pemberian pinjaman selama {$tahun}",
                'labelPengurangan'=> "Angsuran Pinjaman selama Tahun {$tahun}",
                'labelSaldoAkhir' => "Saldo Per {$tglAkhi}",
                'saldoAwal'       => $saldoAwal,
                'penambahan'      => $penambahan,
                'jumlah'          => $jumlah,
                'pengurangan'     => $pengurangan,
                'saldoAkhir'      => $saldoAkhir,
            ];

            if ($this->hasNilai($blok)) {
                $catatan[] = ['nomor' => $nomor++, 'judul' => $ak->nama_akun, 'blok' => [$blok]];
            }
        }

        // ────────────────────────────────────────────────────────────────
        // 3. PERSEDIAAN — akun yang mengandung "persediaan"
        // ────────────────────────────────────────────────────────────────
        $akunPersediaan = Akun::whereRaw('LOWER(nama_akun) LIKE ?', ['%persediaan%'])
                              ->whereNotNull('parent_id')
                              ->orderBy('kode_akun')
                              ->get();

        foreach ($akunPersediaan as $ak) {
            $saldoAwal   = (float)($ak->saldo_awal ?? 0) + $this->getTotalSebelum($ak->id, $dari, $unit);
            $penambahan  = $this->getTotal($ak->id, $dari, $sampai, $unit);
            $jumlah      = $saldoAwal + $penambahan;
            $pengurangan = 0;
            $saldoAkhir  = $jumlah;

            $blok = [
                'nama'            => $ak->nama_akun,
                'labelSaldoAwal'  => "Saldo Per {$tglAwal}",
                'labelPenambahan' => "Penambahan selama {$tahun}",
                'labelPengurangan'=> "Pengurangan selama {$tahun}",
                'labelSaldoAkhir' => "Saldo Per {$tglAkhi}",
                'saldoAwal'       => $saldoAwal,
                'penambahan'      => $penambahan,
                'jumlah'          => $jumlah,
                'pengurangan'     => $pengurangan,
                'saldoAkhir'      => $saldoAkhir,
            ];

            if ($this->hasNilai($blok)) {
                $catatan[] = ['nomor' => $nomor++, 'judul' => $ak->nama_akun, 'blok' => [$blok]];
            }
        }

        // ────────────────────────────────────────────────────────────────
        // 4. ASET TETAP — semua child dari 1200 / 1300
        // ────────────────────────────────────────────────────────────────
        $parentAsetTetap = Akun::where('kode_akun', '1200')->orWhere('kode_akun', '1300')->get();
        foreach ($parentAsetTetap as $parent) {
            $children = Akun::where('parent_id', $parent->id)->orderBy('kode_akun')->get();
            foreach ($children as $ak) {
                if (stripos($ak->nama_akun, 'akumulasi') !== false) continue;
                if (stripos($ak->nama_akun, 'penyusutan') !== false) continue;

                $saldoAwal   = (float)($ak->saldo_awal ?? 0) + $this->getTotalSebelum($ak->id, $dari, $unit);
                $penambahan  = $this->getTotal($ak->id, $dari, $sampai, $unit);
                $jumlah      = $saldoAwal + $penambahan;
                $pengurangan = 0;
                $saldoAkhir  = $jumlah;

                $blok = [
                    'nama'            => $ak->nama_akun,
                    'labelSaldoAwal'  => "Saldo Per {$tglAwal}",
                    'labelPenambahan' => "Penambahan selama {$tahun}",
                    'labelPengurangan'=> "Pengurangan selama {$tahun}",
                    'labelSaldoAkhir' => "Saldo Per {$tglAkhi}",
                    'saldoAwal'       => $saldoAwal,
                    'penambahan'      => $penambahan,
                    'jumlah'          => $jumlah,
                    'pengurangan'     => $pengurangan,
                    'saldoAkhir'      => $saldoAkhir,
                ];

                if ($this->hasNilai($blok)) {
                    $catatan[] = ['nomor' => $nomor++, 'judul' => $ak->nama_akun, 'blok' => [$blok]];
                }
            }
        }

        return $catatan;
    }

    public function index(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;
        $unit   = $request->unit_usaha;

        $queryDari   = $dari   ?? Carbon::now()->startOfYear()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $catatan       = $this->buildCatatan($queryDari, $querySampai, $unit);
        $daftarUnit    = Transaksi::whereNotNull('unit_usaha')->distinct()->pluck('unit_usaha');
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $tahunBuku     = Carbon::parse($querySampai)->format('Y');

        return view('bendahara.catatan-keuangan.index', compact(
            'catatan', 'labelBerjalan', 'tahunBuku', 'dari', 'sampai', 'unit', 'daftarUnit', 'querySampai'
        ));
    }

    public function export(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;
        $unit   = $request->unit_usaha;

        $queryDari   = $dari   ?? Carbon::now()->startOfYear()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $catatan       = $this->buildCatatan($queryDari, $querySampai, $unit);
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $tahunBuku     = Carbon::parse($querySampai)->format('Y');
        $namaFile      = 'catatan-keuangan-' . ($unit ? strtolower($unit) . '-' : '') . date('Y-m-d');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.catatan-keuangan.export-pdf', compact(
                'catatan', 'labelBerjalan', 'tahunBuku', 'unit', 'querySampai'
            ))->setPaper('a4', 'portrait');

            return $pdf->download($namaFile . '.pdf');
        }

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\CatatanKeuanganExport($catatan, $labelBerjalan, $tahunBuku, $unit),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }
}
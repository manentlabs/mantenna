<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Akun;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PerubahanModalController extends Controller
{
    /**
     * Ambil total transaksi untuk satu akun dalam rentang tanggal.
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
     * Ambil total transaksi sebelum periode (untuk saldo awal).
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
     * Bangun data laporan perubahan ekuitas/modal.
     *
     * Kolom:
     *   sp_pokok   → Simpanan Pokok  (3110)
     *   sp_wajib   → Simpanan Wajib  (3120)
     *   shu        → SHU / Laba      (3140 atau akun SHU)
     *   cadangan   → Dana Cadangan   (3150)
     *   ekuitas    → Ekuitas Lain    (3160, 3170, 3180 digabung)
     */
    private function buildData(?string $dari, ?string $sampai, ?string $unit = null): array
    {
        // Mapping kode akun
        $kodes = [
            'sp_pokok' => '3110',
            'sp_wajib' => '3120',
            'shu'      => '3140',
            'cadangan' => '3150',
            'ekuitas'  => ['3160', '3170', '3180'],
        ];

        // Helper ambil akun by kode
        $akun = fn(string $k) => Akun::where('kode_akun', $k)->first();

        // ── Saldo Awal ──────────────────────────────────────────────────
        $saldoAwal = [];
        foreach (['sp_pokok', 'sp_wajib', 'shu', 'cadangan'] as $key) {
            $a = $akun($kodes[$key]);
            $saldoAwal[$key] = $a
                ? (float)($a->saldo_awal ?? 0) + $this->getTotalSebelum($a->id, $dari, $unit)
                : 0;
        }
        // ekuitas lain: gabungkan beberapa akun
        $saldoAwal['ekuitas'] = 0;
        foreach ($kodes['ekuitas'] as $k) {
            $a = $akun($k);
            if ($a) {
                $saldoAwal['ekuitas'] += (float)($a->saldo_awal ?? 0) + $this->getTotalSebelum($a->id, $dari, $unit);
            }
        }

        // ── Perubahan selama periode ────────────────────────────────────

        // 1. Sisa hasil usaha — dari akun pendapatan (4000) dikurangi beban (5000)
        $totalPendapatan = 0;
        $parentPendapatan = Akun::where('kode_akun', '4000')->first();
        if ($parentPendapatan) {
            foreach (Akun::where('parent_id', $parentPendapatan->id)->get() as $a) {
                $totalPendapatan += $this->getTotal($a->id, $dari, $sampai, $unit);
            }
        }
        $totalBeban = 0;
        $parentBeban = Akun::where('kode_akun', '5000')->first();
        if ($parentBeban) {
            foreach (Akun::where('parent_id', $parentBeban->id)->get() as $a) {
                $totalBeban += $this->getTotal($a->id, $dari, $sampai, $unit);
            }
        }
        $shuPeriode = $totalPendapatan - $totalBeban;

        // 2. Penghasilan komprehensif lain (akun 3160 jika ada)
        $akunPkl  = $akun('3160');
        $pkl      = $akunPkl ? $this->getTotal($akunPkl->id, $dari, $sampai, $unit) : 0;

        // 3. Pembagian SHU — akun 3140 (pengurangan SHU tersimpan)
        $akunShu     = $akun($kodes['shu']);
        $pembagianShu = $akunShu ? $this->getTotal($akunShu->id, $dari, $sampai, $unit) : 0;

        // 4. Penambahan modal — simpanan pokok (3110) & wajib (3120)
        $akunSpPokok = $akun($kodes['sp_pokok']);
        $akunSpWajib = $akun($kodes['sp_wajib']);
        $tambahPokok = $akunSpPokok ? $this->getTotal($akunSpPokok->id, $dari, $sampai, $unit) : 0;
        $tambahWajib = $akunSpWajib ? $this->getTotal($akunSpWajib->id, $dari, $sampai, $unit) : 0;

        // 5. Pengurangan modal — akun 3170 (penarikan simpanan)
        $akunKurang  = $akun('3170');
        $kurangPokok = 0;
        $kurangWajib = 0;
        if ($akunKurang) {
            // Asumsikan pengurangan modal masuk ke satu akun; bagi rata atau sesuaikan
            $kurangPokok = $this->getTotal($akunKurang->id, $dari, $sampai, $unit);
        }

        // 6. Cadangan — akun 3150
        $akunCadangan    = $akun($kodes['cadangan']);
        $tambahCadangan  = $akunCadangan ? $this->getTotal($akunCadangan->id, $dari, $sampai, $unit) : 0;

        // ── Baris perubahan ─────────────────────────────────────────────
        $perubahan = [
            [
                'label'     => 'Sisa hasil usaha',
                'sp_pokok'  => 0,
                'sp_wajib'  => 0,
                'shu'       => $shuPeriode,
                'cadangan'  => 0,
                'ekuitas'   => 0,
            ],
            [
                'label'     => 'Penghasilan komprehensif lain',
                'sp_pokok'  => 0,
                'sp_wajib'  => 0,
                'shu'       => 0,
                'cadangan'  => 0,
                'ekuitas'   => $pkl,
            ],
            [
                'label'     => 'Pembagian sisa hasil usaha',
                'sp_pokok'  => 0,
                'sp_wajib'  => 0,
                'shu'       => -$pembagianShu,
                'cadangan'  => $tambahCadangan,
                'ekuitas'   => 0,
            ],
            [
                'label'     => 'Penambahan modal',
                'sp_pokok'  => $tambahPokok,
                'sp_wajib'  => $tambahWajib,
                'shu'       => 0,
                'cadangan'  => 0,
                'ekuitas'   => 0,
            ],
            [
                'label'     => 'Pengurangan modal',
                'sp_pokok'  => -$kurangPokok,
                'sp_wajib'  => -$kurangWajib,
                'shu'       => 0,
                'cadangan'  => 0,
                'ekuitas'   => 0,
            ],
        ];

        // ── Saldo Akhir ─────────────────────────────────────────────────
        $cols = ['sp_pokok', 'sp_wajib', 'shu', 'cadangan', 'ekuitas'];
        $saldoAkhir = [];
        foreach ($cols as $col) {
            $saldoAkhir[$col] = $saldoAwal[$col] + array_sum(array_column($perubahan, $col));
        }

        return compact('saldoAwal', 'perubahan', 'saldoAkhir');
    }

    public function index(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;
        $unit   = $request->unit_usaha;

        $queryDari   = $dari   ?? Carbon::now()->startOfYear()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $data          = $this->buildData($queryDari, $querySampai, $unit);
        $daftarUnit    = Transaksi::whereNotNull('unit_usaha')->distinct()->pluck('unit_usaha');
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $tahunBuku     = Carbon::parse($querySampai)->format('Y');

        return view('bendahara.perubahan-modal.index', compact(
            'data', 'labelBerjalan', 'tahunBuku', 'dari', 'sampai', 'unit', 'daftarUnit', 'querySampai'
        ));
    }

    public function export(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;
        $unit   = $request->unit_usaha;

        $queryDari   = $dari   ?? Carbon::now()->startOfYear()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $data          = $this->buildData($queryDari, $querySampai, $unit);
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $tahunBuku     = Carbon::parse($querySampai)->format('Y');
        $namaFile      = 'perubahan-modal-' . ($unit ? strtolower($unit) . '-' : '') . date('Y-m-d');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.perubahan-modal.export-pdf', [
                'data'          => $data,
                'labelBerjalan' => $labelBerjalan,
                'tahunBuku'     => $tahunBuku,
                'unit'          => $unit,
                'querySampai'   => $querySampai,
            ])->setPaper('a4', 'portrait');

            return $pdf->download($namaFile . '.pdf');
        }

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\PerubahanModalExport($data, $labelBerjalan, $tahunBuku, $unit),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }
}
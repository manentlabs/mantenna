<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Akun;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalisaKeuanganController extends Controller
{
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

    private function getTotalGroup(string $parentKode, ?string $dari, ?string $sampai, ?string $unit = null): float
    {
        $parent = Akun::where('kode_akun', $parentKode)->first();
        if (!$parent) return 0;
        return Akun::where('parent_id', $parent->id)->get()
            ->sum(fn($ak) => $this->getTotal($ak->id, $dari, $sampai, $unit));
    }

    private function getSaldoAkun(string $kode, ?string $dari, ?string $sampai, ?string $unit = null): float
    {
        $akun = Akun::where('kode_akun', $kode)->first();
        if (!$akun) return 0;
        return (float)($akun->saldo_awal ?? 0) + $this->getTotal($akun->id, $dari, $sampai, $unit);
    }

    private function buildAnalisa(?string $dari, ?string $sampai, ?string $unit = null): array
    {
        // ── PENDAPATAN & BEBAN ────────────────────────────────────────
        $totalPendapatan = $this->getTotalGroup('4000', $dari, $sampai, $unit);
        $totalBeban      = $this->getTotalGroup('5000', $dari, $sampai, $unit);
        $shu             = $totalPendapatan - $totalBeban;

        // ── ASET ──────────────────────────────────────────────────────
        // Aset Lancar
        $parentAL = Akun::where('kode_akun', '1100')->first();
        $asetLancar = $parentAL
            ? Akun::where('parent_id', $parentAL->id)->get()
                ->sum(fn($ak) => (float)($ak->saldo_awal ?? 0) + $this->getTotal($ak->id, $dari, $sampai, $unit))
            : 0;

        // Kas & setara kas (akun mengandung "kas" atau "bank" di bawah 1100)
        $kas = $parentAL
            ? Akun::where('parent_id', $parentAL->id)
                ->where(fn($q) => $q->whereRaw('LOWER(nama_akun) LIKE ?', ['%kas%'])
                                    ->orWhereRaw('LOWER(nama_akun) LIKE ?', ['%bank%']))
                ->get()
                ->sum(fn($ak) => (float)($ak->saldo_awal ?? 0) + $this->getTotal($ak->id, $dari, $sampai, $unit))
            : 0;

        // Piutang
        $piutang = Akun::whereRaw('LOWER(nama_akun) LIKE ?', ['%piutang%'])
            ->whereNotNull('parent_id')->get()
            ->sum(fn($ak) => (float)($ak->saldo_awal ?? 0) + $this->getTotal($ak->id, $dari, $sampai, $unit));

        // Aset Tetap (1200 + 1300)
        $asetTetap = 0;
        foreach (['1200', '1300'] as $kode) {
            $p = Akun::where('kode_akun', $kode)->first();
            if ($p) {
                $asetTetap += Akun::where('parent_id', $p->id)->get()
                    ->sum(fn($ak) => (float)($ak->saldo_awal ?? 0) + $this->getTotal($ak->id, $dari, $sampai, $unit));
            }
        }

        $totalAset = $asetLancar + $asetTetap;

        // ── KEWAJIBAN ─────────────────────────────────────────────────
        // Kewajiban Lancar (2100)
        $parentKL = Akun::where('kode_akun', '2100')->first();
        $kewajibanLancar = $parentKL
            ? Akun::where('parent_id', $parentKL->id)->get()
                ->sum(fn($ak) => (float)($ak->saldo_awal ?? 0) + $this->getTotal($ak->id, $dari, $sampai, $unit))
            : 0;

        // Kewajiban Jangka Panjang (2200)
        $parentKP = Akun::where('kode_akun', '2200')->first();
        $kewajibanPanjang = $parentKP
            ? Akun::where('parent_id', $parentKP->id)->get()
                ->sum(fn($ak) => (float)($ak->saldo_awal ?? 0) + $this->getTotal($ak->id, $dari, $sampai, $unit))
            : 0;

        $totalKewajiban = $kewajibanLancar + $kewajibanPanjang;

        // ── EKUITAS / MODAL ───────────────────────────────────────────
        $parentEkuitas = Akun::where('kode_akun', '3000')->first();
        $ekuitas = $parentEkuitas
            ? Akun::where('parent_id', $parentEkuitas->id)->get()
                ->sum(fn($ak) => (float)($ak->saldo_awal ?? 0) + $this->getTotal($ak->id, $dari, $sampai, $unit))
            : 0;
        // Fallback: ekuitas = aset - kewajiban jika akun 3000 tidak ada
        if ($ekuitas == 0 && $totalAset != 0) {
            $ekuitas = $totalAset - $totalKewajiban;
        }

        // ── RASIO KEUANGAN ────────────────────────────────────────────

        // 1. Rasio Likuiditas
        $currentRatio  = $kewajibanLancar != 0 ? $asetLancar / $kewajibanLancar : null;
        $cashRatio     = $kewajibanLancar != 0 ? $kas / $kewajibanLancar : null;
        $quickRatio    = $kewajibanLancar != 0 ? ($asetLancar - ($asetLancar - $kas - $piutang)) / $kewajibanLancar : null;

        // 2. Rasio Solvabilitas
        $dta   = $totalAset     != 0 ? $totalKewajiban / $totalAset     : null; // Debt to Asset
        $dte   = $ekuitas       != 0 ? $totalKewajiban / $ekuitas       : null; // Debt to Equity
        $etar  = $totalAset     != 0 ? $ekuitas        / $totalAset     : null; // Equity to Asset

        // 3. Rasio Profitabilitas
        $npm   = $totalPendapatan != 0 ? ($shu / $totalPendapatan) * 100 : null; // Net Profit Margin
        $roa   = $totalAset       != 0 ? ($shu / $totalAset) * 100       : null; // Return on Asset
        $roe   = $ekuitas         != 0 ? ($shu / $ekuitas) * 100         : null; // Return on Equity

        // 4. Rasio Aktivitas
        $assetTurnover = $totalAset != 0 ? $totalPendapatan / $totalAset : null;

        // ── Interpretasi ─────────────────────────────────────────────
        $interpret = function (?float $val, string $tipe): string {
            if ($val === null) return 'Data tidak cukup';
            return match ($tipe) {
                'current_ratio' => $val >= 2    ? 'Sangat Baik' : ($val >= 1 ? 'Baik' : 'Perlu Perhatian'),
                'cash_ratio'    => $val >= 1    ? 'Sangat Baik' : ($val >= 0.5 ? 'Baik' : 'Perlu Perhatian'),
                'dta'           => $val <= 0.5  ? 'Sangat Baik' : ($val <= 0.7 ? 'Baik' : 'Perlu Perhatian'),
                'dte'           => $val <= 1    ? 'Sangat Baik' : ($val <= 2   ? 'Baik' : 'Perlu Perhatian'),
                'npm'           => $val >= 10   ? 'Sangat Baik' : ($val >= 5   ? 'Baik' : ($val >= 0 ? 'Cukup' : 'Merugi')),
                'roa'           => $val >= 5    ? 'Sangat Baik' : ($val >= 2   ? 'Baik' : ($val >= 0 ? 'Cukup' : 'Merugi')),
                'roe'           => $val >= 10   ? 'Sangat Baik' : ($val >= 5   ? 'Baik' : ($val >= 0 ? 'Cukup' : 'Merugi')),
                'turnover'      => $val >= 1    ? 'Efisien'     : ($val >= 0.5 ? 'Cukup' : 'Perlu Perhatian'),
                default         => '-',
            };
        };

        $warna = function (string $status): string {
            return match ($status) {
                'Sangat Baik' => 'success',
                'Baik'        => 'primary',
                'Efisien'     => 'primary',
                'Cukup'       => 'warning',
                'Perlu Perhatian' => 'danger',
                'Merugi'      => 'danger',
                default       => 'secondary',
            };
        };

        $fmt = fn(?float $v, int $dec = 2) => $v !== null ? number_format($v, $dec, ',', '.') : '-';
        $fmtRp = fn(float $v) => 'Rp ' . number_format($v, 0, ',', '.');

        // ── Ringkasan posisi keuangan ─────────────────────────────────
        $posisi = [
            ['label' => 'Total Aset',             'nilai' => $fmtRp($totalAset)],
            ['label' => 'Total Kewajiban',         'nilai' => $fmtRp($totalKewajiban)],
            ['label' => 'Total Ekuitas / Modal',   'nilai' => $fmtRp($ekuitas)],
            ['label' => 'Total Pendapatan',        'nilai' => $fmtRp($totalPendapatan)],
            ['label' => 'Total Beban',             'nilai' => $fmtRp($totalBeban)],
            ['label' => 'Sisa Hasil Usaha (SHU)',  'nilai' => $fmtRp($shu), 'shu' => $shu],
        ];

        // ── Kelompok rasio ────────────────────────────────────────────
        $rasio = [
            [
                'kelompok' => 'Rasio Likuiditas',
                'deskripsi' => 'Mengukur kemampuan koperasi memenuhi kewajiban jangka pendek.',
                'items' => [
                    [
                        'nama'       => 'Current Ratio',
                        'rumus'      => 'Aset Lancar ÷ Kewajiban Lancar',
                        'nilai'      => $currentRatio,
                        'format'     => $fmt($currentRatio) . 'x',
                        'status'     => $interpret($currentRatio, 'current_ratio'),
                        'warna'      => $warna($interpret($currentRatio, 'current_ratio')),
                        'acuan'      => '≥ 2x = Baik',
                    ],
                    [
                        'nama'       => 'Cash Ratio',
                        'rumus'      => 'Kas & Setara Kas ÷ Kewajiban Lancar',
                        'nilai'      => $cashRatio,
                        'format'     => $fmt($cashRatio) . 'x',
                        'status'     => $interpret($cashRatio, 'cash_ratio'),
                        'warna'      => $warna($interpret($cashRatio, 'cash_ratio')),
                        'acuan'      => '≥ 1x = Baik',
                    ],
                ],
            ],
            [
                'kelompok' => 'Rasio Solvabilitas',
                'deskripsi' => 'Mengukur kemampuan koperasi memenuhi seluruh kewajibannya.',
                'items' => [
                    [
                        'nama'       => 'Debt to Asset Ratio',
                        'rumus'      => 'Total Kewajiban ÷ Total Aset',
                        'nilai'      => $dta,
                        'format'     => $fmt($dta) . 'x',
                        'status'     => $interpret($dta, 'dta'),
                        'warna'      => $warna($interpret($dta, 'dta')),
                        'acuan'      => '≤ 0.5x = Baik',
                    ],
                    [
                        'nama'       => 'Debt to Equity Ratio',
                        'rumus'      => 'Total Kewajiban ÷ Ekuitas',
                        'nilai'      => $dte,
                        'format'     => $fmt($dte) . 'x',
                        'status'     => $interpret($dte, 'dte'),
                        'warna'      => $warna($interpret($dte, 'dte')),
                        'acuan'      => '≤ 1x = Baik',
                    ],
                ],
            ],
            [
                'kelompok' => 'Rasio Profitabilitas',
                'deskripsi' => 'Mengukur kemampuan koperasi menghasilkan keuntungan (SHU).',
                'items' => [
                    [
                        'nama'       => 'Net Profit Margin',
                        'rumus'      => 'SHU ÷ Total Pendapatan × 100%',
                        'nilai'      => $npm,
                        'format'     => $fmt($npm) . '%',
                        'status'     => $interpret($npm, 'npm'),
                        'warna'      => $warna($interpret($npm, 'npm')),
                        'acuan'      => '≥ 10% = Baik',
                    ],
                    [
                        'nama'       => 'Return on Asset (ROA)',
                        'rumus'      => 'SHU ÷ Total Aset × 100%',
                        'nilai'      => $roa,
                        'format'     => $fmt($roa) . '%',
                        'status'     => $interpret($roa, 'roa'),
                        'warna'      => $warna($interpret($roa, 'roa')),
                        'acuan'      => '≥ 5% = Baik',
                    ],
                    [
                        'nama'       => 'Return on Equity (ROE)',
                        'rumus'      => 'SHU ÷ Ekuitas × 100%',
                        'nilai'      => $roe,
                        'format'     => $fmt($roe) . '%',
                        'status'     => $interpret($roe, 'roe'),
                        'warna'      => $warna($interpret($roe, 'roe')),
                        'acuan'      => '≥ 10% = Baik',
                    ],
                ],
            ],
            [
                'kelompok' => 'Rasio Aktivitas',
                'deskripsi' => 'Mengukur efisiensi penggunaan aset untuk menghasilkan pendapatan.',
                'items' => [
                    [
                        'nama'       => 'Asset Turnover',
                        'rumus'      => 'Total Pendapatan ÷ Total Aset',
                        'nilai'      => $assetTurnover,
                        'format'     => $fmt($assetTurnover) . 'x',
                        'status'     => $interpret($assetTurnover, 'turnover'),
                        'warna'      => $warna($interpret($assetTurnover, 'turnover')),
                        'acuan'      => '≥ 1x = Efisien',
                    ],
                ],
            ],
        ];

        return compact('posisi', 'rasio', 'totalAset', 'totalKewajiban', 'ekuitas',
                       'totalPendapatan', 'totalBeban', 'shu',
                       'asetLancar', 'kewajibanLancar', 'kas');
    }

    public function index(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;
        $unit   = $request->unit_usaha;

        $queryDari   = $dari   ?? Carbon::now()->startOfYear()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $data          = $this->buildAnalisa($queryDari, $querySampai, $unit);
        $daftarUnit    = Transaksi::whereNotNull('unit_usaha')->distinct()->pluck('unit_usaha');
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $tahunBuku     = Carbon::parse($querySampai)->format('Y');

        return view('bendahara.analisa-keuangan.index', compact(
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

        $data          = $this->buildAnalisa($queryDari, $querySampai, $unit);
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $tahunBuku     = Carbon::parse($querySampai)->format('Y');
        $namaFile      = 'analisa-keuangan-' . ($unit ? strtolower($unit) . '-' : '') . date('Y-m-d');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.analisa-keuangan.export-pdf', compact(
                'data', 'labelBerjalan', 'tahunBuku', 'unit', 'querySampai'
            ))->setPaper('a4', 'portrait');
            return $pdf->download($namaFile . '.pdf');
        }

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\AnalisaKeuanganExport($data, $labelBerjalan, $tahunBuku, $unit),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }
}
<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Exports\PiutangAnggotaExport;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PiutangAnggotaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Ambil jenis piutang dinamis dari kolom tabel `piutang_awal`
    | Semua kolom berawalan `piutang_` otomatis terdaftar.
    |
    | Contoh kolom DB  → hasil array
    | piutang_pinjaman → ['pinjaman' => 'piutang pinjaman']
    | piutang_jasa     → ['jasa'     => 'piutang jasa']
    |--------------------------------------------------------------------------
    */
    private function getJenisPiutang(): array
    {
        $columns = Schema::getColumnListing('piutang_awal');

        $jenis = [];
        foreach ($columns as $col) {
            if (str_starts_with($col, 'piutang_')) {
                $key         = str_replace('piutang_', '', $col);
                $jenis[$key] = 'piutang ' . str_replace('_', ' ', $key);
            }
        }

        return $jenis;
    }

    // -------------------------------------------------------------------------
    // Deteksi jenis dari label transaksi
    // -------------------------------------------------------------------------
    private function deteksiJenis(string $label, array $jenisPiutang): ?string
    {
        $label = strtolower($label);
        foreach ($jenisPiutang as $key => $keyword) {
            if (str_contains($label, $keyword)) {
                return $key;
            }
        }
        return null;
    }

    // -------------------------------------------------------------------------
    // Grand-total array kosong
    // -------------------------------------------------------------------------
    private function emptyGrandTotal(array $jenisPiutang): array
    {
        $gt = array_fill_keys(
            array_map(fn($k) => 'piutang_' . $k, array_keys($jenisPiutang)),
            0
        );
        $gt['total'] = 0;
        return $gt;
    }

    // -------------------------------------------------------------------------
    // Hitung total per jenis dari collection transaksi
    // -------------------------------------------------------------------------
    private function hitungTotal(iterable $transaksi, array $jenisPiutang): array
    {
        $hasil = array_fill_keys(array_keys($jenisPiutang), 0.0);

        foreach ($transaksi as $t) {
            $jenis = $this->deteksiJenis($t->label ?? '', $jenisPiutang);
            if ($jenis !== null) {
                $hasil[$jenis] += (float) $t->jumlah;
            }
        }

        $gt = [];
        foreach ($jenisPiutang as $key => $keyword) {
            $gt['piutang_' . $key] = max(0, $hasil[$key]);
        }
        $gt['total'] = max(0, array_sum($hasil));

        return $gt;
    }

    // -------------------------------------------------------------------------
    // Build data transaksi anggota + filter
    // -------------------------------------------------------------------------
    private function buildAnggotaData(Anggota $anggota, Request $request, array $jenisPiutang): array
    {
        $keywords  = array_values($jenisPiutang);
        $transaksi = $anggota->transaksi;

        // Filter: hanya transaksi piutang
        $transaksi = $transaksi->filter(function ($t) use ($keywords) {
            $label = strtolower($t->label ?? '');
            foreach ($keywords as $keyword) {
                if (str_contains($label, $keyword)) return true;
            }
            return false;
        });

        if ($request->filled('tanggal_mulai')) {
            $transaksi = $transaksi->filter(fn($t) =>
                Carbon::parse($t->tanggal)->gte(Carbon::parse($request->tanggal_mulai))
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $transaksi = $transaksi->filter(fn($t) =>
                Carbon::parse($t->tanggal)->lte(Carbon::parse($request->tanggal_selesai))
            );
        }

        if ($request->filled('jenis_piutang')) {
            $keyword = $jenisPiutang[$request->jenis_piutang] ?? null;
            if ($keyword) {
                $transaksi = $transaksi->filter(fn($t) =>
                    str_contains(strtolower($t->label ?? ''), $keyword)
                );
            }
        }

        if ($request->filled('search')) {
            $search    = strtolower($request->search);
            $transaksi = $transaksi->filter(fn($t) =>
                str_contains(strtolower($t->no_transaksi ?? ''), $search) ||
                str_contains(strtolower($t->label ?? ''), $search)
            );
        }

        return [
            'transaksi' => $transaksi->values(),
        ] + $this->hitungTotal($transaksi, $jenisPiutang);
    }

    // =========================================================================
    // INDEX
    // =========================================================================
    public function index(Request $request)
    {
        $jenisPiutang = $this->getJenisPiutang();

        $perPage     = 10;
        $currentPage = (int) $request->get('page', 1);

        $transaksi = new LengthAwarePaginator(
            collect(), 0, $perPage, $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $ringkasan  = collect();
        $grandTotal = $this->emptyGrandTotal($jenisPiutang);

        $totalHariIni         = 0;
        $totalBulanIni        = 0;
        $totalNominalBulanIni = 0;
        $saldoAwal            = 0;

        if ($request->filled('nama_anggota')) {

            $anggota = Anggota::with(['transaksi' => function ($q) {
                $q->orderBy('tanggal', 'desc');
            }])->where('nama', $request->nama_anggota)->first();

            if ($anggota) {

                $keywords = array_values($jenisPiutang);

                // Grand total: semua transaksi piutang tanpa filter tanggal
                $allTransaksi = $anggota->transaksi->filter(function ($t) use ($keywords) {
                    $label = strtolower($t->label ?? '');
                    foreach ($keywords as $keyword) {
                        if (str_contains($label, $keyword)) return true;
                    }
                    return false;
                });

                $grandTotal = $this->hitungTotal($allTransaksi, $jenisPiutang);

                // Saldo awal: transaksi piutang sebelum tanggal_mulai
                $tanggalMulaiAktif = $request->filled('tanggal_mulai')
                    ? Carbon::parse($request->tanggal_mulai)
                    : Carbon::now()->startOfMonth();

                $saldoAwal = max(0, (float) $anggota->transaksi
                    ->filter(function ($t) use ($keywords, $tanggalMulaiAktif) {
                        $label     = strtolower($t->label ?? '');
                        $isPiutang = false;
                        foreach ($keywords as $keyword) {
                            if (str_contains($label, $keyword)) { $isPiutang = true; break; }
                        }
                        return $isPiutang && Carbon::parse($t->tanggal)->lt($tanggalMulaiAktif);
                    })
                    ->sum('jumlah'));

                // Paksa tanggal_mulai ke awal bulan jika tidak diisi
                if (!$request->filled('tanggal_mulai')) {
                    $request->merge(['tanggal_mulai' => $tanggalMulaiAktif->toDateString()]);
                }

                $data           = $this->buildAnggotaData($anggota, $request, $jenisPiutang);
                $semuaTransaksi = $data['transaksi'];

                $transaksi = new LengthAwarePaginator(
                    $semuaTransaksi->forPage($currentPage, $perPage)->values(),
                    $semuaTransaksi->count(),
                    $perPage,
                    $currentPage,
                    ['path' => $request->url(), 'query' => $request->query()]
                );

                $ringkasan = collect([[
                    'anggota' => $anggota->nama,
                    'total'   => $grandTotal['total'],
                ]]);

                $now = Carbon::now();

                $totalHariIni = $semuaTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->isToday()
                )->count();

                $totalBulanIni = $semuaTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->month === $now->month &&
                    Carbon::parse($t->tanggal)->year  === $now->year
                )->count();

                $totalNominalBulanIni = $semuaTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->month === $now->month &&
                    Carbon::parse($t->tanggal)->year  === $now->year
                )->sum('jumlah');
            }
        }

        $namaAnggota = Anggota::orderBy('nama')->pluck('nama');

        return view('bendahara.piutang-anggota.index', compact(
            'transaksi',
            'ringkasan',
            'grandTotal',
            'totalHariIni',
            'totalBulanIni',
            'totalNominalBulanIni',
            'namaAnggota',
            'saldoAwal',
            'jenisPiutang',
        ));
    }

    // =========================================================================
    // EXPORT
    // =========================================================================
    public function export(Request $request)
    {
        if (!$request->filled('nama_anggota')) {
            return back()->with('error', 'Pilih nama anggota terlebih dahulu sebelum export.');
        }

        $jenisPiutang = $this->getJenisPiutang();

        $anggota = Anggota::with(['transaksi' => function ($q) {
            $q->orderBy('tanggal', 'desc');
        }])->where('nama', $request->nama_anggota)->first();

        if (!$anggota) {
            return back()->with('error', 'Anggota tidak ditemukan.');
        }

        $data      = $this->buildAnggotaData($anggota, $request, $jenisPiutang);
        $transaksi = $data['transaksi'];

        // Grand total tanpa filter (untuk header PDF)
        $keywords     = array_values($jenisPiutang);
        $allTransaksi = $anggota->transaksi->filter(function ($t) use ($keywords) {
            $label = strtolower($t->label ?? '');
            foreach ($keywords as $keyword) {
                if (str_contains($label, $keyword)) return true;
            }
            return false;
        });
        $grandTotal = $this->hitungTotal($allTransaksi, $jenisPiutang);

        // Saldo awal
        $tanggalMulai = $request->filled('tanggal_mulai')
            ? Carbon::parse($request->tanggal_mulai)
            : Carbon::now()->startOfMonth();

        $saldoAwal = max(0, (float) $anggota->transaksi
            ->filter(function ($t) use ($keywords, $tanggalMulai) {
                $label     = strtolower($t->label ?? '');
                $isPiutang = false;
                foreach ($keywords as $keyword) {
                    if (str_contains($label, $keyword)) { $isPiutang = true; break; }
                }
                return $isPiutang && Carbon::parse($t->tanggal)->lt($tanggalMulai);
            })
            ->sum('jumlah'));

        $namaFile = 'rekap-piutang-' .
            str_replace(' ', '-', strtolower($request->nama_anggota)) .
            '-' . date('Y-m-d');

        if ($request->export === 'excel') {
            return Excel::download(
                new PiutangAnggotaExport($transaksi, $saldoAwal, $jenisPiutang),
                $namaFile . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.piutang-anggota.export-pdf', [
                'transaksi'    => $transaksi,
                'grandTotal'   => $grandTotal,
                'jenisPiutang' => $jenisPiutang,
                'saldoAwal'    => $saldoAwal,
            ])->setPaper('a4', 'portrait');

            return $pdf->download($namaFile . '.pdf');
        }

        abort(404);
    }
}
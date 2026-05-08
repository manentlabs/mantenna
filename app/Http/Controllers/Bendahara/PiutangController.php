<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\PiutangAwal;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PiutangExport;

class PiutangController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Ambil jenis piutang dinamis dari kolom tabel `piutang_awal`
    | Return: array kolom, misal ['piutang_pinjaman', 'piutang_jasa', ...]
    |--------------------------------------------------------------------------
    */
    private function getJenisPiutang(): array
    {
        $columns = Schema::getColumnListing('piutang_awal');

        return array_values(array_filter($columns, function ($col) {
            return str_starts_with($col, 'piutang_');
        }));
    }

    private function getKeyFromKolom(string $kolom): string
    {
        // 'piutang_pinjaman' → 'pinjaman'
        return str_replace('piutang_', '', $kolom);
    }

    /*
    |--------------------------------------------------------------------------
    | Hitung akumulasi piutang dari transaksi
    | Deteksi kategori via kolom `label` (konsisten dengan PiutangAnggotaController)
    |--------------------------------------------------------------------------
    */
    private function hitungDariTransaksi($transaksi, array $jenisPiutang): array
    {
        $hasil = array_fill_keys($jenisPiutang, 0);

        foreach ($transaksi as $t) {
            $label  = strtolower($t->label ?? '');
            $jumlah = (float) $t->jumlah;

            foreach ($jenisPiutang as $kolom) {
                $key = $this->getKeyFromKolom($kolom); // e.g. 'pinjaman'
                if (str_contains($label, 'piutang ' . str_replace('_', ' ', $key))) {
                    $hasil[$kolom] += $jumlah;
                    break; // satu transaksi hanya masuk satu kategori
                }
            }
        }

        // Pastikan tidak negatif
        foreach ($hasil as $k => $v) {
            $hasil[$k] = max(0, $v);
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | Map semua anggota dengan saldo piutang masing-masing
    | Logika sama dengan SimpananController::mapAnggotaWithSimpanan()
    |--------------------------------------------------------------------------
    */
    private function mapAnggotaWithPiutang($semuaAnggota, array $jenisPiutang, Request $request): \Illuminate\Support\Collection
    {
        $dari   = $request->get('tanggal_dari');
        $sampai = $request->get('tanggal_sampai');

        $includePiutangAwal = !$dari && !$sampai;

        // Index piutang_awal by anggota_id untuk lookup O(1)
        $piutangAwalMap = $includePiutangAwal
            ? PiutangAwal::all()->keyBy('anggota_id')
            : collect();

        $keywords = array_map(fn($kolom) =>
            'piutang ' . str_replace('_', ' ', $this->getKeyFromKolom($kolom)),
            $jenisPiutang
        );

        return $semuaAnggota->map(function ($anggota) use (
            $dari, $sampai, $jenisPiutang, $includePiutangAwal, $piutangAwalMap, $keywords
        ) {
            $transaksi = $anggota->transaksi;

            // Filter: hanya transaksi piutang
            $transaksi = $transaksi->filter(function ($t) use ($keywords) {
                $label = strtolower($t->label ?? '');
                foreach ($keywords as $keyword) {
                    if (str_contains($label, $keyword)) return true;
                }
                return false;
            });

            // Filter: rentang tanggal
            if ($dari) {
                $transaksi = $transaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->gte(Carbon::parse($dari))
                );
            }
            if ($sampai) {
                $transaksi = $transaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->lte(Carbon::parse($sampai))
                );
            }

            // Hitung dari transaksi
            $dariTransaksi = $this->hitungDariTransaksi($transaksi, $jenisPiutang);

            // Ambil piutang_awal (hanya jika tidak ada filter tanggal)
            $piutangAwal = $includePiutangAwal
                ? $piutangAwalMap->get($anggota->id)
                : null;

            $total = 0;
            foreach ($jenisPiutang as $kolom) {
                $nilaiTransaksi  = $dariTransaksi[$kolom];
                $nilaiPiutangAwal = $piutangAwal ? (float) ($piutangAwal->$kolom ?? 0) : 0;

                $anggota->$kolom = $nilaiTransaksi + $nilaiPiutangAwal;
                $total          += $anggota->$kolom;
            }

            $anggota->total_piutang = $total;

            return $anggota;
        });
    }

    // =========================================================================
    // INDEX
    // =========================================================================
    public function index(Request $request)
    {
        $jenisPiutang = $this->getJenisPiutang();

        $query = Anggota::with(['transaksi'])->orderBy('no_anggota');

        if ($request->filled('nama_anggota')) {
            $query->where('nama', $request->nama_anggota);
        }
        if ($request->filled('no_anggota')) {
            $query->where('no_anggota', $request->no_anggota);
        }

        $semuaAnggota = $query->get();

        $mapped = $this->mapAnggotaWithPiutang($semuaAnggota, $jenisPiutang, $request);

        // Manual pagination
        $perPage     = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginated   = new LengthAwarePaginator(
            $mapped->forPage($currentPage, $perPage)->values(),
            $mapped->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Saldo per jenis piutang (dinamis)
        $saldo = [];
        foreach ($jenisPiutang as $kolom) {
            $saldo[$kolom] = $mapped->sum($kolom);
        }

        $totalPiutang  = $mapped->sum('total_piutang');
        $jumlahAnggota = $mapped->filter(fn($a) => $a->total_piutang > 0)->count();

        // Total saldo awal dari tabel piutang_awal
        $allPiutangAwal       = PiutangAwal::all();
        $totalDariPiutangAwal = 0;
        foreach ($jenisPiutang as $kolom) {
            $totalDariPiutangAwal += $allPiutangAwal->sum($kolom);
        }

        // Total transaksi piutang bulan lalu
        $bulanLalu      = Carbon::now()->subMonth()->endOfMonth();
        $labelBulanLalu = Carbon::now()->subMonth()->translatedFormat('F Y');

        $keywords = array_map(fn($kolom) =>
            'piutang ' . str_replace('_', ' ', $this->getKeyFromKolom($kolom)),
            $jenisPiutang
        );

        $totalTransaksiBulanLalu = 0;
        foreach ($semuaAnggota as $anggota) {
            $transaksiLalu = $anggota->transaksi
                ->filter(function ($t) use ($keywords, $bulanLalu) {
                    $label = strtolower($t->label ?? '');
                    foreach ($keywords as $keyword) {
                        if (str_contains($label, $keyword)) return true;
                    }
                    return false;
                })
                ->filter(fn($t) => Carbon::parse($t->tanggal)->lte($bulanLalu));

            $hasilLalu = $this->hitungDariTransaksi($transaksiLalu, $jenisPiutang);
            foreach ($jenisPiutang as $kolom) {
                $totalTransaksiBulanLalu += $hasilLalu[$kolom];
            }
        }

        $totalSaldoAwal = $totalDariPiutangAwal + $totalTransaksiBulanLalu;

        // Dropdown
        $daftarAnggota = Anggota::orderBy('nama')->pluck('nama');
        $noAnggota     = Anggota::orderBy('no_anggota')->pluck('no_anggota');

        $filterTanggalDari   = $request->get('tanggal_dari');
        $filterTanggalSampai = $request->get('tanggal_sampai');
		$selectedAnggota = $request->input('nama_anggota');

        return view('bendahara.piutang.index', compact(
            'paginated',
            'saldo',
            'jenisPiutang',
            'totalPiutang',
            'jumlahAnggota',
            'totalSaldoAwal',
            'labelBulanLalu',
            'daftarAnggota',
            'selectedAnggota',
            'noAnggota',
            'filterTanggalDari',
            'filterTanggalSampai',
        ));
    }

    // =========================================================================
    // EXPORT
    // =========================================================================
    public function export(Request $request)
    {
        $jenisPiutang = $this->getJenisPiutang();

        $query = Anggota::with(['transaksi'])->orderBy('no_anggota');

        if ($request->filled('nama_anggota')) {
            $query->where('nama', $request->nama_anggota);
        }
        if ($request->filled('no_anggota')) {
            $query->where('no_anggota', $request->no_anggota);
        }

        $semuaAnggota = $query->get();
        $mapped       = $this->mapAnggotaWithPiutang($semuaAnggota, $jenisPiutang, $request);

        if ($mapped->isEmpty()) {
            return back()->with('error', 'Tidak ada data piutang yang sesuai filter.');
        }

        // Siapkan array untuk export
        $piutangArray = $mapped->map(function ($item) use ($jenisPiutang) {
            $row = [
                'no_anggota' => $item->no_anggota,
                'nama'       => $item->nama,
            ];
            foreach ($jenisPiutang as $kolom) {
                $row[$kolom] = $item->$kolom ?? 0;
            }
            $row['total_piutang'] = $item->total_piutang ?? 0;
            return $row;
        });

        $namaFile = 'laporan-piutang-' . date('Y-m-d');

        if ($request->export === 'excel') {
            return Excel::download(
                new PiutangExport($piutangArray, $jenisPiutang),
                $namaFile . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {
            // Hitung totals dari $mapped
            $totals = [];
            foreach ($jenisPiutang as $kolom) {
                $totals[$kolom] = $mapped->sum($kolom);
            }
            $totalAkhir = $mapped->sum('total_piutang');

            ini_set('memory_limit', '1024M');
            set_time_limit(300);

            $pdf = Pdf::loadView('bendahara.piutang.export-pdf', [
                'piutang'      => $mapped,
                'jenisPiutang' => $jenisPiutang,
                'totals'       => $totals,
                'totalAkhir'   => $totalAkhir,
            ])->setPaper('a4', 'landscape');

            return response()->streamDownload(
                fn() => print($pdf->output()),
                $namaFile . '.pdf'
            );
        }

        abort(400, 'Format export tidak valid.');
    }
}
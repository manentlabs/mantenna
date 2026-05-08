<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\SimpananAwal;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SimpananExport;

class SimpananController extends Controller
{

    private function getJenisSimpanan(): array
    {
        $columns = Schema::getColumnListing('simpanan_awal');

        return array_values(array_filter($columns, function ($col) {
            return str_starts_with($col, 'simpanan_');
        }));
    }

    private function getKeyFromKolom(string $kolom): string
    {
        // kolom: 'simpanan_pokok' → key: 'pokok'
        return str_replace('simpanan_', '', $kolom);
    }

    private function hitungDariTransaksi($transaksi, array $jenisSimpanan): array
    {
        $hasil = array_fill_keys($jenisSimpanan, 0);

        foreach ($transaksi as $t) {
            $ket    = strtolower($t->akun ?? '');
            $jumlah = (float) $t->jumlah;

            foreach ($jenisSimpanan as $kolom) {
                $key = $this->getKeyFromKolom($kolom); // e.g. 'pokok'
                if (str_contains($ket, $key)) {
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

    private function mapAnggotaWithSimpanan($semuaAnggota, array $jenisSimpanan, Request $request): \Illuminate\Support\Collection
    {
        $dari   = $request->get('tanggal_dari');
        $sampai = $request->get('tanggal_sampai');

        $includeSimpananAwal = !$dari && !$sampai;

        // Index simpanan_awal by anggota_id untuk lookup O(1)
        $simpananAwalMap = $includeSimpananAwal
            ? SimpananAwal::all()->keyBy('anggota_id')
            : collect();

        return $semuaAnggota->map(function ($anggota) use ($dari, $sampai, $jenisSimpanan, $includeSimpananAwal, $simpananAwalMap) {
            $transaksi = $anggota->transaksi;

            // Filter transaksi berdasarkan rentang tanggal jika diisi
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

            // Hitung akumulasi dari transaksi (sudah difilter atau semua)
            $dariTransaksi = $this->hitungDariTransaksi($transaksi, $jenisSimpanan);

            // Ambil saldo awal anggota ini (hanya jika tidak ada filter tanggal)
            $simpananAwal = $includeSimpananAwal
                ? $simpananAwalMap->get($anggota->id)
                : null;

            $total = 0;
            foreach ($jenisSimpanan as $kolom) {
                $nilaiTransaksi = $dariTransaksi[$kolom];
                // simpanan_awal hanya ditambahkan saat tidak ada filter tanggal
                $nilaiSaldoAwal = $simpananAwal ? (float) ($simpananAwal->$kolom ?? 0) : 0;

                $anggota->$kolom = $nilaiTransaksi + $nilaiSaldoAwal;
                $total          += $anggota->$kolom;
            }

            $anggota->total_simpanan = $total;

            return $anggota;
        });
    }


    public function index(Request $request)
    {
        $jenisSimpanan = $this->getJenisSimpanan();

        $query = Anggota::with(['transaksi'])->orderBy('no_anggota');

        if ($request->filled('nama_anggota')) {
            $query->where('nama', $request->nama_anggota);
        }
        if ($request->filled('no_anggota')) {
            $query->where('no_anggota', $request->no_anggota);
        }

        $semuaAnggota = $query->get();

        $mapped = $this->mapAnggotaWithSimpanan($semuaAnggota, $jenisSimpanan, $request);

        // Manual pagination
        $perPage     = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $simpanan    = new LengthAwarePaginator(
            $mapped->forPage($currentPage, $perPage)->values(),
            $mapped->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Saldo per jenis simpanan (dinamis) — sudah bebas double count
        $saldo = [];
        foreach ($jenisSimpanan as $kolom) {
            $saldo[$kolom] = $mapped->sum($kolom);
        }

        // Total simpanan akhir (saldo per jenis sudah dijumlah di $mapped)
        $simpananAkhir = $mapped->sum('total_simpanan');

        // Jumlah anggota yang punya simpanan > 0
        $jumlahAnggotaMenyimpan = $mapped->filter(fn($a) => $a->total_simpanan > 0)->count();

        $bulanLalu      = Carbon::now()->subMonth()->endOfMonth();
        $labelBulanLalu = Carbon::now()->subMonth()->translatedFormat('F Y');

        // Total saldo awal dari tabel simpanan_awal
        $allSimpananAwal       = SimpananAwal::all();
        $totalDariSimpananAwal = 0;
        foreach ($jenisSimpanan as $kolom) {
            $totalDariSimpananAwal += $allSimpananAwal->sum($kolom);
        }

        $totalTransaksiBulanLalu = 0;
        foreach ($semuaAnggota as $anggota) {
            $transaksiLalu = $anggota->transaksi->filter(fn($t) =>
                Carbon::parse($t->tanggal)->lte($bulanLalu)
            );
            $hasilLalu = $this->hitungDariTransaksi($transaksiLalu, $jenisSimpanan);
            foreach ($jenisSimpanan as $kolom) {
                $totalTransaksiBulanLalu += $hasilLalu[$kolom];
            }
        }

        $totalSaldoAwal = $totalDariSimpananAwal + $totalTransaksiBulanLalu;

        // Dropdown
        $namaAnggota = Anggota::orderBy('nama')->pluck('nama');
        $noAnggota   = Anggota::orderBy('no_anggota')->pluck('no_anggota');

        // Kirim nilai filter aktif ke view agar input form terisi
        $filterTanggalDari   = $request->get('tanggal_dari');
        $filterTanggalSampai = $request->get('tanggal_sampai');

        return view('bendahara.simpanan.index', compact(
            'simpanan',
            'saldo',
            'jenisSimpanan',
            'simpananAkhir',
            'jumlahAnggotaMenyimpan',
            'totalSaldoAwal',
            'labelBulanLalu',
            'namaAnggota',
            'noAnggota',
            'filterTanggalDari',
            'filterTanggalSampai',
        ));
    }

    public function export(Request $request)
    {
        $jenisSimpanan = $this->getJenisSimpanan();

        $query = Anggota::with(['transaksi'])->orderBy('no_anggota');

        if ($request->filled('nama_anggota')) {
            $query->where('nama', $request->nama_anggota);
        }
        if ($request->filled('no_anggota')) {
            $query->where('no_anggota', $request->no_anggota);
        }

        $semuaAnggota = $query->get();

        $mapped = $this->mapAnggotaWithSimpanan($semuaAnggota, $jenisSimpanan, $request);

        // Siapkan array untuk export
        $simpananArray = $mapped->map(function ($item) use ($jenisSimpanan) {
            $row = [
                'no_anggota' => $item->no_anggota,
                'nama'       => $item->nama,
            ];
            foreach ($jenisSimpanan as $kolom) {
                $row[$kolom] = $item->$kolom ?? 0;
            }
            $row['total_simpanan'] = $item->total_simpanan ?? 0;
            return $row;
        });

        if ($request->export === 'excel') {
            return Excel::download(
                new SimpananExport($simpananArray),
                'laporan-simpanan-akhir-' . date('Y-m-d') . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {
            // Hitung totals dari $mapped (semua data, bukan paginated)
            $totals = [];
            foreach ($jenisSimpanan as $kolom) {
                $totals[$kolom] = $mapped->sum($kolom);
            }
            $totalAkhir = $mapped->sum('total_simpanan');

            ini_set('memory_limit', '1024M');
			set_time_limit(300);

			$pdf = Pdf::loadView('bendahara.simpanan.export-pdf', [
				'simpanan'      => $mapped,
				'jenisSimpanan' => $jenisSimpanan,
				'totals'        => $totals,
				'totalAkhir'    => $totalAkhir,
			])->setPaper('a4', 'potrait');

			return response()->streamDownload(
				fn () => print($pdf->output()),
				'laporan-simpanan-akhir-' . date('Y-m-d') . '.pdf'
			);

            return $pdf->download('laporan-simpanan-akhir-' . date('Y-m-d') . '.pdf');
        }

        abort(400, 'Format export tidak valid.');
    }
}
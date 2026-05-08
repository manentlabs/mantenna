<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\TabunganAwal;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\TabunganExport;

class TabunganController extends Controller
{

    private function getJenisTabungan(): array
    {
        $columns = Schema::getColumnListing('tabungan_awal');

        return array_values(array_filter($columns, function ($col) {
            return str_starts_with($col, 'tabungan_');
        }));
    }

    private function getKeyFromKolom(string $kolom): string
    {
        // kolom: 'tabungan_qurban' → key: 'qurban'
        return str_replace('tabungan_', '', $kolom);
    }

    private function hitungDariTransaksi($transaksi, array $jenisTabungan): array
    {
        $hasil = array_fill_keys($jenisTabungan, 0);

        foreach ($transaksi as $t) {
            $ket    = strtolower($t->akun ?? '');
            $jumlah = (float) $t->jumlah;

            foreach ($jenisTabungan as $kolom) {
                $key = $this->getKeyFromKolom($kolom); // e.g. 'qurban'
                if (str_contains($ket, $key)) {
                    $hasil[$kolom] += $jumlah;
                    break; // satu transaksi hanya masuk satu kategori
                }
            }
        }

        foreach ($hasil as $k => $v) {
            $hasil[$k] = max(0, $v);
        }

        return $hasil;
    }

    private function mapAnggotaWithTabungan($semuaAnggota, array $jenisTabungan, Request $request): \Illuminate\Support\Collection
    {
        $dari   = $request->get('tanggal_dari');
        $sampai = $request->get('tanggal_sampai');

        $includTabunganAwal = !$dari && !$sampai;

        // Index tabungan_awal by anggota_id untuk lookup O(1)
        $tabunganAwalMap = $includTabunganAwal
            ? TabunganAwal::all()->keyBy('anggota_id')
            : collect();

        return $semuaAnggota->map(function ($anggota) use ($dari, $sampai, $jenisTabungan, $includTabunganAwal, $tabunganAwalMap) {

            $transaksi = $anggota->transaksi;

            // Filter hanya transaksi tabungan berdasarkan akun
            $transaksi = $transaksi->filter(function ($t) use ($jenisTabungan) {
                $ket = strtolower($t->akun ?? '');
                foreach ($jenisTabungan as $kolom) {
                    $key = $this->getKeyFromKolom($kolom);
                    if (str_contains($ket, $key)) return true;
                }
                return false;
            });

            // Filter rentang tanggal jika diisi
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

            // Hitung akumulasi dari transaksi
            $dariTransaksi = $this->hitungDariTransaksi($transaksi, $jenisTabungan);

            // Ambil tabungan awal (hanya jika tidak ada filter tanggal)
            $tabunganAwal = $includTabunganAwal
                ? $tabunganAwalMap->get($anggota->id)
                : null;

            $total = 0;
            foreach ($jenisTabungan as $kolom) {
                $nilaiTransaksi  = $dariTransaksi[$kolom];
                $nilaiTabunganAwal = $tabunganAwal ? (float) ($tabunganAwal->$kolom ?? 0) : 0;

                $anggota->$kolom = $nilaiTransaksi + $nilaiTabunganAwal;
                $total          += $anggota->$kolom;
            }

            $anggota->total_tabungan = $total;

            return $anggota;
        });
    }

    public function index(Request $request)
    {
        $jenisTabungan = $this->getJenisTabungan();

        $query = Anggota::with(['transaksi'])->orderBy('no_anggota');

        if ($request->filled('nama_anggota')) {
            $query->where('nama', $request->nama_anggota);
        }
        if ($request->filled('no_anggota')) {
            $query->where('no_anggota', $request->no_anggota);
        }

        $semuaAnggota = $query->get();

        $mapped = $this->mapAnggotaWithTabungan($semuaAnggota, $jenisTabungan, $request);

        // Pagination manual
        $perPage     = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginated   = new LengthAwarePaginator(
            $mapped->forPage($currentPage, $perPage)->values(),
            $mapped->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Saldo per jenis tabungan (dinamis)
        $saldo = [];
        foreach ($jenisTabungan as $kolom) {
            $saldo[$kolom] = $mapped->sum($kolom);
        }

        // Total tabungan akhir
        $totalTabunganAkhir = $mapped->sum('total_tabungan');

        // Jumlah anggota yang punya tabungan > 0
        $jumlahAnggotaMenabung = $mapped->filter(fn($a) => $a->total_tabungan > 0)->count();

        $bulanLalu      = Carbon::now()->subMonth()->endOfMonth();
        $labelBulanLalu = Carbon::now()->subMonth()->translatedFormat('F Y');

        // Total saldo awal dari tabel tabungan_awal
        $allTabunganAwal       = TabunganAwal::all();
        $totalDariTabunganAwal = 0;
        foreach ($jenisTabungan as $kolom) {
            $totalDariTabunganAwal += $allTabunganAwal->sum($kolom);
        }

        $totalTransaksiBulanLalu = 0;
        foreach ($semuaAnggota as $anggota) {
            $transaksiLalu = $anggota->transaksi->filter(fn($t) =>
                Carbon::parse($t->tanggal)->lte($bulanLalu)
            );
            $hasilLalu = $this->hitungDariTransaksi($transaksiLalu, $jenisTabungan);
            foreach ($jenisTabungan as $kolom) {
                $totalTransaksiBulanLalu += $hasilLalu[$kolom];
            }
        }

        $totalSaldoAwal = $totalDariTabunganAwal + $totalTransaksiBulanLalu;

        // Dropdown
        $daftarAnggota   = Anggota::orderBy('nama')->pluck('nama');
        $noAnggota       = Anggota::orderBy('no_anggota')->pluck('no_anggota');
        $selectedAnggota = $request->input('nama_anggota');

        $filterTanggalDari   = $request->get('tanggal_dari');
        $filterTanggalSampai = $request->get('tanggal_sampai');

        return view('bendahara.tabungan.index', compact(
            'paginated',
            'saldo',
            'jenisTabungan',
            'totalTabunganAkhir',
            'jumlahAnggotaMenabung',
            'totalSaldoAwal',
            'labelBulanLalu',
            'daftarAnggota',
            'noAnggota',
            'selectedAnggota',
            'filterTanggalDari',
            'filterTanggalSampai',
        ));
    }

	public function export(Request $request)
    {
        $jenisTabungan = $this->getJenisTabungan();

        $query = Anggota::with(['transaksi'])->orderBy('no_anggota');

        if ($request->filled('nama_anggota')) {
            $query->where('nama', $request->nama_anggota);
        }
        if ($request->filled('no_anggota')) {
            $query->where('no_anggota', $request->no_anggota);
        }

        $semuaAnggota = $query->get();
        $mapped       = $this->mapAnggotaWithTabungan($semuaAnggota, $jenisTabungan, $request);

        if ($mapped->isEmpty()) {
            return back()->with('error', 'Tidak ada data tabungan yang sesuai filter.');
        }

        // Siapkan array untuk export
        $tabunganArray = $mapped->map(function ($item) use ($jenisTabungan) {
            $row = [
                'no_anggota' => $item->no_anggota,
                'nama'       => $item->nama,
            ];
            foreach ($jenisTabungan as $kolom) {
                $row[$kolom] = $item->$kolom ?? 0;
            }
            $row['total_tabungan'] = $item->total_tabungan ?? 0;
            return $row;
        });

        $namaFile = 'laporan-tabungan-' . date('Y-m-d');

        if ($request->export === 'excel') {
            return Excel::download(
                new TabunganExport($tabunganArray, $jenisTabungan),
                $namaFile . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {
            $totals = [];
            foreach ($jenisTabungan as $kolom) {
                $totals[$kolom] = $mapped->sum($kolom);
            }
            $totalAkhir = $mapped->sum('total_tabungan');

            ini_set('memory_limit', '1024M');
            set_time_limit(300);

            $pdf = Pdf::loadView('bendahara.tabungan.export-pdf', [
                'tabungan'      => $mapped,
                'jenisTabungan' => $jenisTabungan,
                'totals'        => $totals,
                'totalAkhir'    => $totalAkhir,
            ])->setPaper('a4', 'portrait');

            return response()->streamDownload(
                fn() => print($pdf->output()),
                $namaFile . '.pdf'
            );
        }

        abort(400, 'Format export tidak valid.');
    }
}
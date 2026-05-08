<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\TabunganAwal;
use App\Exports\TabunganAnggotaExport;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TabunganAnggotaController extends Controller
{

    private function getJenisTabungan(): array
    {
        $columns = Schema::getColumnListing('tabungan_awal');

        return array_values(array_filter($columns, function ($col) {
            return str_starts_with($col, 'tabungan_');
        }));
    }

    private function getKey(string $kolom): string
    {
        return str_replace('tabungan_', '', $kolom);
    }

    private function buildAnggotaData(Anggota $anggota, Request $request, array $jenisTabungan): array
    {
        $transaksi = $anggota->transaksi;

        // Filter hanya transaksi tabungan berdasarkan akun
        $transaksi = $transaksi->filter(function ($t) use ($jenisTabungan) {
            $ket = strtolower($t->akun ?? '');
            foreach ($jenisTabungan as $kolom) {
                if (str_contains($ket, $this->getKey($kolom))) return true;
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

        if ($request->filled('search')) {
            $search    = strtolower($request->search);
            $transaksi = $transaksi->filter(fn($t) =>
                str_contains(strtolower($t->no_transaksi ?? ''), $search) ||
                str_contains(strtolower($t->akun ?? ''), $search)
            );
        }

        $hasil = array_fill_keys($jenisTabungan, 0);

        /*
        |--------------------------------------------------------------------------
        | Tambahkan Tabungan Awal
        |--------------------------------------------------------------------------
        */
        $tabunganAwal = TabunganAwal::where('anggota_id', $anggota->id)->first();

        if ($tabunganAwal) {
            foreach ($jenisTabungan as $kolom) {
                $hasil[$kolom] += (float) ($tabunganAwal->$kolom ?? 0);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Hitung transaksi pakai kolom akun
        |--------------------------------------------------------------------------
        */
        foreach ($transaksi as $t) {

            $ket    = strtolower($t->akun ?? '');
            $jumlah = (float) $t->jumlah;

            foreach ($jenisTabungan as $kolom) {
                if (str_contains($ket, $this->getKey($kolom))) {
                    $hasil[$kolom] += $jumlah;
                    break;
                }
            }
        }

        foreach ($hasil as $k => $v) {
            $hasil[$k] = max(0, $v);
        }

        return [
            'transaksi' => $transaksi->values(),
            'simpanan'  => $hasil,
            'total'     => array_sum($hasil),
        ];
    }

    public function index(Request $request)
    {
        $jenisTabungan = $this->getJenisTabungan();

        $perPage     = 10;
        $currentPage = (int) $request->get('page', 1);

        $transaksi = new LengthAwarePaginator(
            collect(), 0, $perPage, $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $ringkasan  = collect();
        $grandTotal = array_fill_keys($jenisTabungan, 0);
        $grandTotal['total'] = 0;

        $totalHariIni         = 0;
        $totalBulanIni        = 0;
        $totalNominalBulanIni = 0;
        $saldoAwal            = 0;

        if ($request->filled('nama_anggota')) {

            $anggota = Anggota::with(['transaksi' => function ($q) {
                $q->orderBy('tanggal', 'desc');
            }])->where('nama', $request->nama_anggota)->first();

            if ($anggota) {

                $data           = $this->buildAnggotaData($anggota, $request, $jenisTabungan);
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
                    'total'   => $data['total'],
                ]]);

                // Grand total untuk stats: hitung ulang TANPA filter tanggal & search
                $dataTotal = $this->buildAnggotaData(
                    $anggota,
                    new Request(['nama_anggota' => $request->nama_anggota]),
                    $jenisTabungan
                );

                foreach ($jenisTabungan as $kolom) {
                    $grandTotal[$kolom] = $dataTotal['simpanan'][$kolom] ?? 0;
                }
                $grandTotal['total'] = $dataTotal['total'];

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

                $tanggalMulai = $request->filled('tanggal_mulai')
                    ? Carbon::parse($request->tanggal_mulai)
                    : Carbon::now()->startOfMonth();

                // Saldo awal: tabungan_awal + transaksi sebelum tanggal_mulai
                $tabunganAwal = TabunganAwal::where('anggota_id', $anggota->id)->first();

                if ($tabunganAwal) {
                    foreach ($jenisTabungan as $kolom) {
                        $saldoAwal += (float) ($tabunganAwal->$kolom ?? 0);
                    }
                }

                foreach ($anggota->transaksi as $t) {
                    if (Carbon::parse($t->tanggal)->lt($tanggalMulai)) {
                        $ket = strtolower($t->akun ?? '');
                        foreach ($jenisTabungan as $kolom) {
                            if (str_contains($ket, $this->getKey($kolom))) {
                                $saldoAwal += (float) $t->jumlah;
                                break;
                            }
                        }
                    }
                }

                $saldoAwal = max(0, $saldoAwal);
            }
        }

        $namaAnggota = Anggota::orderBy('nama')->pluck('nama');

        return view('bendahara.tabungan-anggota.index', compact(
            'transaksi',
            'ringkasan',
            'grandTotal',
            'totalHariIni',
            'totalBulanIni',
            'totalNominalBulanIni',
            'namaAnggota',
            'saldoAwal',
            'jenisTabungan',
        ));
    }

    public function export(Request $request)
    {
        if (!$request->filled('nama_anggota')) {
            return back()->with('error', 'Pilih nama anggota terlebih dahulu sebelum export.');
        }

        $jenisTabungan = $this->getJenisTabungan();

        $anggota = Anggota::with(['transaksi' => function ($q) {
            $q->orderBy('tanggal', 'desc');
        }])->where('nama', $request->nama_anggota)->first();

        if (!$anggota) {
            return back()->with('error', 'Anggota tidak ditemukan.');
        }

        $data      = $this->buildAnggotaData($anggota, $request, $jenisTabungan);
        $transaksi = $data['transaksi'];

        // Grand total tanpa filter (untuk header PDF)
        $dataTotal = $this->buildAnggotaData(
            $anggota,
            new Request(['nama_anggota' => $request->nama_anggota]),
            $jenisTabungan
        );

        $grandTotal          = $dataTotal['simpanan'];
        $grandTotal['total'] = $dataTotal['total'];

        // Saldo awal: tabungan_awal + transaksi sebelum tanggal_mulai
        $tanggalMulai = $request->filled('tanggal_mulai')
            ? Carbon::parse($request->tanggal_mulai)
            : Carbon::now()->startOfMonth();

        $saldoAwal    = 0;
        $tabunganAwal = TabunganAwal::where('anggota_id', $anggota->id)->first();

        if ($tabunganAwal) {
            foreach ($jenisTabungan as $kolom) {
                $saldoAwal += (float) ($tabunganAwal->$kolom ?? 0);
            }
        }

        foreach ($anggota->transaksi as $t) {
            if (Carbon::parse($t->tanggal)->lt($tanggalMulai)) {
                $ket = strtolower($t->akun ?? '');
                foreach ($jenisTabungan as $kolom) {
                    if (str_contains($ket, $this->getKey($kolom))) {
                        $saldoAwal += (float) $t->jumlah;
                        break;
                    }
                }
            }
        }

        $saldoAwal = max(0, $saldoAwal);

        $namaFile = 'rekap-tabungan-' .
            str_replace(' ', '-', strtolower($request->nama_anggota)) .
            '-' . date('Y-m-d');

        if ($request->export === 'excel') {
            return Excel::download(
                new TabunganAnggotaExport($transaksi, $saldoAwal),
                $namaFile . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.tabungan-anggota.export-pdf', [
                'transaksi'     => $transaksi,
                'jenisTabungan' => $jenisTabungan,
                'grandTotal'    => $grandTotal,
                'total'         => $grandTotal['total'],
                'saldoAwal'     => $saldoAwal,
            ])->setPaper('a4', 'landscape');

            return $pdf->download($namaFile . '.pdf');
        }

        abort(404);
    }
}
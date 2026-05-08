<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\SimpananAwal;
use App\Exports\SimpananAnggotaExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SimpananAnggotaController extends Controller
{

    private function getJenisSimpanan(): array
    {
        $columns = Schema::getColumnListing('simpanan_awal');

        return array_values(array_filter($columns, function ($col) {
            return str_starts_with($col, 'simpanan_');
        }));
    }

    private function getKey(string $kolom): string
    {
        return str_replace('simpanan_', '', $kolom);
    }

    private function buildAnggotaData(Anggota $anggota, Request $request, array $jenisSimpanan): array
    {

        $transaksi = $anggota->transaksi;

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
            $search = strtolower($request->search);

            $transaksi = $transaksi->filter(fn($t) =>
                str_contains(strtolower($t->no_transaksi ?? ''), $search) ||
                str_contains(strtolower($t->akun ?? ''), $search)
            );
        }

        $hasil = array_fill_keys($jenisSimpanan, 0);

        /*
        |--------------------------------------------------------------------------
        | Tambahkan Simpanan Awal
        |--------------------------------------------------------------------------
        */
        $simpananAwal = SimpananAwal::where('anggota_id', $anggota->id)->first();

        if ($simpananAwal) {

            foreach ($jenisSimpanan as $kolom) {

                $hasil[$kolom] += (float) ($simpananAwal->$kolom ?? 0);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Hitung transaksi pakai kolom akun (bukan label)
        |--------------------------------------------------------------------------
        */
        foreach ($transaksi as $t) {

            $ket    = strtolower($t->akun ?? '');
            $jumlah = (float) $t->jumlah;

            foreach ($jenisSimpanan as $kolom) {

                $key = $this->getKey($kolom); // e.g. 'pokok'

                if (str_contains($ket, $key)) {
                    $hasil[$kolom] += $jumlah;
                    break; // satu transaksi hanya masuk satu kategori
                }
            }
        }

        foreach ($hasil as $k => $v) {
            $hasil[$k] = max(0, $v);
        }

        return [
            'transaksi' => $transaksi->values(),
            'simpanan'  => $hasil,
            'total'     => array_sum($hasil)
        ];
    }

    public function index(Request $request)
    {

        $jenisSimpanan = $this->getJenisSimpanan();

        $perPage     = 10;
        $currentPage = (int)$request->get('page', 1);

        $transaksi = new LengthAwarePaginator(
            collect(), 0, $perPage, $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $ringkasan  = collect();
        $grandTotal = array_fill_keys($jenisSimpanan, 0);
        $grandTotal['total'] = 0;

        $saldoAwal = 0;
        $totalHariIni = 0;
        $totalBulanIni = 0;
        $totalNominalBulanIni = 0;

        if ($request->filled('nama_anggota')) {

            $anggota = Anggota::with(['transaksi' => function ($q) {
                $q->with('referensi')->orderBy('tanggal', 'desc');
            }])->where('nama', $request->nama_anggota)->first();

            if ($anggota) {

                $data = $this->buildAnggotaData($anggota, $request, $jenisSimpanan);

                $semuaTransaksi = $data['transaksi'];

                $total = $semuaTransaksi->count();

                $transaksi = new LengthAwarePaginator(
                    $semuaTransaksi->forPage($currentPage, $perPage)->values(),
                    $total,
                    $perPage,
                    $currentPage,
                    ['path' => $request->url(), 'query' => $request->query()]
                );

                $ringkasan = collect([[
                    'anggota' => $anggota->nama,
                    'total'   => $data['total']
                ]]);

                // Grand total untuk stats card: hitung ulang TANPA filter tanggal & search
                $dataTotal = $this->buildAnggotaData($anggota, new Request(['nama_anggota' => $request->nama_anggota]), $jenisSimpanan);

                foreach ($jenisSimpanan as $kolom) {
                    $grandTotal[$kolom] = $dataTotal['simpanan'][$kolom] ?? 0;
                }

                $grandTotal['total'] = $dataTotal['total'];

                $now = Carbon::now();

                $totalHariIni = $semuaTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->isToday()
                )->count();

                $totalBulanIni = $semuaTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->month === $now->month &&
                    Carbon::parse($t->tanggal)->year === $now->year
                )->count();

                $totalNominalBulanIni = $semuaTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->month === $now->month &&
                    Carbon::parse($t->tanggal)->year === $now->year
                )->sum('jumlah');

                $tanggalMulai = $request->filled('tanggal_mulai')
                    ? Carbon::parse($request->tanggal_mulai)
                    : Carbon::now()->startOfMonth();

                // Tambahkan saldo dari simpanan_awal
                $simpananAwal = SimpananAwal::where('anggota_id', $anggota->id)->first();

                if ($simpananAwal) {
                    foreach ($jenisSimpanan as $kolom) {
                        $saldoAwal += (float) ($simpananAwal->$kolom ?? 0);
                    }
                }

                // Tambahkan transaksi sebelum tanggal mulai
                foreach ($anggota->transaksi as $t) {

                    if (Carbon::parse($t->tanggal)->lt($tanggalMulai)) {

                        $ket = strtolower($t->akun ?? '');

                        foreach ($jenisSimpanan as $kolom) {
                            $key = $this->getKey($kolom);
                            if (str_contains($ket, $key)) {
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

        return view('bendahara.simpanan-anggota.index', compact(
            'transaksi',
            'ringkasan',
            'grandTotal',
            'totalHariIni',
            'totalBulanIni',
            'totalNominalBulanIni',
            'namaAnggota',
            'saldoAwal',
            'jenisSimpanan'
        ));
    }

    public function export(Request $request)
    {

        if (!$request->filled('nama_anggota')) {
            return back()->with('error', 'Pilih nama anggota terlebih dahulu.');
        }

        $jenisSimpanan = $this->getJenisSimpanan();

        $anggota = Anggota::with(['transaksi' => function ($q) {
            $q->with('referensi')->orderBy('tanggal', 'desc');
        }])->where('nama', $request->nama_anggota)->first();

        if (!$anggota) {
            return back()->with('error', 'Anggota tidak ditemukan.');
        }

        $data = $this->buildAnggotaData($anggota, $request, $jenisSimpanan);

        $transaksi = $data['transaksi'];

        $namaFile = 'rekap-simpanan-' .
            str_replace(' ', '-', strtolower($request->nama_anggota)) .
            '-' . date('Y-m-d');

        if ($request->export === 'excel') {

            return Excel::download(
                new SimpananAnggotaExport($transaksi),
                $namaFile . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {

            $pdf = Pdf::loadView(
                'bendahara.simpanan-anggota.export-pdf',
                [
                    'transaksi'      => $transaksi,
                    'jenisSimpanan'  => $jenisSimpanan,
                    'grandTotal'     => $data['simpanan'],
                    'total'          => $data['total']
                ]
            )->setPaper('a4', 'potrait');

            return $pdf->download($namaFile . '.pdf');
        }

        abort(404);
    }
}
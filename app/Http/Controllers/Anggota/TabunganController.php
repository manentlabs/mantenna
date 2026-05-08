<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\TabunganAwal;
use Illuminate\Http\Request;

class TabunganController extends Controller
{
    private function getJenisTabungan(): array
    {
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('tabungan_awal');

        return array_values(array_filter($columns, fn($col) => str_starts_with($col, 'tabungan_')));
    }

    public function index()
    {
        $jenisTabungan = $this->getJenisTabungan();
        $anggota       = auth()->user()->load('transaksi');
        $tabunganAwal  = TabunganAwal::where('anggota_id', $anggota->id)->first();

        $saldo         = [];
        $totalTabungan = 0;

        foreach ($jenisTabungan as $kolom) {
            $key = str_replace('tabungan_', '', $kolom);

            $nilaiTransaksi = $anggota->transaksi
                ->filter(fn($t) => str_contains(strtolower($t->akun ?? ''), $key))
                ->sum(fn($t) => (float) $t->jumlah);

            $nilaiAwal = $tabunganAwal ? (float) ($tabunganAwal->$kolom ?? 0) : 0;

            $nilai = max(0, $nilaiTransaksi + $nilaiAwal);

            $anggota->$kolom = $nilai;
            $saldo[$kolom]   = $nilai;
            $totalTabungan  += $nilai;
        }

        $totalSaldoAwal = $tabunganAwal
            ? collect($jenisTabungan)->sum(fn($k) => (float) ($tabunganAwal->$k ?? 0))
            : 0;

        return view('anggota.tabungan.index', compact(
            'anggota',
            'saldo',
            'jenisTabungan',
            'totalSaldoAwal',
            'totalTabungan',
        ));
    }
}
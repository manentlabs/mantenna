<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\SimpananAwal;

class SimpananController extends Controller
{
    private function getJenisSimpanan(): array
    {
        $columns = \Illuminate\Support\Facades\Schema::getColumnListing('simpanan_awal');

        return array_values(array_filter($columns, fn($col) => str_starts_with($col, 'simpanan_')));
    }

    public function index()
    {
        $jenisSimpanan = $this->getJenisSimpanan();
        $anggota       = auth()->user()->load('transaksi');
        $simpananAwal  = SimpananAwal::where('anggota_id', $anggota->id)->first();

        $saldo = [];
        $totalSimpanan = 0;

        foreach ($jenisSimpanan as $kolom) {
            $key = str_replace('simpanan_', '', $kolom);

            $nilaiTransaksi = $anggota->transaksi
                ->filter(fn($t) => str_contains(strtolower($t->akun ?? ''), $key))
                ->sum(fn($t) => (float) $t->jumlah);

            $nilaiAwal = $simpananAwal ? (float) ($simpananAwal->$kolom ?? 0) : 0;

            $nilai = max(0, $nilaiTransaksi + $nilaiAwal);

            $anggota->$kolom = $nilai;
            $saldo[$kolom]   = $nilai;
            $totalSimpanan  += $nilai;
        }

        $totalSaldoAwal = $simpananAwal
            ? collect($jenisSimpanan)->sum(fn($k) => (float) ($simpananAwal->$k ?? 0))
            : 0;

        return view('anggota.simpanan.index', compact(
            'anggota',
            'saldo',
            'jenisSimpanan',
            'totalSaldoAwal',
            'totalSimpanan',
        ));
    }
}
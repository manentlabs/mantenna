<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\PiutangAwal;
use Illuminate\Support\Facades\Schema;

class PiutangController extends Controller
{
    private function getJenisPiutang(): array
    {
        $columns = Schema::getColumnListing('piutang_awal');

        return array_values(array_filter($columns, fn($col) => str_starts_with($col, 'piutang_')));
    }

    public function index()
    {
        $jenisPiutang = $this->getJenisPiutang();
        $anggota      = auth()->user()->load('transaksi');
        $piutangAwal  = PiutangAwal::where('anggota_id', $anggota->id)->first();

        $saldo        = [];
        $totalPiutang = 0;

        foreach ($jenisPiutang as $kolom) {
            $key     = str_replace('piutang_', '', $kolom);
            $keyword = 'piutang ' . str_replace('_', ' ', $key);

            $nilaiTransaksi = $anggota->transaksi
                ->filter(fn($t) => str_contains(strtolower($t->label ?? ''), $keyword))
                ->sum(fn($t) => (float) $t->jumlah);

            $nilaiAwal = $piutangAwal ? (float) ($piutangAwal->$kolom ?? 0) : 0;

            $nilai = max(0, $nilaiTransaksi + $nilaiAwal);

            $anggota->$kolom = $nilai;
            $saldo[$kolom]   = $nilai;
            $totalPiutang   += $nilai;
        }

        $totalSaldoAwal = $piutangAwal
            ? collect($jenisPiutang)->sum(fn($k) => (float) ($piutangAwal->$k ?? 0))
            : 0;

        return view('anggota.piutang.index', compact(
            'anggota',
            'saldo',
            'jenisPiutang',
            'totalSaldoAwal',
            'totalPiutang',
        ));
    }
}
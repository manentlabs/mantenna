<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['referensi','anggota'])
            ->where('user_id', Auth::id()) // hanya transaksi user login
            ->orderBy('tanggal', 'desc');

        // filter tanggal saja
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        $transaksi = $query->paginate(10)->withQueryString();

        $today = Carbon::today();
        $now   = Carbon::now();

        $baseQuery = Transaksi::where('user_id', Auth::id());

        if ($request->filled('tanggal_mulai')) {
            $baseQuery->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $baseQuery->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        $totalHariIni = (clone $baseQuery)
            ->whereDate('tanggal', $today)
            ->count();

        $totalBulanIni = (clone $baseQuery)
            ->whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)
            ->count();

        $nominalTotal = (clone $baseQuery)->sum('jumlah');

        $nominalHariIni = (clone $baseQuery)
            ->whereDate('tanggal', $today)
            ->sum('jumlah');

        $nominalBulanIni = (clone $baseQuery)
            ->whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)
            ->sum('jumlah');

        return view('anggota.transaksi.index', compact(
            'transaksi',
            'totalHariIni',
            'totalBulanIni',
            'nominalTotal',
            'nominalHariIni',
            'nominalBulanIni'
        ));
    }
}
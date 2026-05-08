<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Referensi;
use App\Models\Akun;
use Illuminate\Http\Request;

class ReferensiController extends Controller
{
    public function index()
    {
        $referensi = Referensi::with(['akunDebet', 'akunKredit'])
            ->orderByRaw("
                CAST(REGEXP_SUBSTR(kode, '^[0-9]+') AS UNSIGNED),
                REGEXP_SUBSTR(kode, '[a-zA-Z]+$')
            ")
            ->paginate(10);

        $totalReferensi = Referensi::count();

        $totalKategori = Referensi::select('akun_debet')
            ->whereNotNull('akun_debet')
            ->union(
                Referensi::select('akun_kredit')->whereNotNull('akun_kredit')
            )
            ->distinct()
            ->count();

        return view(
            'bendahara.referensi.index',
            compact('referensi', 'totalReferensi', 'totalKategori')
        );
    }

    public function create()
    {
        $akun = Akun::orderBy('kode_akun')->get();

        return view('bendahara.referensi.create', compact('akun'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'             => 'required|string|max:10|unique:kode_referensi,kode',
            'uraian_transaksi' => 'required|string|max:255',
            'akun_debet'       => 'nullable|string|max:100',
            'akun_kredit'      => 'nullable|string|max:100',
            'akun_debet_id'    => 'nullable|exists:akun,id',
            'akun_kredit_id'   => 'nullable|exists:akun,id',
        ]);

        $validated['label'] = $validated['kode'] . ' - ' . $validated['uraian_transaksi'];

        Referensi::create($validated);

        return redirect()
            ->route('bendahara.referensi.index')
            ->with('success', 'Kode referensi berhasil ditambahkan');
    }

    public function edit(Referensi $referensi)
    {
        $akun = Akun::orderBy('kode_akun')->get();

        return view('bendahara.referensi.edit', compact('referensi', 'akun'));
    }

    public function update(Request $request, Referensi $referensi)
    {
        $validated = $request->validate([
            'kode'             => 'required|string|max:10|unique:kode_referensi,kode,' . $referensi->id,
            'uraian_transaksi' => 'required|string|max:255',
            'akun_debet'       => 'nullable|string|max:100',
            'akun_kredit'      => 'nullable|string|max:100',
            'akun_debet_id'    => 'nullable|exists:akun,id',
            'akun_kredit_id'   => 'nullable|exists:akun,id',
        ]);

        $validated['label'] = $validated['kode'] . ' - ' . $validated['uraian_transaksi'];

        $referensi->update($validated);

        return redirect()
            ->route('bendahara.referensi.index')
            ->with('success', 'Kode referensi berhasil diperbarui');
    }


    public function destroy(Referensi $referensi)
	{
		$dipakai = \App\Models\Transaksi::where('kode_referensi_id', $referensi->id)->exists();

		if ($dipakai) {
			return back()->with('error', 'Referensi tidak dapat dihapus karena sudah digunakan dalam transaksi.');
		}

		$referensi->delete();
		return back()->with('success', 'Referensi berhasil dihapus.');
	}
}
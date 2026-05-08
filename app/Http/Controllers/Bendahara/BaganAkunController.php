<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BaganAkunController extends Controller
{
	public function index()
	{
		// Ambil semua akun induk beserta children (hingga 2 level)
		$akuns = Akun::whereNull('parent_id')
			->with('children.children') // eager load 2 level
			->orderBy('kode_akun')
			->get(); // <-- jangan lupa tanda kurung () di get

		// Statistik
		$totalParent = Akun::whereNull('parent_id')->count();
		$totalChildren = Akun::whereNotNull('parent_id')->count();
		$totalAkun = Akun::count();

		return view('bendahara.bagan-akun.index', compact(
			'akuns',
			'totalParent',
			'totalChildren',
			'totalAkun'
		));
	}

	
    public function create()
    {
        $parents = Akun::orderBy('kode_akun')->get();
        return view('bendahara.bagan-akun.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_akun' => 'required|string|max:20|unique:akun,kode_akun',
            'nama_akun' => 'required|string|max:255',
            'tipe_akun' => [
                'required',
                Rule::in(['aset', 'kewajiban', 'modal', 'pendapatan', 'beban'])
            ],
            'parent_id' => 'nullable|exists:akun,id',
        ], [
            'kode_akun.unique' => 'Kode akun sudah digunakan.',
        ]);

        Akun::create($validated);

        return redirect()
            ->route('bendahara.bagan-akun.index')
            ->with('success', 'Akun berhasil ditambahkan');
    }

    public function edit($id)
    {
        $akun = Akun::findOrFail($id);

        // Ambil semua akun kecuali akun yang sedang diedit dan childnya
        $excludeIds = $akun->children()->pluck('id')->toArray();
        $excludeIds[] = $akun->id;

        $parents = Akun::whereNotIn('id', $excludeIds)
            ->orderBy('kode_akun')
            ->get();

        return view('bendahara.bagan-akun.edit', compact('akun', 'parents'));
    }

    public function update(Request $request, $id)
    {
        $akun = Akun::findOrFail($id);

        $validated = $request->validate([
            'kode_akun' => [
                'required',
                'string',
                'max:20',
                Rule::unique('akun', 'kode_akun')->ignore($akun->id),
            ],
            'nama_akun' => 'required|string|max:255',
            'tipe_akun' => [
                'required',
                Rule::in(['aset', 'kewajiban', 'modal', 'pendapatan', 'beban'])
            ],
            'parent_id' => 'nullable|exists:akun,id',
        ]);

        // Cegah parent ke dirinya sendiri
        if ($validated['parent_id'] == $akun->id) {
            return back()->withErrors([
                'parent_id' => 'Parent akun tidak boleh dirinya sendiri'
            ]);
        }

        // Cegah parent menjadi salah satu child-nya
        if ($akun->children()->pluck('id')->contains($validated['parent_id'])) {
            return back()->withErrors([
                'parent_id' => 'Parent akun tidak boleh salah satu sub-akun'
            ]);
        }

        $akun->update($validated);

        return redirect()
            ->route('bendahara.bagan-akun.index')
            ->with('success', 'Akun berhasil diperbarui');
    }

    public function destroy($id)
    {
        $akun = Akun::findOrFail($id);

        if ($akun->children()->count() > 0) {
            return back()->withErrors([
                'error' => 'Akun ini memiliki sub-akun, tidak bisa dihapus'
            ]);
        }

        $nama = $akun->nama_akun;
        $akun->delete();

        return redirect()
            ->route('bendahara.bagan-akun.index')
            ->with('success', "Akun {$nama} berhasil dihapus");
    }

    public function search(Request $request)
    {
        $term = $request->input('q');

        $accounts = Akun::where('nama_akun', 'LIKE', "%{$term}%")
            ->orWhere('kode_akun', 'LIKE', "%{$term}%")
            ->where('is_active', 1)
            ->limit(5)
            ->get(['id', 'kode_akun', 'nama_akun']);

        return response()->json($accounts);
    }
}

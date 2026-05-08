<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wilayah;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::orderBy('nama')->paginate(10);
        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
		$kecamatans = Wilayah::daftarKecamatan();
        return view('admin.anggota.create', compact('kecamatans'));
    }

    public function store(Request $request)
	{
		$validated = $request->validate([
			'no_anggota'     => 'required|string|max:20|unique:anggota,no_anggota',
			'nama'           => 'required|string|max:255',
			'alamat'         => 'required|string|min:10',
			'desa'           => 'required|string',
			'kecamatan'      => 'required|string',
			'no_hp'          => 'required|string',
			'tanggal_gabung' => 'required|date|before_or_equal:today',
		], [
			'no_anggota.unique' => 'Nomor anggota ini sudah terdaftar.',
			'tanggal_gabung.before_or_equal' => 'Tanggal gabung tidak boleh di masa depan.',
		]);

		Anggota::create($validated);

		return redirect()->route('admin.anggota.index')
			->with('success', 'Anggota berhasil ditambahkan!');
	}

    public function edit($id)
	{
		$anggota     = Anggota::findOrFail($id);
		$kecamatans = Wilayah::daftarKecamatan();

		return view('admin.anggota.edit', compact('anggota', 'kecamatans'));
	}

	public function update(Request $request, $id)
    {
        try {
            $anggota = Anggota::findOrFail($id);
            
            \Log::info('Update Anggota - Start', [
                'anggota_id' => $anggota->id,
                'request_data' => $request->all()
            ]);

            $validated = $request->validate([
                'no_anggota' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('anggota', 'no_anggota')->ignore($id),
                ],
                'nama'           => 'required|string|max:255',
                'alamat'         => 'required|string|min:10',
                'desa'           => 'required|string',
                'kecamatan'      => 'required|string',
                'no_hp'          => 'required|string',
                'tanggal_gabung' => 'required|date|before_or_equal:today',
                'status'         => 'nullable|in:aktif,nonaktif',
                'tanggal_keluar' => 'nullable|date|after_or_equal:tanggal_gabung',
            ], [
                'no_anggota.unique' => 'Nomor anggota ini sudah terdaftar.',
                'tanggal_gabung.before_or_equal' => 'Tanggal gabung tidak boleh di masa depan.',
                'tanggal_keluar.after_or_equal' => 'Tanggal keluar harus setelah tanggal gabung.',
            ]);

            \Log::info('Update Anggota - Validated Data', ['validated' => $validated]);

            $anggota->update($validated);

            \Log::info('Update Anggota - Success', ['anggota_id' => $anggota->id]);

            return redirect()
                ->route('admin.anggota.index')
                ->with('success', 'Data anggota berhasil diperbarui');

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Update Anggota - Validation Error', [
                'errors' => $e->errors(),
                'anggota_id' => $id
            ]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Update Anggota - Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'anggota_id' => $id
            ]);
            
            return redirect()
                ->route('admin.anggota.index')
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

	public function destroy($id)
	{
		$anggota = Anggota::findOrFail($id);
		$nama = $anggota->nama; // Simpan nama untuk notifikasi
		
		// Hard delete (menghapus permanen dari database)
		$anggota->delete();
		
		return redirect()->route('admin.anggota.index')
						->with('success', "Data anggota {$nama} berhasil dihapus");
	}
	
	public function search(Request $request)
	{
		$keyword = $request->q;

		if (strlen($keyword) < 2) {
			return response()->json([]);
		}

		return Anggota::where('nama', 'like', "%{$keyword}%")
			->orderBy('nama')
			->limit(10)
			->get([
				'id',
				'no_anggota',
				'nama'
			]);
	}

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();

        // Jika belum ada data, arahkan ke create
        if (!$pengaturan) {
            return redirect()->route('admin.pengaturan.create');
        }

        return view('admin.pengaturan.edit', compact('pengaturan'));
    }

    public function create()
    {
        return view('admin.pengaturan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        // Upload Background
		if ($request->hasFile('background_website')) {
			$file = $request->file('background_website');
			$namaFile = time().'_bg_'.$file->getClientOriginalName();
			$file->move(public_path('pengaturan'), $namaFile);
			$data['background_website'] = 'pengaturan/'.$namaFile;
		}

		// Upload Logo Website
		if ($request->hasFile('logo_website')) {
			$file = $request->file('logo_website');
			$namaFile = time().'_logo_web_'.$file->getClientOriginalName();
			$file->move(public_path('pengaturan'), $namaFile);
			$data['logo_website'] = 'pengaturan/'.$namaFile;
		}

		// Upload Logo Koperasi
		if ($request->hasFile('logo_koperasi')) {
			$file = $request->file('logo_koperasi');
			$namaFile = time().'_logo_kop_'.$file->getClientOriginalName();
			$file->move(public_path('pengaturan'), $namaFile);
			$data['logo_koperasi'] = 'pengaturan/'.$namaFile;
		}


        Pengaturan::create($data);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function edit(Pengaturan $pengaturan)
    {
        return view('admin.pengaturan.edit', compact('pengaturan'));
    }

    public function update(Request $request, Pengaturan $pengaturan)
    {
        $data = $this->validateData($request);

        // Background
		if ($request->hasFile('background_website')) {

			if ($pengaturan->background_website &&
				File::exists(public_path($pengaturan->background_website))) {
				File::delete(public_path($pengaturan->background_website));
			}

			$file = $request->file('background_website');
			$namaFile = time().'_bg_'.$file->getClientOriginalName();
			$file->move(public_path('pengaturan'), $namaFile);
			$data['background_website'] = 'pengaturan/'.$namaFile;
		}

		// Logo Website
		if ($request->hasFile('logo_website')) {

			if ($pengaturan->logo_website &&
				File::exists(public_path($pengaturan->logo_website))) {
				File::delete(public_path($pengaturan->logo_website));
			}

			$file = $request->file('logo_website');
			$namaFile = time().'_logo_web_'.$file->getClientOriginalName();
			$file->move(public_path('pengaturan'), $namaFile);
			$data['logo_website'] = 'pengaturan/'.$namaFile;
		}

		// Logo Koperasi
		if ($request->hasFile('logo_koperasi')) {

			if ($pengaturan->logo_koperasi &&
				File::exists(public_path($pengaturan->logo_koperasi))) {
				File::delete(public_path($pengaturan->logo_koperasi));
			}

			$file = $request->file('logo_koperasi');
			$namaFile = time().'_logo_kop_'.$file->getClientOriginalName();
			$file->move(public_path('pengaturan'), $namaFile);
			$data['logo_koperasi'] = 'pengaturan/'.$namaFile;
		}


        $pengaturan->update($data);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function destroy(Pengaturan $pengaturan)
    {
        // Hapus file terkait
        foreach ([
            'background_website',
            'logo_website',
            'logo_koperasi'
        ] as $file) {
            if ($pengaturan->$file) {
                Storage::disk('public')->delete($pengaturan->$file);
            }
        }

        $pengaturan->delete();

        return redirect()
            ->route('pengaturan.create')
            ->with('success', 'Pengaturan berhasil dihapus.');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'nama_koperasi' => 'required|string|max:255',
            'nama_ketua' => 'required|string|max:255',
            'alamat_koperasi' => 'required|string',
            'nama_website' => 'required|string|max:255',
            'warna_layout' => 'required|string|max:20',

            'background_website' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo_website' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo_koperasi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}

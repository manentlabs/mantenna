<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan) {
            return redirect()->route('bendahara.pengaturan.create');
        }

        return view('bendahara.pengaturan.edit', compact('pengaturan'));
    }

    public function create()
    {
        return view('bendahara.pengaturan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        // normalisasi array
        $data['jenis_simpanan']   = $this->cleanArray($request->simpanan ?? []);
        $data['jenis_tabungan']   = $this->cleanArray($request->tabungan ?? []);
        $data['jenis_piutang']    = $this->cleanArray($request->piutang ?? []);
        $data['jenis_pendapatan'] = $this->cleanArray($request->pendapatan ?? []);

        $pengaturan = Pengaturan::first();

        if ($pengaturan) {
            $pengaturan->update($data);
        } else {
            $pengaturan = Pengaturan::create($data);
        }

        // generate kolom otomatis
        $pengaturan->jenis_simpanan   = $this->generateColumns('simpanan_awal','simpanan',$data['jenis_simpanan']);
        $pengaturan->jenis_tabungan   = $this->generateColumns('tabungan_awal','tabungan',$data['jenis_tabungan']);
        $pengaturan->jenis_piutang    = $this->generateColumns('piutang_awal','piutang',$data['jenis_piutang']);
        $pengaturan->jenis_pendapatan = $this->generateColumns('pendapatan_awal','pendapatan',$data['jenis_pendapatan']);

        $pengaturan->save();

        return redirect()
            ->route('bendahara.pengaturan.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function edit(Pengaturan $pengaturan)
    {
        return view('bendahara.pengaturan.edit', compact('pengaturan'));
    }

    public function update(Request $request, Pengaturan $pengaturan)
    {
        $data = $this->validateData($request);

        // normalisasi array
        $data['jenis_simpanan']   = $this->cleanArray($request->simpanan ?? []);
        $data['jenis_tabungan']   = $this->cleanArray($request->tabungan ?? []);
        $data['jenis_piutang']    = $this->cleanArray($request->piutang ?? []);
        $data['jenis_pendapatan'] = $this->cleanArray($request->pendapatan ?? []);

        $pengaturan->update($data);

        // generate kolom otomatis
        $pengaturan->jenis_simpanan   = $this->generateColumns('simpanan_awal','simpanan',$data['jenis_simpanan']);
        $pengaturan->jenis_tabungan   = $this->generateColumns('tabungan_awal','tabungan',$data['jenis_tabungan']);
        $pengaturan->jenis_piutang    = $this->generateColumns('piutang_awal','piutang',$data['jenis_piutang']);
        $pengaturan->jenis_pendapatan = $this->generateColumns('pendapatan_awal','pendapatan',$data['jenis_pendapatan']);

        $pengaturan->save();

        return redirect()
            ->route('bendahara.pengaturan.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'nama_koperasi'   => 'required|string|max:255',
            'nama_ketua'      => 'required|string|max:255',
            'alamat_koperasi' => 'required|string',

            'no_badan_hukum'  => 'required|string|max:50',
            'tgl_badan_hukum' => 'required|date',
            'tgl_awal'        => 'required|date',

            'simpanan' => 'nullable|array',
            'simpanan.*' => 'nullable|string|max:255',

            'tabungan' => 'nullable|array',
            'tabungan.*' => 'nullable|string|max:255',

            'piutang' => 'nullable|array',
            'piutang.*' => 'nullable|string|max:255',

            'pendapatan' => 'nullable|array',
            'pendapatan.*' => 'nullable|string|max:255',
        ]);
    }

    private function cleanArray($array)
	{
		$array = array_map(function ($v) {

			$v = trim($v);

			$v = preg_replace('/^(simpanan_|tabungan_|piutang_|pendapatan_)/','',$v);

			return $v;

		}, $array);

		$array = array_filter($array);
		$array = array_unique($array);

		return array_values($array);
	}

    private function generateColumns($tableName, $prefix, $items)
	{
		$items = array_filter($items ?? []);

		$columns = Schema::getColumnListing($tableName);

		$existingColumns = array_filter($columns, fn($col) => str_starts_with($col, $prefix.'_'));

		$newColumns = [];

		foreach ($items as $nama) {

			// slug nama
			$slug = Str::slug($nama,'_');

			// jika sudah ada prefix hapus dulu
			if (str_starts_with($slug, $prefix.'_')) {
				$slug = substr($slug, strlen($prefix.'_'));
			}

			// buat nama kolom final
			$column = $prefix.'_'.$slug;

			if (in_array($column, $newColumns)) {
				continue;
			}

			$newColumns[] = $column;

			if (!Schema::hasColumn($tableName, $column)) {

				Schema::table($tableName, function(Blueprint $table) use ($column) {
					$table->decimal($column, 15, 2)->default(0);
				});

			}
		}

		// hapus kolom lama jika tidak dipakai dan kosong
		foreach ($existingColumns as $col) {

			if (!in_array($col, $newColumns)) {

				$hasData = DB::table($tableName)
					->where($col,'!=',0)
					->exists();

				if (!$hasData) {

					Schema::table($tableName, function(Blueprint $table) use ($col) {
						$table->dropColumn($col);
					});

				} else {

					// kalau ada data tetap dipakai
					$newColumns[] = $col;

				}
			}
		}

		return array_values(array_unique($newColumns));
	}
}
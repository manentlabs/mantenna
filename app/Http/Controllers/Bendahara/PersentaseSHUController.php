<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\PersentaseSHU;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PersentaseSHUController extends Controller
{
    public function index()
    {
        $items = PersentaseSHU::orderBy('id')->get();
        return view('bendahara.persentase-shu.index', compact('items'));
    }

    public function create()
    {
        return view('bendahara.persentase-shu.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'keterangan' => 'required|string|max:255',
            'persentase' => 'required|numeric|min:0|max:100',
        ]);

        PersentaseSHU::create($data);

        return redirect()->route('bendahara.persentase-shu.index')
                         ->with('success','Persentase SHU berhasil ditambahkan.');
    }

	public function edit($id)
	{
		$persentaseSHU = PersentaseSHU::findOrFail($id);

		return view('bendahara.persentase-shu.edit', compact('persentaseSHU'));
	}

	public function update(Request $request, $id)
	{
		$persentaseSHU = PersentaseSHU::findOrFail($id);

		$data = $request->validate([
			'keterangan' => 'required|string|max:255',
			'persentase' => 'required|numeric|min:0|max:100',
		]);

		$persentaseSHU->update($data);

		return redirect()->route('bendahara.persentase-shu.index')
						 ->with('success','Persentase SHU berhasil diperbarui.');
	}

	public function destroy($id)
	{
		$persentaseSHU = PersentaseSHU::findOrFail($id);

		$persentaseSHU->delete();

		return redirect()->route('bendahara.persentase-shu.index')
						 ->with('success','Persentase SHU berhasil dihapus.');
	}
}
<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SimpananAwal;
use App\Models\Anggota;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SimpananAwalExport;

class SimpananAwalController extends Controller
{

    private function getJenisSimpanan()
    {
        $columns = Schema::getColumnListing('simpanan_awal');

        return array_filter($columns, function ($col) {
            return str_starts_with($col, 'simpanan_');
        });
    }

    public function index(Request $request)
    {
        $query = SimpananAwal::with('anggota')->orderBy('anggota_id','asc');

        if ($request->filled('nama_anggota')) {
            $query->whereHas('anggota', function ($q) use ($request) {
                $q->where('nama', $request->nama_anggota);
            });
        }

        if ($request->filled('no_anggota')) {
            $query->whereHas('anggota', function ($q) use ($request) {
                $q->where('no_anggota', $request->no_anggota);
            });
        }

        $data = $query->get();

        $jenisSimpanan = $this->getJenisSimpanan();

        $saldo = [];

        foreach ($jenisSimpanan as $kolom) {
            $saldo[$kolom] = $data->sum($kolom);
        }

        $jumlahAnggotaBulanLalu = $data->count();

        $totalSimpananBulanLalu = array_sum($saldo);

        $labelBulanLalu = 'Opening Balance';

        // pagination manual
        $perPage     = 10;
        $currentPage = $request->input('page',1);

        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $data->forPage($currentPage,$perPage)->values(),
            $data->count(),
            $perPage,
            $currentPage,
            ['path'=>$request->url(),'query'=>$request->query()]
        );

        $daftarAnggota   = Anggota::orderBy('nama')->pluck('nama');
        $noAnggota       = Anggota::orderBy('no_anggota')->pluck('no_anggota');
        $selectedAnggota = $request->input('nama_anggota');

        return view('bendahara.simpanan-awal.index',compact(
            'paginated',
            'saldo',
            'jenisSimpanan',
            'jumlahAnggotaBulanLalu',
            'totalSimpananBulanLalu',
            'labelBulanLalu',
            'daftarAnggota',
            'noAnggota',
            'selectedAnggota'
        ));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();
        $jenisSimpanan = $this->getJenisSimpanan();

        return view('bendahara.simpanan-awal.create',compact(
            'anggota',
            'jenisSimpanan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id|unique:simpanan_awal,anggota_id',
            'tanggal'    => 'required|date'
        ],[
            'anggota_id.unique'=>'Simpanan awal untuk anggota ini sudah ada.'
        ]);

        $data = [
            'anggota_id' => $request->anggota_id,
            'tanggal'    => $request->tanggal
        ];

        foreach ($this->getJenisSimpanan() as $kolom) {

            $data[$kolom] = $request->$kolom ?? 0;

        }

        SimpananAwal::create($data);

        return redirect()->route('bendahara.simpanan-awal.index')
            ->with('success','Simpanan awal berhasil disimpan.');
    }

    public function edit($id)
    {
        $data = SimpananAwal::findOrFail($id);
        $anggota = Anggota::orderBy('nama')->get();
        $jenisSimpanan = $this->getJenisSimpanan();

        return view('bendahara.simpanan-awal.edit',compact(
            'data',
            'anggota',
            'jenisSimpanan'
        ));
    }

    public function update(Request $request,$id)
    {
        $data = SimpananAwal::findOrFail($id);

        $request->validate([
            'tanggal'=>'required|date'
        ]);

        $update = [
            'tanggal'=>$request->tanggal
        ];

        foreach ($this->getJenisSimpanan() as $kolom) {

            $update[$kolom] = $request->$kolom ?? 0;

        }

        $data->update($update);

        return redirect()->route('bendahara.simpanan-awal.index')
            ->with('success','Simpanan awal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = SimpananAwal::findOrFail($id);
        $data->delete();

        return back()->with('success','Data berhasil dihapus.');
    }

   public function export(Request $request)
	{
		$query = SimpananAwal::with('anggota')
			->orderBy('anggota_id','asc');

		if ($request->filled('nama_anggota')) {
			$query->whereHas('anggota', fn($q) =>
				$q->where('nama',$request->nama_anggota)
			);
		}

		if ($request->filled('no_anggota')) {
			$query->whereHas('anggota', fn($q) =>
				$q->where('no_anggota',$request->no_anggota)
			);
		}

		$data = $query->get();

		$jenisSimpanan = $this->getJenisSimpanan();

		$simpananArray = $data->map(function ($item) use ($jenisSimpanan) {

			$row = [
				'no_anggota' => $item->anggota->no_anggota ?? '-',
				'nama'       => $item->anggota->nama ?? '-',
			];

			$total = 0;

			foreach ($jenisSimpanan as $kolom) {

				$nilai = $item->$kolom ?? 0;

				$row[$kolom] = $nilai;

				$total += $nilai;
			}

			$row['total_simpanan'] = $total;

			return $row;

		});

		if ($request->export === 'excel') {

			return Excel::download(
				new SimpananAwalExport($simpananArray, $jenisSimpanan),
				'laporan-simpanan-awal-' . date('Y-m-d') . '.xlsx'
			);
		}

		$tanggalTerakhir = $data->max('tanggal');

		$tanggalTerakhir = $tanggalTerakhir
			? Carbon::parse($tanggalTerakhir)
			: null;

		if ($request->export === 'pdf') {

			$pdf = Pdf::loadView('bendahara.simpanan-awal.export-pdf', [
				'simpanan'         => $simpananArray,
				'jenisSimpanan'    => $jenisSimpanan,
				'tanggalTerakhir'  => $tanggalTerakhir
			])->setPaper('a4','portrait');

			return $pdf->download(
				'laporan-simpanan-awal-' . date('Y-m-d') . '.pdf'
			);
		}

		abort(400,'Format export tidak valid.');
	}
}
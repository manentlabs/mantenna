<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\TabunganAwal;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\TabunganAwalExport;

class TabunganAwalController extends Controller
{
    private function getJenisTabungan(): array
    {
        $columns = Schema::getColumnListing('tabungan_awal');

        return array_values(array_filter($columns, function ($col) {
            return str_starts_with($col, 'tabungan_');
        }));
    }

    public function index(Request $request)
    {
        $query = TabunganAwal::with('anggota')->orderBy('anggota_id', 'asc');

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

        $jenisTabungan = $this->getJenisTabungan();

        $saldo = [];
        foreach ($jenisTabungan as $kolom) {
            $saldo[$kolom] = $data->sum($kolom);
        }

        $jumlahAnggota = $data->count();
        $totalTabungan = array_sum($saldo);

        // Pagination manual (konsisten dengan SimpananAwalController)
        $perPage     = 10;
        $currentPage = $request->input('page', 1);

        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $data->forPage($currentPage, $perPage)->values(),
            $data->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $daftarAnggota   = Anggota::orderBy('nama')->pluck('nama');
        $noAnggota       = Anggota::orderBy('no_anggota')->pluck('no_anggota');
        $selectedAnggota = $request->input('nama_anggota');

        return view('bendahara.tabungan-awal.index', compact(
            'paginated',
            'saldo',
            'jenisTabungan',
            'jumlahAnggota',
            'totalTabungan',
            'daftarAnggota',
            'noAnggota',
            'selectedAnggota'
        ));
    }

    public function create()
    {
        $anggota       = Anggota::orderBy('nama')->get();
        $jenisTabungan = $this->getJenisTabungan();

        return view('bendahara.tabungan-awal.create', compact('anggota', 'jenisTabungan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'tanggal'    => 'required|date',
        ]);

        if (TabunganAwal::where('anggota_id', $request->anggota_id)->exists()) {
            return back()->with('error', 'Anggota sudah memiliki tabungan awal.');
        }

        $data = [
            'anggota_id' => $request->anggota_id,
            'tanggal'    => $request->tanggal,
        ];

        foreach ($this->getJenisTabungan() as $kolom) {
            $data[$kolom] = $request->$kolom ?? 0;
        }

        TabunganAwal::create($data);

        return redirect()
            ->route('bendahara.tabungan-awal.index')
            ->with('success', 'Tabungan awal berhasil disimpan.');
    }

    public function edit($id)
    {
        $data          = TabunganAwal::findOrFail($id);
        $anggota       = Anggota::orderBy('nama')->get();
        $jenisTabungan = $this->getJenisTabungan();

        return view('bendahara.tabungan-awal.edit', compact('data', 'anggota', 'jenisTabungan'));
    }

    public function update(Request $request, $id)
    {
        $data = TabunganAwal::findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date',
        ]);

        $update = ['tanggal' => $request->tanggal];

        foreach ($this->getJenisTabungan() as $kolom) {
            $update[$kolom] = $request->$kolom ?? 0;
        }

        $data->update($update);

        return redirect()
            ->route('bendahara.tabungan-awal.index')
            ->with('success', 'Tabungan awal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = TabunganAwal::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $query = TabunganAwal::with('anggota')->orderBy('tanggal', 'desc');

        if ($request->filled('nama_anggota')) {
            $query->whereHas('anggota', fn($q) =>
                $q->where('nama', $request->nama_anggota)
            );
        }

        if ($request->filled('no_anggota')) {
            $query->whereHas('anggota', fn($q) =>
                $q->where('no_anggota', $request->no_anggota)
            );
        }

        $data          = $query->get();
        $jenisTabungan = $this->getJenisTabungan();

        $tabunganArray = $data->map(function ($item) use ($jenisTabungan) {
            $row = [
                'no_anggota' => $item->anggota->no_anggota ?? '-',
                'nama'       => $item->anggota->nama       ?? '-',
            ];

            $total = 0;
            foreach ($jenisTabungan as $kolom) {
                $row[$kolom] = $item->$kolom ?? 0;
                $total      += $item->$kolom ?? 0;
            }

            $row['total_tabungan'] = $total;

            return $row;
        });

        if ($request->export === 'excel') {
            return Excel::download(
                new TabunganAwalExport($tabunganArray),
                'laporan-tabungan-awal-' . date('Y-m-d') . '.xlsx'
            );
        }

        $tanggalTerakhir = $data->max('tanggal');
        $tanggalTerakhir = $tanggalTerakhir
            ? Carbon::parse($tanggalTerakhir)
            : null;

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.tabungan-awal.export-pdf', [
                'tabungan'       => $tabunganArray,
                'jenisTabungan'  => $jenisTabungan,
                'tanggalTerakhir'=> $tanggalTerakhir,
            ])->setPaper('a4', 'potrait');

            return $pdf->download('laporan-tabungan-awal-' . date('Y-m-d') . '.pdf');
        }

        abort(400, 'Format export tidak valid.');
    }
}
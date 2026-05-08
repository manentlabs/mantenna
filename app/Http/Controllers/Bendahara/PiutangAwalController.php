<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\PiutangAwal;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PiutangAwalExport;

class PiutangAwalController extends Controller
{
    private function getKolomPiutang(): array
    {
        return PiutangAwal::getKolomPiutang();
    }

    private function getLabelKolom(): array
    {
        return array_combine(
            $this->getKolomPiutang(),
            PiutangAwal::getLabelKolomPiutang()
        );
    }

    public function index(Request $request)
    {
        $query = PiutangAwal::with('anggota')->orderBy('anggota_id', 'asc');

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

        $data         = $query->get();
        $kolomPiutang = $this->getKolomPiutang();
        $labelKolom   = $this->getLabelKolom();

        $saldo = [];
        foreach ($kolomPiutang as $kolom) {
            $saldo[$kolom] = $data->sum($kolom);
        }

        $jumlahAnggotaBulanLalu = $data->count();
        $totalPiutangBulanLalu  = array_sum($saldo);
        $labelBulanLalu         = 'Opening Balance';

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

        return view('bendahara.piutang-awal.index', compact(
            'paginated',
            'saldo',
            'kolomPiutang',
            'labelKolom',
            'jumlahAnggotaBulanLalu',
            'totalPiutangBulanLalu',
            'labelBulanLalu',
            'daftarAnggota',
            'noAnggota',
            'selectedAnggota'
        ));
    }

    public function create()
    {
        $anggota      = Anggota::orderBy('nama')->get();
        $kolomPiutang = $this->getKolomPiutang();
        $labelKolom   = $this->getLabelKolom();

        return view('bendahara.piutang-awal.create', compact('anggota', 'kolomPiutang', 'labelKolom'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id|unique:piutang_awal,anggota_id',
            'tanggal'    => 'required|date',
        ], [
            'anggota_id.unique' => 'Piutang awal untuk anggota ini sudah ada.',
        ]);

        $data = [
            'anggota_id' => $request->anggota_id,
            'tanggal'    => $request->tanggal,
        ];

        foreach ($this->getKolomPiutang() as $kolom) {
            $data[$kolom] = $request->$kolom ?? 0;
        }

        PiutangAwal::create($data);

        return redirect()->route('bendahara.piutang-awal.index')
            ->with('success', 'Piutang awal berhasil disimpan.');
    }

    public function edit($id)
    {
        $data         = PiutangAwal::findOrFail($id);
        $anggota      = Anggota::orderBy('nama')->get();
        $kolomPiutang = $this->getKolomPiutang();
        $labelKolom   = $this->getLabelKolom();

        return view('bendahara.piutang-awal.edit', compact('data', 'anggota', 'kolomPiutang', 'labelKolom'));
    }

    public function update(Request $request, $id)
    {
        $data = PiutangAwal::findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date',
        ]);

        $update = ['tanggal' => $request->tanggal];

        foreach ($this->getKolomPiutang() as $kolom) {
            $update[$kolom] = $request->$kolom ?? 0;
        }

        $data->update($update);

        return redirect()->route('bendahara.piutang-awal.index')
            ->with('success', 'Piutang awal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = PiutangAwal::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $query = PiutangAwal::with('anggota')->orderBy('tanggal', 'desc');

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

        $data         = $query->get();
        $kolomPiutang = $this->getKolomPiutang();
        $labelKolom   = $this->getLabelKolom();

        if ($data->isEmpty()) {
            return back()->with('error', 'Tidak ada data piutang yang sesuai filter.');
        }

        $piutangArray = $data->map(function ($item) use ($kolomPiutang) {
            $row = [
                'no_anggota' => $item->anggota->no_anggota ?? '-',
                'nama'       => $item->anggota->nama       ?? '-',
            ];

            $total = 0;
            foreach ($kolomPiutang as $kolom) {
                $row[$kolom] = $item->$kolom ?? 0;
                $total      += $item->$kolom ?? 0;
            }

            $row['total_piutang'] = $total;

            return $row;
        });

        $tanggalTerakhir = $data->max('tanggal');
        $tanggalTerakhir = $tanggalTerakhir
            ? Carbon::parse($tanggalTerakhir)
            : null;

        $namaFile = 'laporan-piutang-awal-' . date('Y-m-d');

        if ($request->export === 'excel') {
            return Excel::download(
                new PiutangAwalExport($piutangArray, $kolomPiutang, $labelKolom),
                $namaFile . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.piutang-awal.export-pdf', [
                'piutang'         => $piutangArray,
                'kolomPiutang'    => $kolomPiutang,
                'labelKolom'      => $labelKolom,
                'tanggalTerakhir' => $tanggalTerakhir,
            ])->setPaper('a4', 'portrait');

            return $pdf->download($namaFile . '.pdf');
        }

        abort(400, 'Format export tidak valid.');
    }
}
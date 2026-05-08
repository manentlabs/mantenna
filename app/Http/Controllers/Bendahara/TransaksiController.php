<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Referensi;
use App\Models\Anggota;
use App\Models\Akun;
use App\Services\JurnalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    protected JurnalService $jurnalService;

    public function __construct(JurnalService $jurnalService)
    {
        $this->jurnalService = $jurnalService;
    }

	public function index(Request $request)
	{
		$query = Transaksi::with(['user', 'referensi', 'anggota'])
			->orderBy('tanggal', 'desc');
		$query = $this->applyFilters($query, $request);
		$transaksi = $query->paginate(10)->withQueryString();

		$today = Carbon::today();
		$now   = Carbon::now();

		$baseQuery = Transaksi::query();
		$baseQuery = $this->applyFilters($baseQuery, $request);

		$totalHariIni  = (clone $baseQuery)->whereDate('tanggal', $today)->count();
		$totalBulanIni = (clone $baseQuery)->whereYear('tanggal', $now->year)
										   ->whereMonth('tanggal', $now->month)->count();
		$nominalTotal    = (clone $baseQuery)->sum('jumlah');
		$nominalHariIni  = (clone $baseQuery)->whereDate('tanggal', $today)->sum('jumlah');
		$nominalBulanIni = (clone $baseQuery)->whereYear('tanggal', $now->year)
											 ->whereMonth('tanggal', $now->month)->sum('jumlah');

		// Dropdown options
		$kodeTransaksi = Transaksi::select('label')->distinct()->whereNotNull('label')->orderBy('label')->pluck('label');
		$namaAkun      = Transaksi::select('akun')->distinct()->whereNotNull('akun')->orderBy('akun')->pluck('akun');
		$namaAnggota   = Transaksi::select('anggota')->distinct()->whereNotNull('anggota')->orderBy('anggota')->pluck('anggota');

		return view('bendahara.transaksi.index', compact(
			'transaksi',
			'totalHariIni',
			'totalBulanIni',
			'nominalTotal',
			'nominalHariIni',
			'nominalBulanIni',
			'kodeTransaksi',
			'namaAkun',
			'namaAnggota',
		));
	}

	public function create()
	{
		return view('bendahara.transaksi.create', [
			'referensi' => Referensi::with(['akunDebet', 'akunKredit'])->orderBy('id')->get(),
			'anggota'   => Anggota::orderBy('no_anggota')->get(),
			'akun'      => Akun::orderBy('kode_akun')->get(),
		]);
	}

    public function store(Request $request)
    {
        $validated = $request->validate([
			'no_transaksi'      => 'required|string|max:255|unique:transaksi,no_transaksi',
			'kode_referensi_id' => 'required|exists:kode_referensi,id',
			'anggota_id'        => 'nullable|exists:anggota,id',
			'tanggal'           => 'required|date',
			'deskripsi'         => 'required|string|max:255',
			'jumlah'            => 'required|numeric|min:0',
			'unit_usaha'        => 'nullable|string|max:255',  // fix: tambah nullable
			'akun_debet_id'     => 'nullable|exists:akun,id',  // ← tambah
			'akun_kredit_id'    => 'nullable|exists:akun,id',  // ← tambah
		]);

		$referensi = Referensi::with(['akunDebet', 'akunKredit'])->findOrFail($validated['kode_referensi_id']);

		// Prioritas: input form → fallback referensi
		$debetId  = $validated['akun_debet_id']  ?? $referensi->akun_debet_id;
		$kreditId = $validated['akun_kredit_id'] ?? $referensi->akun_kredit_id;

		$debetAkun  = $debetId  ? Akun::find($debetId)  : null;
		$kreditAkun = $kreditId ? Akun::find($kreditId) : null;

		$namaAnggota = !empty($validated['anggota_id']) ? Anggota::find($validated['anggota_id'])?->nama : null;

		DB::transaction(function () use ($validated, $referensi, $debetId, $kreditId, $debetAkun, $kreditAkun, $namaAnggota) {
			$transaksi = Transaksi::create([
				'no_transaksi'      => $validated['no_transaksi'],
				'kode_referensi_id' => $validated['kode_referensi_id'],
				'label'             => $referensi->label,
				'akun_debet_id'     => $debetId,                               // ← simpan eksplisit
				'akun_kredit_id'    => $kreditId,                              // ← simpan eksplisit
				'akun_id'           => $kreditId ?? $debetId,
				'akun'              => optional($kreditAkun)->nama_akun ?? optional($debetAkun)->nama_akun,
				'anggota_id'        => $validated['anggota_id'] ?? null,
				'anggota'           => $namaAnggota,
				'tanggal'           => $validated['tanggal'],
				'deskripsi'         => $validated['deskripsi'],
				'jumlah'            => $validated['jumlah'],
				'unit_usaha'        => $validated['unit_usaha'] ?? null,
				'user_id'           => Auth::id(),
			]);
			$this->jurnalService->catat($transaksi);
		});

        return redirect()->route('bendahara.transaksi.index')->with('success', 'Transaksi berhasil dicatat');
    }

    public function edit(Transaksi $transaksi)
    {
        return view('bendahara.transaksi.edit', [
            'transaksi' => $transaksi,
            'referensi' => Referensi::with(['akunDebet', 'akunKredit'])->orderBy('id')->get(),
            'anggota'   => Anggota::orderBy('no_anggota')->get(),			
			'akun'      => Akun::orderBy('kode_akun')->get(),
        ]);
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
			'no_transaksi'      => 'required|string|max:255|unique:transaksi,no_transaksi,' . $transaksi->id,
			'kode_referensi_id' => 'required|exists:kode_referensi,id',
			'anggota_id'        => 'nullable|exists:anggota,id',
			'tanggal'           => 'required|date',
			'deskripsi'         => 'required|string|max:255',
			'jumlah'            => 'required|numeric|min:0',
			'unit_usaha'        => 'nullable|string|max:255',  // ← tambah (sebelumnya tidak ada)
			'akun_debet_id'     => 'nullable|exists:akun,id',  // ← tambah
			'akun_kredit_id'    => 'nullable|exists:akun,id',  // ← tambah
		]);

		$refBaru = Referensi::with(['akunDebet', 'akunKredit'])->findOrFail($validated['kode_referensi_id']);

		// Prioritas: input form → fallback referensi
		$debetId  = $validated['akun_debet_id']  ?? $refBaru->akun_debet_id;
		$kreditId = $validated['akun_kredit_id'] ?? $refBaru->akun_kredit_id;

		$debetAkun  = $debetId  ? Akun::find($debetId)  : null;
		$kreditAkun = $kreditId ? Akun::find($kreditId) : null;

		$namaAnggotaBaru = !empty($validated['anggota_id']) ? Anggota::find($validated['anggota_id'])?->nama : null;

		DB::transaction(function () use ($validated, $transaksi, $refBaru, $debetId, $kreditId, $debetAkun, $kreditAkun, $namaAnggotaBaru) {
			$transaksi->update([
				'no_transaksi'      => $validated['no_transaksi'],
				'kode_referensi_id' => $validated['kode_referensi_id'],
				'label'             => $refBaru->label,
				'akun_debet_id'     => $debetId,                               // ← simpan eksplisit
				'akun_kredit_id'    => $kreditId,                              // ← simpan eksplisit
				'akun_id'           => $kreditId ?? $debetId,
				'akun'              => optional($kreditAkun)->nama_akun ?? optional($debetAkun)->nama_akun,
				'anggota_id'        => $validated['anggota_id'] ?? null,
				'anggota'           => $namaAnggotaBaru,
				'tanggal'           => $validated['tanggal'],
				'deskripsi'         => $validated['deskripsi'],
				'jumlah'            => $validated['jumlah'],
				'unit_usaha'        => $validated['unit_usaha'] ?? null,
			]);
			$this->jurnalService->catat($transaksi->fresh());
		});

        return redirect()->route('bendahara.transaksi.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            $this->jurnalService->hapus($transaksi->id);
            $transaksi->delete();
        });

        return redirect()->route('bendahara.transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }

	private function applyFilters($query, Request $request)
	{
		if ($request->filled('tanggal_mulai')) {
			$query->whereDate('tanggal', '>=', $request->tanggal_mulai);
		}
		if ($request->filled('tanggal_selesai')) {
			$query->whereDate('tanggal', '<=', $request->tanggal_selesai);
		}
		if ($request->filled('kode_transaksi')) {
			$query->where('label', $request->kode_transaksi);
		}
		if ($request->filled('nama_akun')) {
			$query->where('akun', $request->nama_akun);
		}
		if ($request->filled('nama_anggota')) {
			$query->where('anggota', $request->nama_anggota);
		}
		if ($request->filled('search')) {
			$search = $request->search;
			$query->where(function ($q) use ($search) {
				$q->where('no_transaksi', 'like', "%{$search}%")
				  ->orWhere('deskripsi',  'like', "%{$search}%")
				  ->orWhere('akun',       'like', "%{$search}%")
				  ->orWhere('anggota',    'like', "%{$search}%")
				  ->orWhere('label',      'like', "%{$search}%");
			});
		}

		return $query;
	}

	public function getReferensiDetail(Referensi $referensi)
	{
		return response()->json([
			'id'            => $referensi->id,
			'label'         => $referensi->label,
			'akun_debet_id' => $referensi->akun_debet_id,
			'akun_kredit_id'=> $referensi->akun_kredit_id,
			'akun_debet'    => optional($referensi->akunDebet)->nama_akun  ?? $referensi->akun_debet,
			'akun_kredit'   => optional($referensi->akunKredit)->nama_akun ?? $referensi->akun_kredit,
		]);
	}

	public function export(Request $request)
	{
		$query = Transaksi::with(['user', 'referensi', 'anggota'])
			->orderBy('tanggal', 'desc');
		$query = $this->applyFilters($query, $request);

		$transaksi = $query->get();

		if ($transaksi->isEmpty()) {
			return back()->with('error', 'Tidak ada data transaksi yang sesuai filter.');
		}

		$namaFile = 'laporan-transaksi-' . date('Y-m-d');

		if ($request->export === 'excel') {
			return \Maatwebsite\Excel\Facades\Excel::download(
				new \App\Exports\TransaksiExport($transaksi),
				$namaFile . '.xlsx'
			);
		}

		if ($request->export === 'pdf') {
			$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bendahara.transaksi.export-pdf', [
				'transaksi' => $transaksi,
			])->setPaper('a4', 'potrait');

			return $pdf->download($namaFile . '.pdf');
		}

		abort(404);
	}
}
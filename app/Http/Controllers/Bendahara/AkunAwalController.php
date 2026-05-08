<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AkunAwalExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AkunAwalController extends Controller
{

	private function buildAkunCollection(Request $request)
	{
		// Ambil SEMUA tanpa terkecuali
		$allAkuns = Akun::orderBy('kode_akun')->get();

		// Jalankan hitung saldo rekursif bottom-up
		$this->hitungSaldoParent($allAkuns);

		// Baru filter untuk tampilan setelah perhitungan selesai
		if ($request->filled('tipe_akun')) {
			return $allAkuns->where('tipe_akun', $request->tipe_akun)->values();
		}

		return $allAkuns;
	}

	private function hitungSaldoParent($akuns)
	{
		// 1. Kelompokkan berdasarkan parent_id
		$groupedByParent = $akuns->groupBy('parent_id');

		// 2. FIX: Sort bottom-up berdasarkan KEDALAMAN (jumlah titik pada kode_akun) descending.
		//    Contoh urutan benar: 1101 (depth 0) → 1100 (depth 0) → 1000 (depth 0)
		//    Untuk kode seperti "1.1.1" → depth 2, "1.1" → depth 1, "1" → depth 0.
		//    Jika kode tidak pakai titik (1101, 1100, 1000), gunakan panjang string descending
		//    sebagai fallback — lalu untuk kode yang sama panjangnya, sort by parent_id nulls last
		//    agar child selalu selesai sebelum parent.
		//
		//    Strategi paling aman: iterasi berulang hingga tidak ada perubahan (converge).
		$this->hitungSaldoConverge($akuns, $groupedByParent);
	}

	/**
	 * Hitung saldo parent dengan cara iterasi berulang hingga konvergen.
	 * Ini memastikan parent dari parent (multi-level) tetap terhitung benar
	 * tanpa bergantung pada asumsi format kode_akun.
	 */
	private function hitungSaldoConverge($akuns, $groupedByParent)
	{
		// Maksimal iterasi untuk keamanan (mencegah infinite loop)
		$maxIterasi = 20;

		for ($i = 0; $i < $maxIterasi; $i++) {
			$adaPerubahan = false;

			foreach ($akuns as $akun) {
				// Lewati jika bukan parent
				if (!$groupedByParent->has($akun->id)) {
					continue;
				}

				// Jumlahkan saldo semua child langsung
				$children   = $groupedByParent->get($akun->id);
				$totalChild = $children->sum('saldo_awal');

				// Jika ada perubahan nilai, tandai agar iterasi dilanjutkan
				if ($akun->saldo_awal != $totalChild) {
					$akun->saldo_awal = $totalChild;
					$adaPerubahan     = true;
				}
			}

			// Jika tidak ada perubahan sama sekali, semua sudah konvergen → stop
			if (!$adaPerubahan) {
				break;
			}
		}
	}

	public function index(Request $request)
	{
		$parentIds = Akun::whereNotNull('parent_id')->distinct()->pluck('parent_id')->toArray();
		$akuns     = $this->buildAkunCollection($request);

		// Hitung total hanya dari akun leaf (bukan parent) agar tidak double-count
		$leafAkuns         = $akuns->whereNotIn('id', $parentIds);
		$totalSaldoAwal    = $leafAkuns->sum('saldo_awal');
		$totalPajak        = $leafAkuns->sum('pajak');
		$totalAkunBerSaldo = $leafAkuns->where('saldo_awal', '>', 0)->count();

		$perPage = 10;
		$page    = $request->input('page', 1);

		$paginated = new \Illuminate\Pagination\LengthAwarePaginator(
			$akuns->forPage($page, $perPage),
			$akuns->count(),
			$perPage,
			$page,
			[
				'path'  => $request->url(),
				'query' => $request->query()
			]
		);

		return view('bendahara.akun-awal.index', compact(
			'parentIds',
			'paginated',
			'totalSaldoAwal',
			'totalPajak',
			'totalAkunBerSaldo'
		));
	}

	public function edit($id)
	{
		$akun = Akun::findOrFail($id);
		return view('bendahara.akun-awal.edit', compact('akun'));
	}

	public function update(Request $request, $id)
	{
		$akun = Akun::findOrFail($id);

		$validated = $request->validate([
			'saldo_awal' => 'required|numeric',   // tanpa min:0 agar bisa negatif
			'pajak'      => 'nullable|numeric|min:0',
		]);

		$akun->update([
			'saldo_awal' => $validated['saldo_awal'],
			'pajak'      => $validated['pajak'] ?? 0,
		]);

		return redirect()
			->route('bendahara.akun-awal.index')
			->with('success', "Saldo awal akun [{$akun->kode_akun}] {$akun->nama_akun} berhasil diperbarui.");
	}

	public function destroy($id)
	{
		$akun = Akun::findOrFail($id);

		$akun->update([
			'saldo_awal' => 0,
			'pajak'      => 0,
		]);

		return redirect()
			->route('bendahara.akun-awal.index')
			->with('success', "Saldo awal akun [{$akun->kode_akun}] {$akun->nama_akun} berhasil direset.");
	}

	public function search(Request $request)
	{
		$term = $request->input('q', '');

		$akuns = Akun::where(function ($query) use ($term) {
				$query->where('nama_akun', 'LIKE', "%{$term}%")
					  ->orWhere('kode_akun', 'LIKE', "%{$term}%");
			})
			->where('is_active', 1)
			->orderBy('kode_akun')
			->limit(10)
			->get([
				'id',
				'kode_akun',
				'nama_akun',
				'tipe_akun',
				'saldo_awal',
				'pajak'
			]);

		return response()->json($akuns);
	}

	public function export(Request $request)
	{
		$akuns = $this->buildAkunCollection($request);

		if ($akuns->isEmpty()) {
			return back()->with('error', 'Tidak ada data saldo awal.');
		}

		$namaFile = 'saldo-awal-akun-' . date('Y-m-d');

		if ($request->export === 'excel') {
			return Excel::download(
				new AkunAwalExport($akuns),
				$namaFile . '.xlsx'
			);
		}

		if ($request->export === 'pdf') {

			$parentIds         = Akun::whereNotNull('parent_id')->distinct()->pluck('parent_id')->toArray();
			$leafAkuns         = $akuns->whereNotIn('id', $parentIds);
			$totalSaldoAwal    = $leafAkuns->sum('saldo_awal');
			$totalPajak        = $leafAkuns->sum('pajak');
			$totalAkunBerSaldo = $leafAkuns->where('saldo_awal', '>', 0)->count();

			$pdf = Pdf::loadView('bendahara.akun-awal.export-pdf', [
				'akuns'             => $akuns,
				'totalSaldoAwal'    => $totalSaldoAwal,
				'totalPajak'        => $totalPajak,
				'totalAkunBerSaldo' => $totalAkunBerSaldo,
				'tipe_akun'         => $request->tipe_akun,
			])->setPaper('a4', 'portrait');

			return $pdf->download($namaFile . '.pdf');
		}

		abort(404);
	}
}
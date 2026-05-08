<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Akun;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPHUController extends Controller
{
    private function getAkunByTipe(string $tipe)
    {
        return Akun::where('tipe_akun', $tipe)
            ->whereNotNull('parent_id')
            ->orderBy('kode_akun')
            ->get();
    }

	private function getTotalAkun(int $akunId, ?string $dari, ?string $sampai, ?string $unit = null): float
	{
		return (float) Transaksi::where(function ($q) use ($akunId) {
				$q->where('akun_debet_id', $akunId)
				  ->orWhere('akun_kredit_id', $akunId);
			})
			->when($unit, fn($q) => $q->whereRaw('LOWER(unit_usaha) = ?', [strtolower($unit)]))
			->when($dari,   fn($q) => $q->whereDate('tanggal', '>=', $dari))
			->when($sampai, fn($q) => $q->whereDate('tanggal', '<=', $sampai))
			->sum('jumlah');
	}

    public function index(Request $request)
	{
		$dari   = $request->filled('dari')   ? $request->dari   : null;
		$sampai = $request->filled('sampai') ? $request->sampai : null;

		// ambil unit dari request filter atau dari route menu
		$unit = $request->unit_usaha ?? $request->route('unit');

		$queryDari   = $dari   ?? Carbon::now()->startOfMonth()->toDateString();
		$querySampai = $sampai ?? Carbon::now()->toDateString();

		$berjalan   = $this->buildPHU($queryDari, $querySampai, $unit);
		$sebelumnya = $this->buildPHU(null, Carbon::now()->subMonth()->endOfMonth()->toDateString(), $unit);

		$daftarUnit = Transaksi::whereNotNull('unit_usaha')
						->distinct()
						->orderBy('unit_usaha')
						->pluck('unit_usaha');

		$labelBerjalan   = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
		$labelSebelumnya = 's/d ' . Carbon::now()->subMonth()->translatedFormat('F Y');

		return view('bendahara.laporan-phu.index', compact(
			'berjalan',
			'sebelumnya',
			'labelBerjalan',
			'labelSebelumnya',
			'dari',
			'sampai',
			'unit',
			'daftarUnit'
		));
	}

    private function buildPHU(?string $dari, ?string $sampai, ?string $unit = null): array
    {
        $akunPendapatan = $this->getAkunByTipe('pendapatan');
        $akunBeban      = $this->getAkunByTipe('beban');

        $pendapatan = [];
        foreach ($akunPendapatan as $akun) {
            $total = $this->getTotalAkun($akun->id, $dari, $sampai, $unit);
            // Hanya masukkan jika nilai transaksi tidak kosong/nol
            if ($total > 0) {
                $pendapatan[] = [
                    'nama_akun' => $akun->nama_akun,
                    'total'     => $total,
                ];
            }
        }

        $beban = [];
        foreach ($akunBeban as $akun) {
            $total = $this->getTotalAkun($akun->id, $dari, $sampai, $unit);
            if ($total > 0) {
                $beban[] = [
                    'nama_akun' => $akun->nama_akun,
                    'total'     => $total,
                ];
            }
        }

        $totalPendapatan = array_sum(array_column($pendapatan, 'total'));
        $totalBeban      = array_sum(array_column($beban, 'total'));
        $sisaHasilUsaha  = $totalPendapatan - $totalBeban;

        return compact('pendapatan', 'beban', 'totalPendapatan', 'totalBeban', 'sisaHasilUsaha');
    }

    public function export(Request $request)
	{
		$dari   = $request->filled('dari')   ? $request->dari   : null;
		$sampai = $request->filled('sampai') ? $request->sampai : null;
		$unit   = $request->unit_usaha;

		$queryDari   = $dari   ?? Carbon::now()->startOfMonth()->toDateString();
		$querySampai = $sampai ?? Carbon::now()->toDateString();

		$berjalan   = $this->buildPHU($queryDari, $querySampai, $unit);
		$sebelumnya = $this->buildPHU(null, Carbon::now()->subMonth()->endOfMonth()->toDateString(), $unit);

		$labelBerjalan   = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
		$labelSebelumnya = 's/d ' . Carbon::now()->subMonth()->translatedFormat('F Y');

		$namaFile = 'laporan-phu-' . ($unit ? strtolower($unit) . '-' : '') . date('Y-m-d');

		if ($request->export === 'pdf') {
			$pdf = Pdf::loadView('bendahara.laporan-phu.export-pdf', compact(
				'berjalan', 'sebelumnya', 'labelBerjalan', 'labelSebelumnya', 'unit', 'querySampai' // tambah querySampai
			))->setPaper('a4', 'portrait');

			return $pdf->download($namaFile . '.pdf');
		}

		if ($request->export === 'excel') {
			return \Maatwebsite\Excel\Facades\Excel::download(
				new \App\Exports\LaporanPHUExport($berjalan, $sebelumnya, $labelBerjalan, $labelSebelumnya, $unit),
				$namaFile . '.xlsx'
			);
		}

		abort(404);
	}
}
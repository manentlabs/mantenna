<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\Akun;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BukuBesarHPPExport;

class BukuBesarHPPController extends Controller
{
    public function index(Request $request)
    {        
		if (!$request->filled('tanggal_mulai')) {
			$request->merge(['tanggal_mulai' => now()->startOfMonth()->toDateString()]);
		}
		if (!$request->filled('tanggal_selesai')) {
			$request->merge(['tanggal_selesai' => now()->endOfMonth()->toDateString()]);
		}
		
		$akun = Akun::where('nama_akun', 'LIKE', '%hpp%')->firstOrFail();

        [$data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir]
            = $this->buildData($akun);

        return view('bendahara.buku-besar-hpp.index', compact(
            'akun',
            'data',
            'saldoAwal',
            'totalDebet',
            'totalKredit',
            'saldoAkhir'
        ));
    }

    public function export(Request $request)
	{
		$type = $request->query('export', 'pdf');

		$akun = Akun::where('nama_akun', 'LIKE', '%hpp%')->firstOrFail();

		[$data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir] = $this->buildData($akun);

		// Ambil tanggal filter dari request
		$tanggal_mulai   = $request->query('tanggal_mulai');
		$tanggal_selesai = $request->query('tanggal_selesai');

		if ($type === 'pdf') {
			$pdf = Pdf::loadView('bendahara.buku-besar-hpp.export-pdf', compact(
				'akun',
				'data',
				'saldoAwal',
				'totalDebet',
				'totalKredit',
				'saldoAkhir',
				'tanggal_mulai',
				'tanggal_selesai'
			))->setPaper('a4', 'landscape');

			return $pdf->download('buku-besar-hpp.pdf');
		}

		if ($type === 'excel') {
			return Excel::download(
				new BukuBesarHPPExport($akun, $data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir),
				'buku-besar-hpp.xlsx'
			);
		}

		abort(404);
	}

	private function buildData($akun)
	{
		$tanggalMulai   = request('tanggal_mulai',   now()->startOfMonth()->toDateString());
		$tanggalSelesai = request('tanggal_selesai', now()->endOfMonth()->toDateString());

		// Hitung saldo awal (transaksi SEBELUM periode filter)
		$saldoAwal = 0;
		if ($tanggalMulai) {
			$sebelumPeriode = Jurnal::where('akun_id', $akun->id)
				->where('tanggal', '<', $tanggalMulai)
				->get();
			foreach ($sebelumPeriode as $j) {
				$saldoAwal += (float)$j->debet - (float)$j->kredit;
			}
		}

		// Query jurnal dalam periode
		$query = Jurnal::with(['transaksi'])
			->where('akun_id', $akun->id)
			->orderBy('tanggal', 'asc')
			->orderBy('id', 'asc');

		if ($tanggalMulai) {
			$query->where('tanggal', '>=', $tanggalMulai);
		}
		if ($tanggalSelesai) {
			$query->where('tanggal', '<=', $tanggalSelesai);
		}

		$jurnalData  = $query->get();
		$saldo       = $saldoAwal;
		$totalDebet  = 0;
		$totalKredit = 0;

		$data = $jurnalData->map(function ($jurnal) use (&$saldo, &$totalDebet, &$totalKredit) {
			$debet  = (float) $jurnal->debet;
			$kredit = (float) $jurnal->kredit;

			$totalDebet  += $debet;
			$totalKredit += $kredit;
			$saldo += $debet - $kredit;

			return (object) [
				'tanggal'    => $jurnal->tanggal,
				'no_bukti'   => optional($jurnal->transaksi)->no_transaksi,
				'keterangan' => $jurnal->keterangan,
				'debet'      => $debet,
				'kredit'     => $kredit,
				'saldo'      => $saldo,
			];
		});

		$saldoAkhir = $saldo;

		return [$data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir];
	}
}
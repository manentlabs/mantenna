<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Akun;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ArusKasController extends Controller
{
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

    private function getAkunByKode(string $kode): ?Akun
    {
        return Akun::where('kode_akun', $kode)->first();
    }

    private function getAkunsByParentKode(string $kode): \Illuminate\Support\Collection
    {
        $parent = Akun::where('kode_akun', $kode)->first();
        if (!$parent) return collect();
        return Akun::where('parent_id', $parent->id)->orderBy('kode_akun')->get();
    }

    private function buildArusKas(?string $dari, ?string $sampai, ?string $unit = null): array
	{
		// Helper: ambil total + nama akun sekaligus
		$getAkun = function (string $kode) use ($dari, $sampai, $unit): array {
			$akun = Akun::where('kode_akun', $kode)->first();
			if (!$akun) return [];
			$nilai = $this->getTotalAkun($akun->id, $dari, $sampai, $unit);
			return $nilai != 0 ? ['nama' => $akun->nama_akun, 'nilai' => $nilai] : [];
		};

		// Helper: ambil semua child akun dari parent kode
		$getGroup = function (string $parentKode) use ($dari, $sampai, $unit): array {
			$parent = Akun::where('kode_akun', $parentKode)->first();
			if (!$parent) return [];
			return Akun::where('parent_id', $parent->id)
				->orderBy('kode_akun')
				->get()
				->map(function ($akun) use ($dari, $sampai, $unit) {
					$nilai = $this->getTotalAkun($akun->id, $dari, $sampai, $unit);
					return $nilai != 0 ? ['nama' => $akun->nama_akun, 'nilai' => $nilai] : null;
				})
				->filter()
				->values()
				->toArray();
		};

		// ================================================================
		// A. AKTIVITAS OPERASI
		// ================================================================
		$totalPendapatan = array_sum(array_column($getGroup('4000'), 'nilai'));
		$totalBeban      = array_sum(array_column($getGroup('5000'), 'nilai'));
		$shu             = $totalPendapatan - $totalBeban;

		// Aset lancar operasional — kenaikan = penggunaan kas (negatif)
		$asetLancarKodes = ['1103','1104','1105','1106','1107','1109','1110','1111'];
		$penyesuaianAset = array_filter(
			array_map(function ($kode) use ($getAkun) {
				$item = $getAkun($kode);
				return $item ? ['nama' => $item['nama'], 'nilai' => -$item['nilai']] : null;
			}, $asetLancarKodes)
		);

		// Kewajiban lancar — kenaikan = sumber kas (positif)
		$kewajibanKodes = ['2101','2102','2103','2104','2105'];
		$penyesuaianKewajiban = array_filter(
			array_map(function ($kode) use ($getAkun) {
				$item = $getAkun($kode);
				return $item ? ['nama' => $item['nama'], 'nilai' => $item['nilai']] : null;
			}, $kewajibanKodes)
		);

		$penyesuaian      = array_values(array_merge($penyesuaianAset, $penyesuaianKewajiban));
		$totalPenyesuaian = array_sum(array_column($penyesuaian, 'nilai'));
		$totalOperasi     = $shu + $totalPenyesuaian;

		// ================================================================
		// B. AKTIVITAS INVESTASI
		// ================================================================
		$investasiKodes = ['1201','1202','1301','1302','1303','1304'];
		$investasi = array_values(array_filter(
			array_map(function ($kode) use ($getAkun) {
				$item = $getAkun($kode);
				return $item ? ['nama' => $item['nama'], 'nilai' => -$item['nilai']] : null;
			}, $investasiKodes)
		));
		$totalInvestasi = array_sum(array_column($investasi, 'nilai'));

		// ================================================================
		// C. AKTIVITAS PENDANAAN
		// ================================================================

		// Modal — positif (sumber kas)
		$modalKodes = ['3110','3120','3140','3150','3170','3180'];
		$pendanaanModal = array_filter(
			array_map(function ($kode) use ($getAkun) {
				$item = $getAkun($kode);
				return $item ? ['nama' => $item['nama'], 'nilai' => $item['nilai']] : null;
			}, $modalKodes)
		);

		// Utang jangka panjang — positif (sumber kas)
		$utangKodes = ['2201','2202','2203'];
		$pendanaanUtang = array_filter(
			array_map(function ($kode) use ($getAkun) {
				$item = $getAkun($kode);
				return $item ? ['nama' => $item['nama'], 'nilai' => $item['nilai']] : null;
			}, $utangKodes)
		);

		$pendanaan      = array_values(array_merge($pendanaanModal, $pendanaanUtang));
		$totalPendanaan = array_sum(array_column($pendanaan, 'nilai'));

		// ================================================================
		// D. SALDO KAS
		// ================================================================

		// Ambil semua akun kas secara dinamis — child dari 1100 yang nama_akunnya mengandung "kas"
		$parentAsetLancar = Akun::where('kode_akun', '1100')->first();

		$akunKas = $parentAsetLancar
			? Akun::where('parent_id', $parentAsetLancar->id)
				  ->whereRaw('LOWER(nama_akun) LIKE ?', ['%kas%'])
				  ->get()
			: collect();

		$kasAwal = $akunKas->sum(function ($akun) use ($dari, $unit) {
			$saldoAwal = (float) ($akun->saldo_awal ?? 0);

			$transaksiSebelumPeriode = $dari
				? (float) Transaksi::where(function ($q) use ($akun) {
						$q->where('akun_debet_id', $akun->id)
						  ->orWhere('akun_kredit_id', $akun->id);
					})
					->when($unit, fn($q) => $q->whereRaw('LOWER(unit_usaha) = ?', [strtolower($unit)]))
					->whereDate('tanggal', '<', $dari)
					->sum('jumlah')
				: 0;

			return $saldoAwal + $transaksiSebelumPeriode;
		});

		$kasAkhir = $kasAwal + $totalOperasi + $totalInvestasi + $totalPendanaan;
		return compact(
            'shu',
            'penyesuaian', 'totalPenyesuaian', 'totalOperasi',
            'investasi',   'totalInvestasi',
            'pendanaan',   'totalPendanaan',
            'kasAwal',     'kasAkhir'
        );
	}

    public function index(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;
        $unit   = $request->unit_usaha;

        $queryDari   = $dari   ?? Carbon::now()->startOfMonth()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $data       = $this->buildArusKas($queryDari, $querySampai, $unit);
        $daftarUnit = Transaksi::whereNotNull('unit_usaha')->distinct()->pluck('unit_usaha');
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');

        return view('bendahara.arus-kas.index', compact(
            'data', 'labelBerjalan', 'dari', 'sampai', 'unit', 'daftarUnit', 'querySampai'
        ));
    }

    public function export(Request $request)
	{
		$dari   = $request->filled('dari')   ? $request->dari   : null;
		$sampai = $request->filled('sampai') ? $request->sampai : null;
		
		$queryDari   = $dari   ?? Carbon::now()->startOfMonth()->toDateString();
		$querySampai = $sampai ?? Carbon::now()->toDateString();

		$data          = $this->buildArusKas($queryDari, $querySampai, $unit);
		$labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
		$namaFile      = 'arus-kas-' . date('Y-m-d');

		if ($request->export === 'pdf') {
			$pdf = Pdf::loadView('bendahara.arus-kas.export-pdf', [
				'shu'              => $data['shu'],
				'penyesuaian'      => $data['penyesuaian'],
				'totalPenyesuaian' => $data['totalPenyesuaian'],
				'totalOperasi'     => $data['totalOperasi'],
				'investasi'        => $data['investasi'],
				'totalInvestasi'   => $data['totalInvestasi'],
				'pendanaan'        => $data['pendanaan'],
				'totalPendanaan'   => $data['totalPendanaan'],
				'kasAwal'          => $data['kasAwal'],
				'kasAkhir'         => $data['kasAkhir'],
				'labelBerjalan'    => $labelBerjalan,
				'querySampai'      => $querySampai,
			])->setPaper('a4', 'portrait');

			return $pdf->download($namaFile . '.pdf');
		}

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\ArusKasExport($data, $labelBerjalan, $unit),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }
}
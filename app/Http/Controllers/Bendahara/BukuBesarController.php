<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\Akun;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BukuBesarExport;

class BukuBesarController extends Controller
{
    // =============================================
    // INDEX
    // =============================================
    public function index(Request $request)
    {
        // Default tanggal ke awal & akhir bulan berjalan jika belum diisi
		if (!$request->filled('tanggal_mulai')) {
			$request->merge(['tanggal_mulai' => now()->startOfMonth()->toDateString()]);
		}
		if (!$request->filled('tanggal_selesai')) {
			$request->merge(['tanggal_selesai' => now()->endOfMonth()->toDateString()]);
		}

		$this->validateRequest($request);

		$namaAkun = $this->getAkunDropdown();

		if (!$request->filled('akun_id')) {
			return view('bendahara.buku-besar.index', [
				'namaAkun'        => $namaAkun,
				'data'            => collect(),
				'akun'            => null,
				'saldoAwal'       => 0,
				'totalDebet'      => 0,
				'totalKredit'     => 0,
				'saldoAkhir'      => 0,
				'tanggal_mulai'   => $request->tanggal_mulai,
				'tanggal_selesai' => $request->tanggal_selesai,
			]);
		}

        $akun = Akun::findOrFail($request->akun_id);

        [$data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir]
            = $this->buildLedgerData($request, $akun);

        return view('bendahara.buku-besar.index', compact(
            'namaAkun',
            'data',
            'akun',
            'saldoAwal',
            'totalDebet',
            'totalKredit',
            'saldoAkhir'
        ));
    }

    // =============================================
    // EXPORT (PDF / EXCEL)
    // =============================================
    public function export(Request $request)
    {
        $this->validateRequest($request);

        if (!$request->filled('akun_id')) {
            return redirect()->back()->with('error', 'Pilih akun terlebih dahulu.');
        }

        $akun = Akun::findOrFail($request->akun_id);

        [$data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir]
            = $this->buildLedgerData($request, $akun);

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.buku-besar.export-pdf', [
                'akun'            => $akun,
                'data'            => $data,
                'saldoAwal'       => $saldoAwal,
                'totalDebet'      => $totalDebet,
                'totalKredit'     => $totalKredit,
                'saldoAkhir'      => $saldoAkhir,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
            ])->setPaper('a4', 'landscape');

            return $pdf->download(
                'buku-besar-' . $akun->kode_akun . '-' . now()->format('Y-m-d') . '.pdf'
            );
        }

        if ($request->export === 'excel') {
            return Excel::download(
                new BukuBesarExport($akun, $data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir),
                'buku-besar-' . $akun->kode_akun . '-' . now()->format('Y-m-d') . '.xlsx'
            );
        }

        abort(404);
    }

    // =============================================
    // PRIVATE: Validasi input request
    // =============================================
    private function validateRequest(Request $request): void
    {
        $request->validate([
            'akun_id'         => ['nullable', 'integer', 'exists:akun,id'],
            'tanggal_mulai'   => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'export'          => ['nullable', 'in:pdf,excel'],
        ]);
    }

    // =============================================
    // PRIVATE: Dropdown akun (hanya yang ada di jurnal)
    // =============================================
    private function getAkunDropdown()
    {
        return Akun::whereIn('id', function ($q) {
                $q->select('akun_id')->from('jurnal')->distinct();
            })
            ->orderBy('kode_akun')
            ->get();
    }

    // =============================================
    // PRIVATE: Build data buku besar + hitung saldo
    //
    // Returns: [$data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir]
    // =============================================
    private function buildLedgerData(Request $request, Akun $akun): array
    {
        // -- Saldo awal (semua jurnal sebelum tanggal_mulai) ----------
        $saldoAwal = 0;

        if ($request->filled('tanggal_mulai')) {
            $sebelumnya = Jurnal::where('akun_id', $akun->id)
                ->whereDate('tanggal', '<', $request->tanggal_mulai)
                ->selectRaw('COALESCE(SUM(debet), 0) as total_debet, COALESCE(SUM(kredit), 0) as total_kredit')
                ->first();

            $saldoAwal = $this->hitungSaldo(
                $akun,
                (float) $sebelumnya->total_debet,
                (float) $sebelumnya->total_kredit
            );
        }

        // -- Query jurnal periode ------------------------------------
        $query = Jurnal::with(['transaksi.referensi', 'transaksi.anggota'])
            ->where('akun_id', $akun->id)
            ->orderBy('tanggal', 'asc')
            ->orderBy('id', 'asc');

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal', [
                $request->tanggal_mulai,
                $request->tanggal_selesai,
            ]);
        } elseif ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        } elseif ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        $jurnalData = $query->get();

        // -- Hitung saldo berjalan per baris -------------------------
        $saldo       = $saldoAwal;
        $totalDebet  = 0;
        $totalKredit = 0;

        $data = $jurnalData->map(function ($jurnal) use ($akun, &$saldo, &$totalDebet, &$totalKredit) {
            $debet  = (float) $jurnal->debet;
            $kredit = (float) $jurnal->kredit;

            $totalDebet  += $debet;
            $totalKredit += $kredit;
            $saldo        = $this->hitungSaldo($akun, $debet, $kredit, $saldo);

            return (object) [
                'tanggal'    => $jurnal->tanggal,
                'no_bukti'   => optional($jurnal->transaksi)->no_transaksi,
                'keterangan' => $jurnal->keterangan
                    ?? optional(optional($jurnal->transaksi)->referensi)->label,
                'anggota'    => optional(optional($jurnal->transaksi)->anggota)->nama,
                'debet'      => $debet,
                'kredit'     => $kredit,
                'saldo'      => $saldo,
            ];
        });

        $saldoAkhir = $saldo;

        return [$data, $saldoAwal, $totalDebet, $totalKredit, $saldoAkhir];
    }

    // =============================================
    // PRIVATE: Hitung saldo berdasarkan tipe akun
    //
    // Normal balance:
    //   ASET, BEBAN              → saldo += debet − kredit
    //   KEWAJIBAN, EKUITAS,
    //   PENDAPATAN               → saldo −= debet + kredit
    // =============================================
    private function hitungSaldo(Akun $akun, float $debet, float $kredit, float $saldoSebelumnya = 0): float
    {
        $isNormalDebet = in_array(strtolower($akun->tipe_akun ?? ''), ['aset', 'beban']);

        return $isNormalDebet
            ? $saldoSebelumnya + $debet - $kredit
            : $saldoSebelumnya - $debet + $kredit;
    }
}
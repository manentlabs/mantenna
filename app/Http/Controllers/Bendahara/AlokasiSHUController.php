<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Akun;
use App\Models\PersentaseSHU;
use App\Models\AlokasiPersentase;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AlokasISHUController extends Controller
{
    private function getTotalAkun(int $akunId, ?string $dari, ?string $sampai): float
    {
        return (float) Transaksi::where(function ($q) use ($akunId) {
                $q->where('akun_debet_id', $akunId)
                  ->orWhere('akun_kredit_id', $akunId);
            })
            ->when($dari,   fn($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->sum('jumlah');
    }

    private function getSHU(?string $dari, ?string $sampai): float
    {
        $akunPendapatan = Akun::where('tipe_akun', 'pendapatan')->whereNotNull('parent_id')->get();
        $akunBeban      = Akun::where('tipe_akun', 'beban')->whereNotNull('parent_id')->get();

        $totalPendapatan = $akunPendapatan->sum(fn($a) => $this->getTotalAkun($a->id, $dari, $sampai));
        $totalBeban      = $akunBeban->sum(fn($a) => $this->getTotalAkun($a->id, $dari, $sampai));

        return $totalPendapatan - $totalBeban;
    }

    private function buildAlokasi(?string $dari, ?string $sampai): array
    {
        $shu        = $this->getSHU($dari, $sampai);
        $persentase = PersentaseSHU::orderBy('id')->get();

        $items = $persentase->map(function ($item) use ($shu) {
            $persen = (float) $item->persentase;
            $jumlah = round($shu * $persen / 100);
            return [
                'keterangan' => $item->keterangan,
                'persentase' => $persen,
                'jumlah'     => $jumlah,
            ];
        })->toArray();

        $totalPersentase = array_sum(array_column($items, 'persentase'));
        $totalJumlah     = array_sum(array_column($items, 'jumlah'));

        // Dana Bagian Anggota sebagai dasar alokasi jasa
        $danaAnggota = collect($items)->firstWhere('keterangan', 'Dana Bagian Anggota');
        $shuAnggota  = $danaAnggota ? $danaAnggota['jumlah'] : 0;

        // Alokasi jasa dari tabel alokasi_persentase
        $alokasiPersentase = AlokasiPersentase::orderBy('id')->get();
        $alokasiJasa = $alokasiPersentase->map(function ($item) use ($shuAnggota) {
            return [
                'id'         => $item->id,
                'keterangan' => $item->keterangan,
                'persentase' => (float) $item->persentase,
                'jumlah'     => round($shuAnggota * $item->persentase / 100),
            ];
        })->toArray();

        return compact('shu', 'items', 'totalPersentase', 'totalJumlah', 'shuAnggota', 'alokasiJasa');
    }

    public function index(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;

        $queryDari   = $dari   ?? Carbon::now()->startOfYear()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $data              = $this->buildAlokasi($queryDari, $querySampai);
        $labelBerjalan     = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $alokasiPersentase = AlokasiPersentase::orderBy('id')->get();

        // Pilihan dropdown keterangan
        $pilihanKeterangan = ['SHU Jasa Pinjaman', 'SHU Jasa Simpanan', 'SHU Jasa Lainnya'];

        return view('bendahara.alokasi-shu.index', compact(
            'data', 'labelBerjalan', 'dari', 'sampai',
            'alokasiPersentase', 'pilihanKeterangan'
        ));
    }

    // ── CRUD Alokasi Persentase ──────────────────────────────────────────

    public function storePersentase(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string|max:100',
            'persentase' => 'required|numeric|min:0|max:100',
        ]);

        $keterangan = $request->keterangan === 'lainnya'
            ? $request->keterangan_custom
            : $request->keterangan;

        AlokasiPersentase::create([
            'keterangan' => $keterangan,
            'persentase' => $request->persentase,
        ]);

        return back()->with('success', 'Alokasi persentase berhasil ditambahkan.');
    }

    public function updatePersentase(Request $request, int $id)
    {
        $request->validate([
            'keterangan' => 'required|string|max:100',
            'persentase' => 'required|numeric|min:0|max:100',
        ]);

        $item = AlokasiPersentase::findOrFail($id);

        $keterangan = $request->keterangan === 'lainnya'
            ? $request->keterangan_custom
            : $request->keterangan;

        $item->update([
            'keterangan' => $keterangan,
            'persentase' => $request->persentase,
        ]);

        return back()->with('success', 'Alokasi persentase berhasil diperbarui.');
    }

    public function destroyPersentase(int $id)
    {
        AlokasiPersentase::findOrFail($id)->delete();
        return back()->with('success', 'Alokasi persentase berhasil dihapus.');
    }

    // ── Export ───────────────────────────────────────────────────────────

    public function export(Request $request)
    {
        $dari   = $request->filled('dari')   ? $request->dari   : null;
        $sampai = $request->filled('sampai') ? $request->sampai : null;

        $queryDari   = $dari   ?? Carbon::now()->startOfYear()->toDateString();
        $querySampai = $sampai ?? Carbon::now()->toDateString();

        $data          = $this->buildAlokasi($queryDari, $querySampai);
        $labelBerjalan = Carbon::parse($queryDari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($querySampai)->isoFormat('D MMM Y');
        $namaFile      = 'alokasi-shu-' . date('Y-m-d');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.alokasi-shu.export-pdf', [
                'shu'             => $data['shu'],
                'items'           => $data['items'],
                'totalPersentase' => $data['totalPersentase'],
                'totalJumlah'     => $data['totalJumlah'],
                'shuAnggota'      => $data['shuAnggota'],
                'alokasiJasa'     => $data['alokasiJasa'],
                'labelBerjalan'   => $labelBerjalan,
                'querySampai'     => $querySampai,
            ])->setPaper('a4', 'portrait');

            return $pdf->download($namaFile . '.pdf');
        }

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\AlokasISHUExport($data, $labelBerjalan),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }
}
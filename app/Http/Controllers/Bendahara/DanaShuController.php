<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\DanaShu;
use App\Models\PersentaseSHU;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Satu controller untuk semua dana SHU.
 * Dana ditentukan dari parameter route {dana} (slug dari keterangan persentase_shu).
 *
 * Contoh URL:
 *   /bendahara/dana-shu/dana-sosial
 *   /bendahara/dana-shu/dana-pendidikan
 */
class DanaShuController extends Controller
{
    // ── Resolve slug → PersentaseSHU ─────────────────────────────────────
    private function resolvePersentase(string $slug): PersentaseSHU
    {
        // Cari semua, filter by slug (lebih fleksibel dari LIKE di DB)
        $item = PersentaseSHU::all()->first(
            fn($p) => Str::slug($p->keterangan) === $slug
        );

        abort_if(! $item, 404, "Dana '{$slug}' tidak ditemukan.");

        return $item;
    }

    // ── Index ─────────────────────────────────────────────────────────────
    public function index(Request $request, string $dana): View
    {
        $persentase = $this->resolvePersentase($dana);

        $dari   = $request->filled('dari')   ? $request->dari   : Carbon::now()->startOfMonth()->toDateString();
        $sampai = $request->filled('sampai') ? $request->sampai : Carbon::now()->toDateString();

        $saldoAwal = DanaShu::saldoAwal($persentase->id, $dari);

        $rows = DanaShu::where('persentase_shu_id', $persentase->id)
                       ->whereDate('tanggal', '>=', $dari)
                       ->whereDate('tanggal', '<=', $sampai)
                       ->orderBy('tanggal')
                       ->orderBy('id')
                       ->get();

        $totalDebet  = $rows->sum('debet');
        $totalKredit = $rows->sum('kredit');
        $saldoAkhir  = $rows->last()?->saldo ?? $saldoAwal;

        $label = Carbon::parse($dari)->isoFormat('D MMM Y')
               . ' – '
               . Carbon::parse($sampai)->isoFormat('D MMM Y');

        return view('bendahara.dana-shu.index', compact(
            'persentase', 'dana',
            'rows', 'saldoAwal', 'totalDebet', 'totalKredit',
            'saldoAkhir', 'dari', 'sampai', 'label'
        ));
    }

    // ── Store ─────────────────────────────────────────────────────────────
    public function store(Request $request, string $dana): RedirectResponse
    {
        $persentase = $this->resolvePersentase($dana);

        $data = $request->validate([
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string|max:255',
            'debet'      => 'nullable|numeric|min:0',
            'kredit'     => 'nullable|numeric|min:0',
            'catatan'    => 'nullable|string|max:500',
        ]);

        $data['persentase_shu_id'] = $persentase->id;
        $data['debet']             = $data['debet']  ?? 0;
        $data['kredit']            = $data['kredit'] ?? 0;
        $data['saldo']             = 0;

        $record = DanaShu::create($data);
        DanaShu::recalculateSaldo($persentase->id, $record->id);

        return back()->with('success', "{$persentase->keterangan} berhasil ditambahkan.");
    }

    // ── Update ────────────────────────────────────────────────────────────
    public function update(Request $request, string $dana, int $id): RedirectResponse
    {
        $persentase = $this->resolvePersentase($dana);

        $data = $request->validate([
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string|max:255',
            'debet'      => 'nullable|numeric|min:0',
            'kredit'     => 'nullable|numeric|min:0',
            'catatan'    => 'nullable|string|max:500',
        ]);

        $data['debet']  = $data['debet']  ?? 0;
        $data['kredit'] = $data['kredit'] ?? 0;

        $record = DanaShu::where('persentase_shu_id', $persentase->id)->findOrFail($id);
        $record->update($data);
        DanaShu::recalculateSaldo($persentase->id, $record->id);

        return back()->with('success', "{$persentase->keterangan} berhasil diperbarui.");
    }

    // ── Export ────────────────────────────────────────────────────────────
    public function export(Request $request, string $dana): mixed
    {
        $persentase = $this->resolvePersentase($dana);

        $dari   = $request->filled('dari')   ? $request->dari   : Carbon::now()->startOfMonth()->toDateString();
        $sampai = $request->filled('sampai') ? $request->sampai : Carbon::now()->toDateString();

        $saldoAwal = DanaShu::saldoAwal($persentase->id, $dari);

        $rows = DanaShu::where('persentase_shu_id', $persentase->id)
                       ->whereDate('tanggal', '>=', $dari)
                       ->whereDate('tanggal', '<=', $sampai)
                       ->orderBy('tanggal')
                       ->orderBy('id')
                       ->get();

        $totalDebet  = $rows->sum('debet');
        $totalKredit = $rows->sum('kredit');
        $saldoAkhir  = $rows->last()?->saldo ?? $saldoAwal;

        $label = Carbon::parse($dari)->isoFormat('D MMM Y')
               . ' – '
               . Carbon::parse($sampai)->isoFormat('D MMM Y');

        $namaFile = Str::slug($persentase->keterangan) . '-' . date('Y-m-d');

        if ($request->export === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bendahara.dana-shu.export-pdf', [
                'persentase'  => $persentase,
                'rows'        => $rows,
                'saldoAwal'   => $saldoAwal,
                'totalDebet'  => $totalDebet,
                'totalKredit' => $totalKredit,
                'saldoAkhir'  => $saldoAkhir,
                'label'       => $label,
            ])->setPaper('a4', 'portrait');

            return $pdf->download($namaFile . '.pdf');
        }

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\DanaShuExport(
                    $persentase, $rows, $saldoAwal,
                    $totalDebet, $totalKredit, $saldoAkhir, $label
                ),
                $namaFile . '.xlsx'
            );
        }

        abort(404);
    }

    // ── Destroy ───────────────────────────────────────────────────────────
    public function destroy(string $dana, int $id): RedirectResponse
    {
        $persentase = $this->resolvePersentase($dana);

        $record = DanaShu::where('persentase_shu_id', $persentase->id)->findOrFail($id);
        $fromId = $record->id;
        $record->delete();
        DanaShu::recalculateSaldo($persentase->id, $fromId);

        return back()->with('success', "{$persentase->keterangan} berhasil dihapus.");
    }
}
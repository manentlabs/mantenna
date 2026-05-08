<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use App\Models\Anggota;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KontribusiExport;

class KontribusiController extends Controller
{
    // ── Map slug → label akun pendapatan ──────────────────────────────────
    private array $slugMap = [
        'jasa-simpanan-sukarela'              => 'Jasa Simpanan Sukarela',
        'kontribusi-jasa-pinjaman'            => 'Kontribusi Jasa Pinjaman',
        'kontribusi-anggota-unit-perdagangan' => 'Kontribusi Anggota Unit Perdagangan',
        'pembayaran-shu-anggota'              => 'Pembayaran SHU Anggota',
    ];

    // ── Ambil slug dari ?jenis=, default ke slug pertama ──────────────────
    private function getSlug(Request $request): string
    {
        $slug = $request->query('jenis', array_key_first($this->slugMap));
        if (! array_key_exists($slug, $this->slugMap)) {
            $slug = array_key_first($this->slugMap);
        }
        return $slug;
    }

    // ── Resolve slug → Akun pendapatan (TIDAK abort jika tidak ketemu) ────
    // Mengembalikan null jika akun belum ada di database,
    // halaman tetap terbuka dengan pesan warning.
    private function resolveAkun(string $slug): ?Akun
    {
        $label = $this->slugMap[$slug] ?? null;
        if (! $label) return null;

        // 1. Cari LIKE nama_akun
        $akun = Akun::where('tipe_akun', 'pendapatan')
                    ->whereNotNull('parent_id')
                    ->where('nama_akun', 'like', '%' . $label . '%')
                    ->first();

        // 2. Fallback: cocokkan tiap kata dari label
        if (! $akun) {
            $kata = explode(' ', strtolower($label));
            $akun = Akun::where('tipe_akun', 'pendapatan')
                        ->whereNotNull('parent_id')
                        ->get()
                        ->first(function ($a) use ($kata) {
                            $nama = strtolower($a->nama_akun);
                            // cocok jika semua kata label ada di nama akun
                            foreach ($kata as $k) {
                                if (! str_contains($nama, $k)) return false;
                            }
                            return true;
                        });
        }

        // 3. Fallback: cocokkan via Str::slug
        if (! $akun) {
            $akun = Akun::where('tipe_akun', 'pendapatan')
                        ->whereNotNull('parent_id')
                        ->get()
                        ->first(fn($a) => Str::slug($a->nama_akun) === $slug);
        }

        return $akun; // null jika benar-benar tidak ketemu
    }

    // ── Hitung transaksi kontribusi per anggota ───────────────────────────
    private function hitungKontribusi(Anggota $anggota, Akun $akun, Request $request): array
    {
        $transaksi = $anggota->transaksi->filter(
            fn($t) => (int) $t->akun_debet_id  === $akun->id
                   || (int) $t->akun_kredit_id === $akun->id
        );

        if ($request->filled('dari')) {
            $transaksi = $transaksi->filter(
                fn($t) => Carbon::parse($t->tanggal)->gte(Carbon::parse($request->dari))
            );
        }
        if ($request->filled('sampai')) {
            $transaksi = $transaksi->filter(
                fn($t) => Carbon::parse($t->tanggal)->lte(Carbon::parse($request->sampai))
            );
        }
        if ($request->filled('search')) {
            $q = strtolower($request->search);
            $transaksi = $transaksi->filter(
                fn($t) => str_contains(strtolower($t->keterangan   ?? ''), $q)
                       || str_contains(strtolower($t->no_transaksi ?? ''), $q)
            );
        }

        return [
            'transaksi' => $transaksi->sortByDesc('tanggal')->values(),
            'total'     => (float) $transaksi->sum('jumlah'),
        ];
    }

    // ── INDEX ─────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $slug  = $this->getSlug($request);
        $label = $this->slugMap[$slug];
        $akun  = $this->resolveAkun($slug); // bisa null

        $perPage     = 10;
        $currentPage = (int) $request->get('page', 1);

        $transaksiPaginated   = new LengthAwarePaginator(
            collect(), 0, $perPage, $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        $grandTotal           = 0;
        $totalHariIni         = 0;
        $totalBulanIni        = 0;
        $totalNominalBulanIni = 0;
        $saldoAwal            = 0;
        $anggotaDipilih       = null;
        $dataTransaksi        = collect();
        $akunTidakDitemukan   = ($akun === null);

        // Hanya proses jika akun ditemukan
        if (! $akunTidakDitemukan && $request->filled('nama_anggota')) {
            $anggotaDipilih = Anggota::with(['transaksi' => fn($q) => $q->orderBy('tanggal', 'desc')])
                                     ->where('nama', $request->nama_anggota)
                                     ->first();

            if ($anggotaDipilih) {
                $data          = $this->hitungKontribusi($anggotaDipilih, $akun, $request);
                $dataTransaksi = $data['transaksi'];

                $transaksiPaginated = new LengthAwarePaginator(
                    $dataTransaksi->forPage($currentPage, $perPage)->values(),
                    $dataTransaksi->count(),
                    $perPage,
                    $currentPage,
                    ['path' => $request->url(), 'query' => $request->query()]
                );

                $grandTotal = $this->hitungKontribusi(
                    $anggotaDipilih, $akun,
                    new Request(['nama_anggota' => $request->nama_anggota])
                )['total'];

                $now = Carbon::now();
                $totalHariIni         = $dataTransaksi->filter(fn($t) => Carbon::parse($t->tanggal)->isToday())->count();
                $totalBulanIni        = $dataTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->month === $now->month &&
                    Carbon::parse($t->tanggal)->year  === $now->year
                )->count();
                $totalNominalBulanIni = $dataTransaksi->filter(fn($t) =>
                    Carbon::parse($t->tanggal)->month === $now->month &&
                    Carbon::parse($t->tanggal)->year  === $now->year
                )->sum('jumlah');

                if ($request->filled('dari')) {
                    $mulai     = Carbon::parse($request->dari);
                    $saldoAwal = (float) $anggotaDipilih->transaksi
                        ->filter(fn($t) =>
                            Carbon::parse($t->tanggal)->lt($mulai) &&
                            ((int) $t->akun_debet_id === $akun->id || (int) $t->akun_kredit_id === $akun->id)
                        )->sum('jumlah');
                }
            }
        }

        $namaAnggota  = Anggota::orderBy('nama')->pluck('nama');
        $dari         = $request->dari   ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai       = $request->sampai ?? Carbon::now()->toDateString();
        $labelPeriode = Carbon::parse($dari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($sampai)->isoFormat('D MMM Y');

        // Debug info: nama akun yang cocok (tampil di view jika akun null)
        $semuaAkunPendapatan = $akunTidakDitemukan
            ? Akun::where('tipe_akun', 'pendapatan')->whereNotNull('parent_id')->pluck('nama_akun')
            : collect();

        return view('bendahara.kontribusi.index', compact(
            'slug', 'akun', 'label',
            'transaksiPaginated', 'dataTransaksi',
            'grandTotal', 'saldoAwal',
            'totalHariIni', 'totalBulanIni', 'totalNominalBulanIni',
            'namaAnggota', 'anggotaDipilih',
            'dari', 'sampai', 'labelPeriode',
            'akunTidakDitemukan', 'semuaAkunPendapatan'
        ));
    }

    // ── EXPORT ────────────────────────────────────────────────────────────
    public function export(Request $request, string $jenis)
    {
        if (! array_key_exists($jenis, $this->slugMap)) {
            return back()->with('error', 'Jenis kontribusi tidak dikenali.');
        }

        if (! $request->filled('nama_anggota')) {
            return back()->with('error', 'Pilih nama anggota terlebih dahulu.');
        }

        $akun = $this->resolveAkun($jenis);
        if (! $akun) {
            return back()->with('error', "Akun pendapatan untuk '{$this->slugMap[$jenis]}' tidak ditemukan di database.");
        }

        $label   = $this->slugMap[$jenis];
        $anggota = Anggota::with(['transaksi' => fn($q) => $q->orderBy('tanggal', 'desc')])
                          ->where('nama', $request->nama_anggota)
                          ->first();

        if (! $anggota) {
            return back()->with('error', 'Anggota tidak ditemukan.');
        }

        $data         = $this->hitungKontribusi($anggota, $akun, $request);
        $transaksi    = $data['transaksi'];
        $dari         = $request->dari   ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai       = $request->sampai ?? Carbon::now()->toDateString();
        $labelPeriode = Carbon::parse($dari)->isoFormat('D MMM Y') . ' – ' . Carbon::parse($sampai)->isoFormat('D MMM Y');
        $namaFile     = Str::slug($label) . '-' . Str::slug($anggota->nama) . '-' . date('Y-m-d');

        if ($request->export === 'excel') {
            return Excel::download(
                new KontribusiExport($transaksi, $label, $anggota->nama, $labelPeriode),
                $namaFile . '.xlsx'
            );
        }

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('bendahara.kontribusi.export-pdf', [
                'transaksi'    => $transaksi,
                'label'        => $label,
                'anggota'      => $anggota,
                'grandTotal'   => $data['total'],
                'labelPeriode' => $labelPeriode,
            ])->setPaper('a4', 'portrait');

            return $pdf->download($namaFile . '.pdf');
        }

        abort(404);
    }

}
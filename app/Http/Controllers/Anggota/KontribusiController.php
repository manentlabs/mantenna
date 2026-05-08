<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KontribusiController extends Controller
{
    // ── Map slug → label akun pendapatan ──────────────────────────────────
    private array $slugMap = [
        'jasa-simpanan-sukarela'              => 'Jasa Simpanan Sukarela',
        'kontribusi-jasa-pinjaman'            => 'Kontribusi Jasa Pinjaman',
        'kontribusi-anggota-unit-perdagangan' => 'Kontribusi Anggota Unit Perdagangan',
        'pembayaran-shu-anggota'              => 'Pembayaran SHU Anggota',
    ];

    // ── Resolve slug → Akun pendapatan ────────────────────────────────────
    private function resolveAkun(string $slug): ?Akun
    {
        $label = $this->slugMap[$slug] ?? null;
        if (! $label) return null;

        // 1. LIKE nama_akun
        $akun = Akun::where('tipe_akun', 'pendapatan')
                    ->whereNotNull('parent_id')
                    ->where('nama_akun', 'like', '%' . $label . '%')
                    ->first();

        // 2. Cocokkan tiap kata label
        if (! $akun) {
            $kata = explode(' ', strtolower($label));
            $akun = Akun::where('tipe_akun', 'pendapatan')
                        ->whereNotNull('parent_id')
                        ->get()
                        ->first(function ($a) use ($kata) {
                            $nama = strtolower($a->nama_akun);
                            foreach ($kata as $k) {
                                if (! str_contains($nama, $k)) return false;
                            }
                            return true;
                        });
        }

        // 3. Fallback Str::slug
        if (! $akun) {
            $akun = Akun::where('tipe_akun', 'pendapatan')
                        ->whereNotNull('parent_id')
                        ->get()
                        ->first(fn($a) => Str::slug($a->nama_akun) === $slug);
        }

        return $akun;
    }

    // ── Hitung total & riwayat kontribusi untuk anggota yang login ────────
    private function hitungKontribusi($anggota, Akun $akun): array
    {
        $transaksi = $anggota->transaksi->filter(
            fn($t) => (int) $t->akun_debet_id  === $akun->id
                   || (int) $t->akun_kredit_id === $akun->id
        )->sortByDesc('tanggal')->values();

        return [
            'transaksi' => $transaksi,
            'total'     => (float) $transaksi->sum('jumlah'),
        ];
    }

    // ── INDEX ─────────────────────────────────────────────────────────────
    // GET /anggota/pendapatan?jenis=slug
    public function index(Request $request)
    {
        // Anggota yang sedang login
        $anggota = auth()->user()->load('transaksi');

        $slug  = $request->query('jenis', array_key_first($this->slugMap));
        if (! array_key_exists($slug, $this->slugMap)) {
            $slug = array_key_first($this->slugMap);
        }

        $label = $this->slugMap[$slug];
        $akun  = $this->resolveAkun($slug);

        // Hitung semua jenis sekaligus untuk ringkasan
        $ringkasan = [];
        foreach ($this->slugMap as $s => $lbl) {
            $a = $this->resolveAkun($s);
            $ringkasan[$s] = [
                'label' => $lbl,
                'total' => $a
                    ? (float) $anggota->transaksi->filter(
                        fn($t) => (int) $t->akun_debet_id  === $a->id
                               || (int) $t->akun_kredit_id === $a->id
                      )->sum('jumlah')
                    : 0,
            ];
        }
        $totalSemua = collect($ringkasan)->sum('total');

        // Detail transaksi jenis aktif
        $transaksi = collect();
        $total     = 0;

        if ($akun) {
            $data      = $this->hitungKontribusi($anggota, $akun);
            $transaksi = $data['transaksi'];
            $total     = $data['total'];
        }

        $akunTidakDitemukan = ($akun === null);

        return view('anggota.kontribusi.index', compact(
            'anggota',
            'slug', 'label', 'akun',
            'transaksi', 'total',
            'ringkasan', 'totalSemua',
            'akunTidakDitemukan'
        ));
    }
}
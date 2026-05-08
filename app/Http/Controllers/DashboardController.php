<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use App\Models\Akun;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        switch ($user->role->name) {
            case 'admin':
                // Statistik
                $totalAnggota = Anggota::count();
                $totalUser    = User::count();
                $totalAkun    = Akun::count();
                $totalSubAkun = Akun::whereNotNull('parent_id')->count();
                
                // Anggota per kecamatan (dari tabel anggota kolom: kecamatan)
                $anggotaPerKecamatan = Anggota::select('kecamatan', DB::raw('count(*) as total'))
                    ->whereNotNull('kecamatan')
                    ->where('kecamatan', '!=', '')
                    ->groupBy('kecamatan')
                    ->pluck('total', 'kecamatan');
                
                // Jika kosong, berikan data dummy
                if ($anggotaPerKecamatan->isEmpty()) {
                    $anggotaPerKecamatan = collect([
                        'Belum Ada Data' => 0
                    ]);
                }
                
                // Tipe akun (dari tabel akun kolom: tipe_akun yang bertipe ENUM)
                $akunPerTipe = Akun::select('tipe_akun', DB::raw('count(*) as total'))
                    ->whereNotNull('tipe_akun')
                    ->groupBy('tipe_akun')
                    ->pluck('total', 'tipe_akun');
                
                // Jika kosong, berikan data dummy
                if ($akunPerTipe->isEmpty()) {
                    $akunPerTipe = collect([
                        'Belum Ada Data' => 0
                    ]);
                }
                
                // Anggota per Bulan (6 bulan terakhir) - dari kolom created_at
                $anggotaPerBulan = collect();
                for ($i = 5; $i >= 0; $i--) {
                    $date = Carbon::now()->subMonths($i);
                    $bulan = $date->format('M Y'); // Format: Jan 2025
                    
                    $count = Anggota::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count();
                    
                    $anggotaPerBulan->put($bulan, $count);
                }
                
                // User per Role - dari tabel users (role_id) join dengan tabel roles
                // Asumsi ada tabel roles dengan kolom id dan name
                $userPerRole = DB::table('users')
                    ->join('roles', 'users.role_id', '=', 'roles.id')
                    ->select('roles.name as role', DB::raw('count(*) as total'))
                    ->groupBy('roles.name')
                    ->pluck('total', 'role');
                
                // Jika kosong atau tabel roles tidak ada, gunakan cara alternatif
                if ($userPerRole->isEmpty()) {
                    // Ambil langsung dari role_id
                    $userPerRole = User::select('role_id', DB::raw('count(*) as total'))
                        ->groupBy('role_id')
                        ->pluck('total', 'role_id')
                        ->mapWithKeys(function($total, $roleId) {
                            // Map role_id ke nama role
                            $roleNames = [
                                1 => 'Admin',
                                2 => 'Bendahara',
                                3 => 'Anggota'
                            ];
                            return [$roleNames[$roleId] ?? "Role $roleId" => $total];
                        });
                }
                
                if ($userPerRole->isEmpty()) {
                    $userPerRole = collect([
                        'Belum Ada Data' => 0
                    ]);
                }
                
                // Data tabel - 5 data terbaru
                $latestAnggota = Anggota::orderBy('created_at', 'desc')->limit(5)->get();
                $latestUser    = User::orderBy('created_at', 'desc')->limit(5)->get();
                
                return view('dashboard.admin', compact(
                    'totalAnggota',
                    'totalUser',
                    'totalAkun',
                    'totalSubAkun',
                    'anggotaPerKecamatan',
                    'akunPerTipe',
                    'anggotaPerBulan',
                    'userPerRole',
                    'latestAnggota',
                    'latestUser'
                ));
            case 'bendahara':
				
				$akunKas = \App\Models\Akun::where('nama_akun','like','%kas%')
					->orWhere('nama_akun','like','%bank%')
					->pluck('id');

				$totalTransaksi = Transaksi::count();

				$totalPemasukan = Transaksi::whereIn('akun_debet_id',$akunKas)
					->sum('jumlah');

				$totalPengeluaran = Transaksi::whereIn('akun_kredit_id',$akunKas)
					->sum('jumlah');

				$saldo = $totalPemasukan - $totalPengeluaran;


				$today = Carbon::today();
				$now   = Carbon::now();


				$transaksiHariIni = Transaksi::whereDate('tanggal',$today)->count();

				$transaksiBulanIni = Transaksi::whereYear('tanggal',$now->year)
					->whereMonth('tanggal',$now->month)
					->count();


				$nominalHariIni = Transaksi::whereDate('tanggal',$today)->sum('jumlah');

				$nominalBulanIni = Transaksi::whereYear('tanggal',$now->year)
					->whereMonth('tanggal',$now->month)
					->sum('jumlah');

				$transaksiPerBulan = collect();

				for ($i = 5; $i >= 0; $i--) {

					$date = Carbon::now()->subMonths($i);

					$bulan = $date->translatedFormat('M Y');

					$pemasukan = Transaksi::whereYear('tanggal',$date->year)
						->whereMonth('tanggal',$date->month)
						->whereIn('akun_debet_id',$akunKas)
						->sum('jumlah');

					$pengeluaran = Transaksi::whereYear('tanggal',$date->year)
						->whereMonth('tanggal',$date->month)
						->whereIn('akun_kredit_id',$akunKas)
						->sum('jumlah');

					$transaksiPerBulan->put($bulan, [
						'pemasukan' => $pemasukan,
						'pengeluaran' => $pengeluaran
					]);
				}

				$transaksiPerUnit = Transaksi::select(
						'unit_usaha',
						DB::raw('count(*) as total')
					)
					->whereNotNull('unit_usaha')
					->where('unit_usaha','!=','')
					->groupBy('unit_usaha')
					->pluck('total','unit_usaha');

				if ($transaksiPerUnit->isEmpty()) {

					$transaksiPerUnit = collect([
						'Belum Ada Data' => 0
					]);
				}

				$jenisTransaksi = Transaksi::join('akun','akun.id','=','transaksi.akun_id')
					->select(
						'akun.nama_akun',
						DB::raw('count(*) as total')
					)
					->groupBy('akun.nama_akun')
					->pluck('total','akun.nama_akun');

				if ($jenisTransaksi->isEmpty()) {

					$jenisTransaksi = collect([
						'Belum Ada Data' => 0
					]);
				}

				$latestTransaksi = Transaksi::orderByDesc('tanggal')
					->limit(5)
					->get();


				return view('dashboard.bendahara', compact(
					'totalTransaksi',
					'totalPemasukan',
					'totalPengeluaran',
					'saldo',
					'transaksiHariIni',
					'transaksiBulanIni',
					'nominalHariIni',
					'nominalBulanIni',
					'transaksiPerBulan',
					'transaksiPerUnit',
					'jenisTransaksi',
					'latestTransaksi'
				));

			case 'anggota':
				$anggota = Auth::user()->load('transaksi');
				$now     = Carbon::now();

				// ── Ringkasan Transaksi ──────────────────────────────────────
				$transaksiAnggota = Transaksi::where('user_id', $anggota->id);

				$nominalTotal    = (clone $transaksiAnggota)->sum('jumlah');
				$nominalBulanIni = (clone $transaksiAnggota)
					->whereYear('tanggal', $now->year)
					->whereMonth('tanggal', $now->month)
					->sum('jumlah');
				$nominalHariIni  = (clone $transaksiAnggota)
					->whereDate('tanggal', $now->toDateString())
					->sum('jumlah');

				// ── Grafik 12 Bulan Terakhir ─────────────────────────────────
				$grafikBulanan = collect();
				for ($i = 11; $i >= 0; $i--) {
					$bulan = $now->copy()->subMonths($i);
					$total = Transaksi::where('user_id', $anggota->id)
						->whereYear('tanggal', $bulan->year)
						->whereMonth('tanggal', $bulan->month)
						->sum('jumlah');
					$grafikBulanan->push([
						'label'  => $bulan->translatedFormat('M Y'),
						'jumlah' => $total,
					]);
				}
				$grafikLabels = $grafikBulanan->pluck('label');
				$grafikData   = $grafikBulanan->pluck('jumlah');

				// ── Saldo Simpanan ───────────────────────────────────────────
				$simpananAwal  = \App\Models\SimpananAwal::where('anggota_id', $anggota->id)->first();
				$kolSimpanan   = array_values(array_filter(
					\Illuminate\Support\Facades\Schema::getColumnListing('simpanan_awal'),
					fn($c) => str_starts_with($c, 'simpanan_')
				));
				$totalSimpanan = 0;
				foreach ($kolSimpanan as $k) {
					$key            = str_replace('simpanan_', '', $k);
					$nilaiTransaksi = $anggota->transaksi
						->filter(fn($t) => str_contains(strtolower($t->akun ?? ''), $key))
						->sum(fn($t) => (float) $t->jumlah);
					$totalSimpanan += max(0, $nilaiTransaksi + ($simpananAwal ? (float)($simpananAwal->$k ?? 0) : 0));
				}

				// ── Saldo Tabungan ───────────────────────────────────────────
				$tabunganAwal  = \App\Models\TabunganAwal::where('anggota_id', $anggota->id)->first();
				$kolTabungan   = array_values(array_filter(
					\Illuminate\Support\Facades\Schema::getColumnListing('tabungan_awal'),
					fn($c) => str_starts_with($c, 'tabungan_')
				));
				$totalTabungan = 0;
				foreach ($kolTabungan as $k) {
					$key            = str_replace('tabungan_', '', $k);
					$nilaiTransaksi = $anggota->transaksi
						->filter(fn($t) => str_contains(strtolower($t->akun ?? ''), $key))
						->sum(fn($t) => (float) $t->jumlah);
					$totalTabungan += max(0, $nilaiTransaksi + ($tabunganAwal ? (float)($tabunganAwal->$k ?? 0) : 0));
				}

				// ── Saldo Piutang ────────────────────────────────────────────
				$piutangAwal  = \App\Models\PiutangAwal::where('anggota_id', $anggota->id)->first();
				$kolPiutang   = array_values(array_filter(
					\Illuminate\Support\Facades\Schema::getColumnListing('piutang_awal'),
					fn($c) => str_starts_with($c, 'piutang_')
				));
				$totalPiutang = 0;
				foreach ($kolPiutang as $k) {
					$key            = str_replace('piutang_', '', $k);
					$keyword        = 'piutang ' . str_replace('_', ' ', $key);
					$nilaiTransaksi = $anggota->transaksi
						->filter(fn($t) => str_contains(strtolower($t->label ?? ''), $keyword))
						->sum(fn($t) => (float) $t->jumlah);
					$totalPiutang  += max(0, $nilaiTransaksi + ($piutangAwal ? (float)($piutangAwal->$k ?? 0) : 0));
				}

				// ── Saldo Pendapatan ─────────────────────────────────────────
				$pendapatanAwal  = \App\Models\PendapatanAwal::where('anggota_id', $anggota->id)->first();
				$kolPendapatan   = array_filter(
					\Illuminate\Support\Facades\Schema::getColumnListing('pendapatan_awal'),
					fn($c) => str_starts_with($c, 'pendapatan_')
				);
				$totalPendapatan = 0;
				foreach ($kolPendapatan as $k) {
					$key            = str_replace('pendapatan_', '', $k);
					$keyword        = 'pendapatan ' . str_replace('_', ' ', $key);
					$nilaiTransaksi = $anggota->transaksi
						->filter(fn($t) => str_contains(strtolower($t->label ?? ''), $keyword))
						->sum(fn($t) => (float) $t->jumlah);
					$totalPendapatan += max(0, $nilaiTransaksi + ($pendapatanAwal ? (float)($pendapatanAwal->$k ?? 0) : 0));
				}

				// ── Transaksi Terakhir ───────────────────────────────────────
				$transaksiTerakhir = Transaksi::where('user_id', $anggota->id)
					->orderBy('tanggal', 'desc')
					->limit(5)
					->get();

				return view('dashboard.anggota', compact(
					'anggota',
					'nominalTotal',
					'nominalBulanIni',
					'nominalHariIni',
					'grafikLabels',
					'grafikData',
					'totalSimpanan',
					'totalTabungan',
					'totalPiutang',
					'totalPendapatan',
					'transaksiTerakhir',
				));
            default:
                abort(403, 'Role tidak dikenali');
        }
    }
}
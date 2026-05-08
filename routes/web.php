<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\UserController as ManajemenUser;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\DashboardController;

// =====================
// ADMIN CONTROLLERS
// =====================
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\BaganAkunController;
use App\Http\Controllers\Admin\ReferensiController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\LogAktivitasController;

// =====================
// BENDAHARA CONTROLLERS
// =====================
use App\Http\Controllers\Bendahara\TransaksiController;
use App\Http\Controllers\Bendahara\BukuBesarController;
use App\Http\Controllers\Bendahara\BukuBesarPersediaanController;
use App\Http\Controllers\Bendahara\BukuBesarHPPController;
use App\Http\Controllers\Bendahara\SimpananAwalController;
use App\Http\Controllers\Bendahara\SimpananController;
use App\Http\Controllers\Bendahara\SimpananAnggotaController;
use App\Http\Controllers\Bendahara\TabunganAwalController;
use App\Http\Controllers\Bendahara\TabunganController;
use App\Http\Controllers\Bendahara\TabunganAnggotaController;
use App\Http\Controllers\Bendahara\PiutangAwalController;
use App\Http\Controllers\Bendahara\PiutangController;
use App\Http\Controllers\Bendahara\PiutangAnggotaController;
use App\Http\Controllers\Bendahara\KontribusiController;
use App\Http\Controllers\Bendahara\LaporanPHUController;
use App\Http\Controllers\Bendahara\NeracaController;
use App\Http\Controllers\Bendahara\ArusKasController;
use App\Http\Controllers\Bendahara\PerubahanModalController;
use App\Http\Controllers\Bendahara\CatatanKeuanganController;
use App\Http\Controllers\Bendahara\AnalisaKeuanganController;
use App\Http\Controllers\Bendahara\AlokasiSHUController;
use App\Http\Controllers\Bendahara\DanaShuController;
use App\Http\Controllers\Bendahara\ReferensiController as BendaharaReferensi;
use App\Http\Controllers\Bendahara\AnggotaController as BendaharaAnggota;
use App\Http\Controllers\Bendahara\BaganAkunController as BendaharaBaganAkun;
use App\Http\Controllers\Bendahara\PengaturanController as BendaharaPengaturan;
use App\Http\Controllers\Bendahara\AkunAwalController;
use App\Http\Controllers\Bendahara\PersentaseSHUController;
use App\Http\Controllers\Bendahara\RencanaAnggaranController;


// =====================
// ANGGOTA CONTROLLERS
// =====================
use App\Http\Controllers\Anggota\TransaksiController as AnggotaTransaksi;
use App\Http\Controllers\Anggota\SimpananController as AnggotaSimpanan;
use App\Http\Controllers\Anggota\TabunganController as AnggotaTabungan;
use App\Http\Controllers\Anggota\PiutangController as AnggotaPiutang;
use App\Http\Controllers\Anggota\KontribusiController as AnggotaPendapatan;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::resource('manajemen-user', ManajemenUser::class)->except(['show']);


/*
|--------------------------------------------------------------------------
| DASHBOARD GLOBAL
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // AJAX Global
    Route::get('/get-desa/{kecamatan}', [WilayahController::class, 'getDesa'])
        ->name('get-desa');
});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Search (HARUS sebelum resource)
        Route::get('anggota/search', [AnggotaController::class, 'search'])
            ->name('anggota.search');

        Route::get('bagan-akun/search', [BaganAkunController::class, 'search'])
            ->name('bagan-akun.search');

        // Resources
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('anggota', AnggotaController::class)->except(['show']);
        Route::resource('bagan-akun', BaganAkunController::class)->except(['show']);
		Route::resource('pengaturan', PengaturanController::class)->except(['show']);

        // Utility
        Route::get('/roles', [RoleController::class, 'index'])->name('roles');
        Route::get('/referensi', [ReferensiController::class, 'index'])->name('referensi');
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log');
});


/*
|--------------------------------------------------------------------------
| BENDAHARA AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:bendahara'])
    ->prefix('bendahara')
    ->name('bendahara.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | SEARCH (SEBELUM RESOURCE)
        |--------------------------------------------------------------------------
        */
        Route::get('anggota/search', [BendaharaAnggota::class, 'search'])
            ->name('anggota.search');

        Route::get('bagan-akun/search', [BendaharaBaganAkun::class, 'search'])
            ->name('bagan-akun.search');

        /*
        |--------------------------------------------------------------------------
        | EXPORT TRANSAKSI (DIPINDAHKAN KE SINI)
        |--------------------------------------------------------------------------
        */
        Route::get('transaksi/export', [TransaksiController::class, 'export'])
            ->name('transaksi.export');
		Route::get('akun-awal/export', [AkunAwalController::class, 'export'])
            ->name('akun-awal.export');	
		Route::get('buku-besar/export', [BukuBesarController::class, 'export'])
            ->name('buku-besar.export');
		Route::get('buku-besar-persediaan/export', [BukuBesarPersediaanController::class, 'export'])
            ->name('buku-besar-persediaan.export');
		Route::get('buku-besar-hpp/export', [BukuBesarHPPController::class, 'export'])
            ->name('buku-besar-hpp.export');
		Route::get('anggota/export', [BendaharaAnggota::class, 'export'])
            ->name('anggota.export');
		Route::get('simpanan-awal/export', [SimpananAwalController::class, 'export'])
            ->name('simpanan-awal.export');
		Route::get('simpanan/export', [SimpananController::class, 'export'])
            ->name('simpanan.export');
		Route::get('simpanan-anggota/export', [SimpananAnggotaController::class, 'export'])
            ->name('simpanan-anggota.export');
		Route::get('tabungan-awal/export', [TabunganAwalController::class, 'export'])
            ->name('tabungan-awal.export');
		Route::get('tabungan/export', [TabunganController::class, 'export'])
            ->name('tabungan.export');
		Route::get('tabungan-anggota/export', [TabunganAnggotaController::class, 'export'])
            ->name('tabungan-anggota.export');
		Route::get('piutang-awal/export', [PiutangAwalController::class, 'export'])
            ->name('piutang-awal.export');
		Route::get('piutang/export', [PiutangController::class, 'export'])
            ->name('piutang.export');
		Route::get('piutang-anggota/export', [PiutangAnggotaController::class, 'export'])
            ->name('piutang-anggota.export');
		Route::get('kontribusi/{jenis}/export', [KontribusiController::class, 'export'])
			->name('kontribusi.export');
		Route::get('laporan-phu/export', [LaporanPHUController::class, 'export'])
            ->name('laporan-phu.export');
		Route::get('neraca/export', [NeracaController::class, 'export'])
            ->name('neraca.export');
		Route::get('arus-kas/export', [ArusKasController::class, 'export'])
            ->name('arus-kas.export');
		Route::get('perubahan-modal/export', [PerubahanModalController::class, 'export'])
            ->name('perubahan-modal.export');
		Route::get('catatan-keuangan/export', [CatatanKeuanganController::class, 'export'])
            ->name('catatan-keuangan.export');
		Route::get('analisa-keuangan/export', [AnalisaKeuanganController::class, 'export'])
            ->name('analisa-keuangan.export');
		Route::get('alokasi-shu/export', [AlokasiSHUController::class, 'export'])
            ->name('alokasi-shu.export');
		Route::get('rencana-anggaran/export', [RencanaAnggaranController::class, 'export'])
            ->name('rencana-anggaran.export');

        /*
        |--------------------------------------------------------------------------
        | RESOURCES
        |--------------------------------------------------------------------------
        */
		Route::resource('pengaturan', BendaharaPengaturan::class)->except(['show']);
        Route::resource('bagan-akun', BendaharaBaganAkun::class)->except(['show']);
		Route::resource('akun-awal', AkunAwalController::class)->except(['show']);
		Route::resource('persentase-shu', PersentaseSHUController::class)->except(['show']);
        Route::resource('anggota', BendaharaAnggota::class)->except(['show']);
        Route::resource('referensi', BendaharaReferensi::class)->except(['show']);
        Route::resource('transaksi', TransaksiController::class)->except(['show']);
		Route::resource('buku-besar', BukuBesarController::class)->except(['show']);
		Route::resource('buku-besar-persediaan', BukuBesarPersediaanController::class)
			->parameters([
				'buku-besar-persediaan' => 'bukuPersediaan'
			])
			->except(['show']);
		Route::resource('buku-besar-hpp', BukuBesarHPPController::class)->except(['show']);
        Route::resource('simpanan-awal', SimpananAwalController::class)->except(['show']);
		Route::resource('simpanan', SimpananController::class)->except(['show']);
		Route::resource('simpanan-anggota', SimpananAnggotaController::class)->except(['show']);
		Route::resource('tabungan-awal', TabunganAwalController::class)->except(['show']);
		Route::resource('tabungan', TabunganController::class)->except(['show']);
		Route::resource('tabungan-anggota', TabunganAnggotaController::class)->except(['show']);
		Route::resource('piutang-awal', PiutangAwalController::class)->except(['show']);
		Route::resource('piutang', PiutangController::class)->except(['show']);
		Route::resource('piutang-anggota', PiutangAnggotaController::class)->except(['show']);
		Route::resource('kontribusi', KontribusiController::class)->except(['show']);
		Route::resource('laporan-phu', LaporanPHUController::class)->except(['show']);
		Route::get('/laporan-phu/unit/{unit}', [LaporanPHUController::class, 'index'])
			->name('laporan-phu.unit');

		Route::resource('neraca', NeracaController::class)->except(['show']);
		Route::resource('arus-kas', ArusKasController::class)->except(['show']);
		Route::resource('perubahan-modal', PerubahanModalController::class)->except(['show']);
		Route::resource('catatan-keuangan', CatatanKeuanganController::class)->except(['show']);
		Route::resource('analisa-keuangan', AnalisaKeuanganController::class)->except(['show']);
		Route::resource('alokasi-shu', AlokasiSHUController::class)->except(['show']);
			Route::post  ('alokasi-shu/persentase',        [AlokasISHUController::class, 'storePersentase'])->name('alokasi-shu.persentase.store');
			Route::put   ('alokasi-shu/persentase/{id}',   [AlokasISHUController::class, 'updatePersentase'])->name('alokasi-shu.persentase.update');
			Route::delete('alokasi-shu/persentase/{id}',   [AlokasISHUController::class, 'destroyPersentase'])->name('alokasi-shu.persentase.destroy');
		Route::resource('rencana-anggaran', RencanaAnggaranController::class)->except(['show']);
		Route::prefix('dana-shu/{dana}')->name('dana-shu.')->group(function () {
			Route::get('/',        [DanaShuController::class, 'index'])  ->name('index');
			Route::post('/',       [DanaShuController::class, 'store'])  ->name('store');
			Route::put('/{id}',    [DanaShuController::class, 'update']) ->name('update');
			Route::delete('/{id}', [DanaShuController::class, 'destroy'])->name('destroy');
			Route::get('/export',  [DanaShuController::class, 'export']) ->name('export');
		});
});


/*
|--------------------------------------------------------------------------
| ANGGOTA AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:anggota'])
    ->prefix('anggota')
    ->name('anggota.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | RESOURCES
        |--------------------------------------------------------------------------
        */
		Route::resource('transaksi', AnggotaTransaksi::class)->except(['show']);
		Route::resource('simpanan', AnggotaSimpanan::class)->except(['show']);
		Route::resource('tabungan', AnggotaTabungan::class)->except(['show']);
		Route::resource('piutang', AnggotaPiutang::class)->except(['show']);
		Route::resource('kontribusi', AnggotaPendapatan::class)->except(['show']);
});
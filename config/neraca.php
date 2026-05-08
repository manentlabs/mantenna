<?php
/**
 * Konfigurasi Neraca
 *
 * File ini mengontrol nilai kolom `tipe_akun` pada tabel `akun`
 * yang digunakan controller untuk mengelompokkan akun secara dinamis.
 *
 * Sesuaikan nilai di bawah dengan data aktual di kolom `tipe_akun`
 * pada tabel `akun` di database Anda.
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Nilai tipe_akun
    |--------------------------------------------------------------------------
    |
    | Controller mengambil akun root (parent_id = NULL) berdasarkan
    | kolom `tipe_akun`. Pastikan nilai di sini PERSIS sama dengan
    | data di database (case-sensitive).
    |
    | Contoh struktur tabel akun:
    |   id=1  kode=1000  nama=ASET        tipe_akun=aset       parent_id=NULL
    |   id=2  kode=2000  nama=KEWAJIBAN   tipe_akun=kewajiban  parent_id=NULL
    |   id=3  kode=3000  nama=MODAL       tipe_akun=modal      parent_id=NULL
    |
    */
    'tipe_aset'      => 'aset',       // Nilai tipe_akun untuk kelompok Aset
    'tipe_kewajiban' => 'kewajiban',  // Nilai tipe_akun untuk kelompok Kewajiban
    'tipe_modal'     => 'modal',      // Nilai tipe_akun untuk kelompok Modal / Ekuitas

    /*
    |--------------------------------------------------------------------------
    | Arah Saldo Normal
    |--------------------------------------------------------------------------
    |
    | true  → saldo normal DEBET  (Aset)           : debet - kredit
    | false → saldo normal KREDIT (Kewajiban/Modal) : kredit - debet
    |
    */
    'normal_debet' => [
        'aset'      => true,
        'kewajiban' => false,
        'modal'     => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Label Fallback
    |--------------------------------------------------------------------------
    |
    | Digunakan sebagai label grup jika kolom `keterangan` pada akun kosong.
    | Format: 'Jumlah {nama_akun}' — bisa diubah sesuai kebutuhan pelaporan.
    |
    */
    'label_jumlah_prefix' => 'Jumlah',

];
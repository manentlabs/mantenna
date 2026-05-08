<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Wilayah extends Model
{
    // Karena nama tabel Anda 'wilayah' (bukan wilayahs), definisikan secara manual
    protected $table = 'wilayah';

    // Fungsi static agar bisa dipanggil di Controller manapun
    public static function daftarKecamatan()
    {
        return DB::table('wilayah')->select('kecamatan')->distinct()->get();
    }

    public static function daftarDesa($kecamatan)
    {
        return DB::table('wilayah')
                 ->where('kecamatan', $kecamatan)
                 ->select('desa')
                 ->get();
    }
}
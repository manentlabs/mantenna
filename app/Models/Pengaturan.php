<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan_websites';

    protected $fillable = [
        'nama_koperasi',
        'nama_ketua',
        'alamat_koperasi',
		'no_badan_hukum',
		'tgl_badan_hukum',
		'tgl_awal',
		'jenis_simpanan',
		'jenis_tabungan',
		'jenis_piutang',
		'jenis_pendapatan',
        'nama_website',
        'background_website',
        'logo_website',
        'logo_koperasi',
        'warna_layout',		
    ];

    // Karena ini tabel pengaturan (biasanya 1 record saja)
    public static function getData()
    {
        return self::first();
    }
	
	protected $casts = [
		'jenis_simpanan' => 'array',
		'jenis_tabungan' => 'array',
		'jenis_piutang' => 'array',
		'jenis_pendapatan' => 'array',
	];
}

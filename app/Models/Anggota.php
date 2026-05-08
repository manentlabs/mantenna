<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int'; 
    public $timestamps = false;

    protected $fillable = [
        'no_anggota',
        'nama',
        'alamat',
        'desa',
        'kecamatan',
        'no_hp',
        'tanggal_gabung',
        'tanggal_keluar',
        'status',
    ];

    public function simpananAwal(): HasOne
    {
        return $this->hasOne(SimpananAwal::class, 'anggota_id');
    }
	
	public function tabunganAwal()
	{
		return $this->hasOne(TabunganAwal::class, 'anggota_id');
	}
	
	public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'anggota_id', 'id');
    }
}

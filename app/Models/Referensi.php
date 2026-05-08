<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referensi extends Model
{
    protected $table = 'kode_referensi';

    protected $fillable = [
        'kode', 
        'uraian_transaksi', 
        'label',
        'akun_debet',
        'akun_kredit',
        'akun_debet_id',
        'akun_kredit_id',
    ];

    public function akunDebet()
    {
        return $this->belongsTo(Akun::class, 'akun_debet_id');
    }

    public function akunKredit()
    {
        return $this->belongsTo(Akun::class, 'akun_kredit_id');
    }

    public function getLabelAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return $this->kode . ' - ' . $this->uraian_transaksi;
    }
	
	public function transaksi()
	{
		return $this->hasMany(\App\Models\Transaksi::class, 'kode_referensi_id');
	}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    protected $table = 'jurnal';

    protected $fillable = [
        'transaksi_id',
        'tanggal',
        'akun_id',
        'debet',
        'kredit',
        'keterangan',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function akun()
    {
        return $this->belongsTo(Akun::class);
    }
}
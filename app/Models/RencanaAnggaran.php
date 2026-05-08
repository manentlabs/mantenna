<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RencanaAnggaran extends Model
{
    protected $table    = 'rencana_anggaran';
    protected $fillable = ['akun_id', 'tahun', 'jumlah'];

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'akun_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'tanggal',
        'no_transaksi',
        'kode_referensi_id',
        'label',
        'akun_id',
        'akun_debet_id',
        'akun_kredit_id',
        'akun',
        'anggota_id',
        'anggota',
        'deskripsi',
        'jumlah',
        'user_id',
        'unit_usaha'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'decimal:2',
    ];

    /* ================= RELATION ================= */

    public function referensi()
    {
        return $this->belongsTo(Referensi::class, 'kode_referensi_id');
    }

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'akun_id');
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function akunDebet()
    {
        return $this->belongsTo(Akun::class, 'akun_debet_id');
    }

    public function akunKredit()
    {
        return $this->belongsTo(Akun::class, 'akun_kredit_id');
    }
}
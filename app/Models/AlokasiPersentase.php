<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlokasiPersentase extends Model
{
    protected $table    = 'alokasi_persentase';
    protected $fillable = ['keterangan', 'persentase'];
}
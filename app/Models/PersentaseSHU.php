<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersentaseSHU extends Model
{
    protected $table = 'persentase_shu';
    protected $fillable = ['keterangan','persentase'];
}
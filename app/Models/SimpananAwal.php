<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SimpananAwal extends Model
{
    protected $table = 'simpanan_awal';

    protected $guarded = []; // biar semua kolom boleh diisi

    protected $appends = [
        'no_anggota',
        'nama',
        'total_simpanan'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function getNoAnggotaAttribute()
    {
        return optional($this->anggota)->no_anggota;
    }

    public function getNamaAttribute()
    {
        return optional($this->anggota)->nama;
    }

    public function getTotalSimpananAttribute()
    {
        $total = 0;

        $columns = Schema::getColumnListing($this->table);

        foreach ($columns as $col) {

            if (str_starts_with($col,'simpanan_')) {

                $total += $this->$col ?? 0;

            }

        }

        return $total;
    }

    public function getJenisSimpanan()
    {
        $columns = Schema::getColumnListing($this->table);

        return array_filter($columns,function($col){

            return str_starts_with($col,'simpanan_');

        });
    }
}
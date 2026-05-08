<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TabunganAwal extends Model
{
    protected $table = 'tabungan_awal';

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Ambil kolom tabungan_ secara dinamis dari schema DB.
     */
    public static function getKolomTabungan(): array
    {
        return array_values(array_filter(
            Schema::getColumnListing('tabungan_awal'),
            fn($col) => str_starts_with($col, 'tabungan_')
        ));
    }

    /**
     * fillable dinamis: kolom tabungan_ + kolom tetap.
     */
    public function getFillable(): array
    {
        return array_merge(
            ['anggota_id', 'tanggal'],
            static::getKolomTabungan()
        );
    }

    /**
     * casts dinamis: semua kolom tabungan_ di-cast ke float.
     */
    protected function casts(): array
    {
        $tabunganCasts = array_fill_keys(
            static::getKolomTabungan(),
            'float'
        );

        return array_merge($tabunganCasts, [
            'tanggal' => 'date',
        ]);
    }

    // ===== RELATIONS =====

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    // ===== ACCESSORS =====

    public function getNoAnggotaAttribute(): ?string
    {
        return optional($this->anggota)->no_anggota;
    }

    public function getNamaAttribute(): ?string
    {
        return optional($this->anggota)->nama;
    }

    /**
     * Total semua kolom tabungan_ secara dinamis.
     */
    public function getTotalTabunganAttribute(): float
    {
        return (float) collect(static::getKolomTabungan())
            ->sum(fn($kolom) => $this->$kolom ?? 0);
    }
}
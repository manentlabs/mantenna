<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Schema;

class PiutangAwal extends Model
{
    use HasFactory;

    protected $table = 'piutang_awal';

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Kolom piutang yang bukan kolom sistem.
     * Exclude: id, anggota_id, tanggal, created_at, updated_at
     */
    protected static array $excludedColumns = [
        'id', 'anggota_id', 'tanggal', 'created_at', 'updated_at',
    ];
	
	public static function getKolomPiutang(): array
	{
		return array_values(array_filter(
			Schema::getColumnListing('piutang_awal'),
			fn($col) => !in_array($col, static::$excludedColumns)
		));
	}


    public static function getLabelKolomPiutang(): array
	{
		return array_map(
			fn($col) => ucwords(str_replace(['piutang_', '_'], ['', ' '], $col)),
			static::getKolomPiutang()
		);
	}

    /**
     * fillable dinamis
     */
    public function getFillable(): array
    {
        return array_merge(
            ['anggota_id', 'tanggal'],
            static::getKolomPiutang()
        );
    }

    /**
     * casts dinamis — semua kolom piutang di-cast ke decimal:2
     */
    protected function casts(): array
    {
        $piutangCasts = array_fill_keys(
            static::getKolomPiutang(),
            'decimal:2'
        );

        return array_merge($piutangCasts, [
            'tanggal' => 'date',
        ]);
    }

    // ===== RELATIONS =====

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    // ===== ACCESSORS =====

    public function getTotalPiutangAttribute(): float
    {
        return (float) collect(static::getKolomPiutang())
            ->sum(fn($kolom) => $this->$kolom ?? 0);
    }
}
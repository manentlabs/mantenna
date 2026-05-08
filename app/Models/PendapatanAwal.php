<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Schema;

class PendapatanAwal extends Model
{
    use HasFactory;

    protected $table = 'pendapatan_awal';

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Kolom pendapatan yang bukan kolom sistem.
     * Exclude: id, anggota_id, tanggal, created_at, updated_at
     */
    protected static array $excludedColumns = [
        'id', 'anggota_id', 'tanggal', 'created_at', 'updated_at',
    ];

    public static function getKolomPendapatan(): array
    {
        return array_values(array_filter(
            Schema::getColumnListing('pendapatan_awal'),
            fn($col) => !in_array($col, static::$excludedColumns)
        ));
    }

    public static function getLabelKolomPendapatan(): array
    {
        return array_map(
            fn($col) => ucwords(str_replace(['pendapatan_', '_'], ['', ' '], $col)),
            static::getKolomPendapatan()
        );
    }

    /**
     * fillable dinamis
     */
    public function getFillable(): array
    {
        return array_merge(
            ['anggota_id', 'tanggal'],
            static::getKolomPendapatan()
        );
    }

    /**
     * casts dinamis — semua kolom pendapatan di-cast ke decimal:2
     */
    protected function casts(): array
    {
        $pendapatanCasts = array_fill_keys(
            static::getKolomPendapatan(),
            'decimal:2'
        );

        return array_merge($pendapatanCasts, [
            'tanggal' => 'date',
        ]);
    }

    // ===== RELATIONS =====

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    // ===== ACCESSORS =====

    public function getTotalPendapatanAttribute(): float
    {
        return (float) collect(static::getKolomPendapatan())
            ->sum(fn($kolom) => $this->$kolom ?? 0);
    }
}
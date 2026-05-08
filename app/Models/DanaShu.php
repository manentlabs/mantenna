<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model untuk tabel dana_shu.
 * Semua jenis dana (Sosial, Pendidikan, Admin, dll.) disimpan di sini,
 * dibedakan via persentase_shu_id.
 */
class DanaShu extends Model
{
    use SoftDeletes;

    protected $table = 'dana_shu';

    protected $fillable = [
        'persentase_shu_id',
        'tanggal',
        'keterangan',
        'debet',
        'kredit',
        'saldo',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'debet'   => 'float',
        'kredit'  => 'float',
        'saldo'   => 'float',
    ];

    // ── Relasi ────────────────────────────────────────────────────────────
    public function persentaseShu(): BelongsTo
    {
        return $this->belongsTo(PersentaseSHU::class, 'persentase_shu_id');
    }

    // ── Saldo terakhir sebelum tanggal tertentu (untuk "Jumlah Bulan Lalu") ──
    public static function saldoAwal(int $persentaseId, ?string $sebelum = null): float
    {
        $q = static::where('persentase_shu_id', $persentaseId);

        if ($sebelum) {
            $q->whereDate('tanggal', '<', $sebelum);
        }

        return (float) ($q->orderByDesc('tanggal')->orderByDesc('id')->value('saldo') ?? 0);
    }

    // ── Hitung ulang running saldo untuk satu dana, mulai dari $fromId ───
    public static function recalculateSaldo(int $persentaseId, ?int $fromId = null): void
    {
        $query = static::where('persentase_shu_id', $persentaseId)
                       ->orderBy('tanggal')
                       ->orderBy('id');

        if ($fromId) {
            $prev = static::where('persentase_shu_id', $persentaseId)
                          ->where('id', '<', $fromId)
                          ->orderByDesc('id')
                          ->first();

            $running = $prev ? (float) $prev->saldo : 0.0;
            $query->where('id', '>=', $fromId);
        } else {
            $running = 0.0;
        }

        foreach ($query->get() as $row) {
            $running       += $row->debet - $row->kredit;
            $row->timestamps = false;
            $row->saldo    = $running;
            $row->save();
        }
    }
}
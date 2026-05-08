<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BukuPersediaan extends Model
{
    use SoftDeletes;

    protected $table = 'buku_persediaan';

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'satuan',
        'periode',
        'tanggal',

        // Stok Awal
        'stok_awal',
        'harga_awal',

        // Pembelian
        'transaksi_pembelian_id',
        'pembelian_pcs',
        'harga_pembelian',

        // HPP
        'hpp_per_pcs',

        // Penjualan
        'transaksi_penjualan_id',
        'penjualan_pcs',
        'harga_penjualan',

        // Laba Rugi
        'keuntungan',
        'kerugian',

        'keterangan',
    ];

    protected $casts = [
        'tanggal'         => 'date',
        'stok_awal'       => 'integer',
        'pembelian_pcs'   => 'integer',
        'penjualan_pcs'   => 'integer',
        // FIX: gunakan 'float' bukan 'decimal:2'
        // 'decimal:2' mengembalikan string di PHP, bukan float,
        // sehingga operasi aritmatika dan JSON tidak konsisten
        'harga_awal'      => 'float',
        'harga_pembelian' => 'float',
        'hpp_per_pcs'     => 'float',
        'harga_penjualan' => 'float',
        'keuntungan'      => 'float',
        'kerugian'        => 'float',
    ];

    // FIX: tambahkan $appends agar semua accessor ikut
    // ter-serialize ke JSON saat @json($items) di blade
    // — tanpa ini modal detail akan kosong semua
    protected $appends = [
        'saldo_awal',
        'total_pembelian',
        'persediaan_pcs',
        'total_hpp',
        'total_penjualan',
        'stok_akhir',
        'saldo_akhir',
        'harga_akhir',
    ];

    // ── Relasi ───────────────────────────────────────────────────────────────

    public function transaksiPembelian()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_pembelian_id');
    }

    public function transaksiPenjualan()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_penjualan_id');
    }

    // ── Accessor ─────────────────────────────────────────────────────────────

    /** Saldo Awal = stok_awal × harga_awal */
    public function getSaldoAwalAttribute(): float
    {
        return (float) ($this->stok_awal ?? 0) * (float) ($this->harga_awal ?? 0);
    }

    /** Total Pembelian = pembelian_pcs × harga_pembelian */
    public function getTotalPembelianAttribute(): float
    {
        return (float) ($this->pembelian_pcs ?? 0) * (float) ($this->harga_pembelian ?? 0);
    }

    /** Persediaan Siap Jual (Pcs) = stok_awal + pembelian_pcs */
    public function getPersediaanPcsAttribute(): int
    {
        return (int) ($this->stok_awal ?? 0) + (int) ($this->pembelian_pcs ?? 0);
    }

    /** Total HPP = persediaan_pcs × hpp_per_pcs */
    public function getTotalHppAttribute(): float
    {
        return (float) $this->persediaan_pcs * (float) ($this->hpp_per_pcs ?? 0);
    }

    /** Total Penjualan = penjualan_pcs × harga_penjualan */
    public function getTotalPenjualanAttribute(): float
    {
        return (float) ($this->penjualan_pcs ?? 0) * (float) ($this->harga_penjualan ?? 0);
    }

    /** Stok Akhir = persediaan_pcs − penjualan_pcs (min 0) */
    public function getStokAkhirAttribute(): int
    {
        return max(0, $this->persediaan_pcs - (int) ($this->penjualan_pcs ?? 0));
    }

    /** Saldo Akhir = stok_akhir × hpp_per_pcs */
    public function getSaldoAkhirAttribute(): float
    {
        return (float) $this->stok_akhir * (float) ($this->hpp_per_pcs ?? 0);
    }

    /** Harga Akhir per pcs = hpp_per_pcs */
    public function getHargaAkhirAttribute(): float
    {
        return (float) ($this->hpp_per_pcs ?? 0);
    }

    // ── Scope ────────────────────────────────────────────────────────────────

    public function scopePeriode($query, string $periode)
    {
        return $query->where('periode', $periode);
    }

    public function scopeTanggalAntara($query, string $mulai, string $selesai)
    {
        return $query->whereBetween('tanggal', [$mulai, $selesai]);
    }
}
<?php
namespace App\Services;

use App\Models\Jurnal;
use App\Models\Transaksi;

class JurnalService
{
    public function catat(Transaksi $transaksi): void
    {
        if (!$transaksi->kode_referensi_id) return;

        Jurnal::where('transaksi_id', $transaksi->id)->delete();

        $keterangan   = $transaksi->deskripsi . ' - ' . ($transaksi->anggota ?? '');
        $akunDebetId  = $transaksi->akun_debet_id;
        $akunKreditId = $transaksi->akun_kredit_id;

        // === DEBET ===
        if ($akunDebetId) {
            Jurnal::create([
                'transaksi_id' => $transaksi->id,
                'tanggal'      => $transaksi->tanggal,
                'akun_id'      => $akunDebetId,
                'debet'        => $transaksi->jumlah,
                'kredit'       => 0,
                'keterangan'   => $keterangan,
            ]);
        }

        // === KREDIT ===
        if ($akunKreditId) {
            Jurnal::create([
                'transaksi_id' => $transaksi->id,
                'tanggal'      => $transaksi->tanggal,
                'akun_id'      => $akunKreditId,
                'debet'        => 0,
                'kredit'       => $transaksi->jumlah,
                'keterangan'   => $keterangan,
            ]);
        }
    }

    public function hapus(int $transaksiId): void
    {
        Jurnal::where('transaksi_id', $transaksiId)->delete();
    }
}
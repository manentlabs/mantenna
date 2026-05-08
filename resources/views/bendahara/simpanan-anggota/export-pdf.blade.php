@php
use Illuminate\Support\Str;

$pengaturan = \App\Models\Pengaturan::first();
$user       = auth()->user();
$roleName   = \App\Models\Role::where('id', $user->role_id ?? null)->value('name');

// Logo Base64
$logoFile = ($pengaturan && $pengaturan->logo_koperasi)
    ? public_path($pengaturan->logo_koperasi)
    : null;

$logoBase64 = null;
if ($logoFile && file_exists($logoFile)) {
    $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoFile));
}

// Helper format angka akuntansi
if (!function_exists('formatAkuntansi')) {
    function formatAkuntansi($angka) {
        $val = (float) $angka;
        if ($val < 0) {
            return '(' . number_format(abs($val), 0, ',', '.') . ')';
        }
        return number_format($val, 0, ',', '.');
    }
}

// Komponen saldo akhir
$s_pokok    = $grandTotal['simpanan_pokok']    ?? 0;
$s_wajib    = $grandTotal['simpanan_wajib']    ?? 0;
$s_sukarela = $grandTotal['simpanan_sukarela'] ?? 0;
$s_lainnya  = $grandTotal['simpanan_lainnya']  ?? 0;

// Running saldo
$runningSaldo = 0;
foreach ($jenisSimpanan as $kolom) {
    $runningSaldo += $grandTotal[$kolom] ?? 0;
}
// Saldo awal = total simpanan akhir dikurangi semua transaksi di periode ini
$totalTransaksiPeriode = $transaksi->sum('jumlah');
$saldoAwal = $runningSaldo - $totalTransaksiPeriode;
$runningSaldo = $saldoAwal;

$totalTambah = 0;
$totalKurang = 0;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Rincian Simpanan Anggota</title>
    <style>
        @page { margin: 1cm; size: A4 potrait; }
        body { font-family: 'Arial', sans-serif; font-size: 9px; color: #000; }

        /* KOP */
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo { width: 80px; text-align: center; }
        .kop-logo img { height: 60px; }
        .kop-nama { font-size: 14px; font-weight: bold; text-align: center; text-transform: uppercase; }
        .kop-info { font-size: 8.5px; text-align: center; }
        .kop-line { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 3px; margin: 5px 0 10px; }

        .report-title    { text-align: center; font-size: 11px; font-weight: bold; margin-bottom: 4px; text-transform: uppercase; }
        .report-subtitle { text-align: center; font-size: 9px; margin-bottom: 6px; }

        /* Info anggota & saldo akhir */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-table td { border: none; vertical-align: top; padding: 2px 4px; font-size: 9px; }

        .saldo-box { border: 1px solid #000; }
        .saldo-box-header {
            background: #dee2e6;
            text-align: center;
            font-weight: bold;
            padding: 3px;
            border-bottom: 1px solid #000;
            font-size: 9px;
        }
        .saldo-box-body { padding: 4px 6px; }
        .saldo-row { width: 100%; border-collapse: collapse; }
        .saldo-row td { padding: 2px 4px; font-size: 9px; border: none !important; }
        .saldo-row .border-top { border-top: 1px solid #000 !important; font-weight: bold; }

        /* TABLE UTAMA */
        .main-table { width: 100%; border-collapse: collapse; table-layout: fixed; border: 1.5px solid #000; }
        .main-table thead tr:first-child th {
            background-color: #6c757d;
            color: #fff;
            border: 1px solid #000;
            padding: 5px;
            font-size: 9px;
            text-align: center;
            font-weight: bold;
        }
        .main-table thead tr:nth-child(2) th {
            background-color: #dee2e6;
            color: #000;
            border: 1px solid #000;
            padding: 5px;
            font-size: 9px;
            text-align: center;
            font-weight: bold;
        }
        .main-table td { border: 1px solid #000; padding: 4px 5px; vertical-align: middle; }

        .text-right  { text-align: right; }
        .text-center { text-align: center; }
        .font-bold   { font-weight: bold; }
        .bg-light    { background-color: #f8f9fa; }

        .saldo-awal-row td { background-color: #f8f9fa; font-weight: bold; }

        .total-row td {
            border-top: 3px double #000 !important;
            font-weight: bold;
            padding: 6px;
            background-color: #eee;
        }

        /* Tanda tangan */
        .signature-wrapper { margin-top: 30px; width: 100%; }
        .signature-box { float: right; width: 200px; text-align: center; font-size: 9px; }
        .ttd-space { height: 40px; }
        .clearfix::after { content: ""; clear: both; display: table; }

        tr { page-break-inside: avoid; }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}">
                @endif
            </td>
            <td>
                <div class="kop-nama">{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</div>
                <div class="kop-info">
                    Nomor : {{ $pengaturan->no_badan_hukum ?? '-' }}<br>
                    Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}<br>
                    {{ $pengaturan->alamat_koperasi ?? 'Alamat Belum Diatur' }}<br>
                </div>
            </td>
            <td style="width:80px"></td>
        </tr>
    </table>
    <div class="kop-line"></div>

    {{-- JUDUL --}}
    <div class="report-title">Laporan Rincian Simpanan Anggota</div>
    <div class="report-subtitle">Per Tanggal: {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</div>

    {{-- INFO ANGGOTA & SALDO AKHIR --}}
    <table class="info-table">
        <tr>
            <td width="60%">
                Nama Anggota : <strong>{{ request('nama_anggota') ?? '-' }}</strong>
                @if(request('tanggal_mulai') || request('tanggal_selesai'))
                <br>
                Periode :
                <strong>
                    {{ request('tanggal_mulai') ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d/m/Y') : '-' }}
                    s/d
                    {{ request('tanggal_selesai') ? \Carbon\Carbon::parse(request('tanggal_selesai'))->format('d/m/Y') : '-' }}
                </strong>
                @endif
            </td>
            <td width="40%" style="vertical-align: top;">
                <div class="saldo-box">
                    <div class="saldo-box-body">
                        <table class="saldo-row">
                            @foreach($jenisSimpanan as $kolom)
                            @php
                                $labelSaldo = ucwords(str_replace(['simpanan_', '_'], ['', ' '], $kolom));
                                $nilaiSaldo = $grandTotal[$kolom] ?? 0;
                            @endphp
                            <tr>
                                <td>{{ $labelSaldo }}</td>
                                <td class="text-right">{{ formatAkuntansi($nilaiSaldo) }}</td>
                            </tr>
                            @endforeach
                            <tr>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    {{-- TABEL TRANSAKSI --}}
    <table class="main-table">
        <thead>
            <tr>
                <th width="4%">NO.</th>
                <th width="12%">TANGGAL</th>
                <th width="14%">NO. BUKTI</th>
                <th>URAIAN TRANSAKSI</th>
                <th width="13%">TAMBAH (Rp)</th>
                <th width="13%">KURANG (Rp)</th>
                <th width="14%">SALDO (Rp)</th>
            </tr>
            <tr class="text-center">
                <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th>
            </tr>
        </thead>
        <tbody>
            {{-- Baris saldo awal --}}
            <tr class="saldo-awal-row">
                <td class="text-center">-</td>
                <td class="text-center">-</td>
                <td class="text-center">-</td>
                <td>SALDO AWAL PERIODE</td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right">{{ formatAkuntansi($saldoAwal) }}</td>
            </tr>

            @forelse($transaksi as $index => $item)
            @php
                $jumlah = (float) $item->jumlah;
                $ket    = strtolower($item->akun ?? '');

                // Cek apakah ini transaksi masuk atau keluar
                // Transaksi simpanan: selalu tambah (masuk)
                // Jika ada indikasi penarikan/keluar dari akun, jadikan kurang
                $isKeluar = str_contains($ket, 'tarik') || str_contains($ket, 'keluar') || str_contains($ket, 'ambil');

                $tambah       = $isKeluar ? 0 : $jumlah;
                $kurang       = $isKeluar ? $jumlah : 0;
                $totalTambah += $tambah;
                $totalKurang += $kurang;
                $runningSaldo += ($tambah - $kurang);
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td class="text-center">{{ $item->no_transaksi ?? '-' }}</td>
                <td>{{ $item->akun ?? $item->deskripsi ?? '-' }}</td>
                <td class="text-right">{{ $tambah > 0 ? formatAkuntansi($tambah) : '-' }}</td>
                <td class="text-right">{{ $kurang > 0 ? formatAkuntansi($kurang) : '-' }}</td>
                <td class="text-right">{{ formatAkuntansi($runningSaldo) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada riwayat transaksi pada periode ini</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-center">MUTASI &amp; SALDO AKHIR</td>
                <td class="text-right">{{ formatAkuntansi($totalTambah) }}</td>
                <td class="text-right">{{ formatAkuntansi($totalKurang) }}</td>
                <td class="text-right">{{ formatAkuntansi($runningSaldo) }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>
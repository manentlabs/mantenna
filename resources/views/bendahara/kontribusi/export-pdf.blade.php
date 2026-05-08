{{-- resources/views/bendahara/kontribusi/export-pdf.blade.php --}}
@php
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();

$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi
                ? public_path($pengaturan->logo_koperasi)
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $ext        = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $base64Logo = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($logoKoperasi));
}

$tahunBuku = Carbon::now()->format('Y');
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $label }} - {{ $anggota->nama }}</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Arial', sans-serif; font-size: 11px; line-height: 1.5; color: #000; }

        /* KOP */
        .kop-container { width: 100%; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 10px; }
        .kop-logo      { width: 70px; float: left; }
        .kop-text      { text-align: center; margin-right: 70px; }
        .kop-text h2   { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-text p    { margin: 2px 0; font-size: 9px; }

        /* JUDUL */
        .report-title    { text-align: center; margin: 14px 0 18px; }
        .report-title h3 { margin: 0; font-size: 12px; text-transform: uppercase; text-decoration: underline; }
        .report-title p  { margin: 2px 0; font-weight: bold; font-size: 11px; }

        /* TABEL */
        table    { width: 100%; border-collapse: collapse; margin-top: 4px; }
        td, th   { padding: 4px 6px; vertical-align: middle; }

        thead th {
            background: #2c3e50; color: #fff;
            font-size: 9px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .4px;
            border: 1px solid #2c3e50;
        }
        thead th.tc { text-align: center; }
        thead th.tr { text-align: right; }

        tbody td { font-size: 10px; border-bottom: 1px solid #e5e7eb; }
        tbody tr:nth-child(even) td { background: #f8fafb; }

        .tc   { text-align: center; }
        .tr   { text-align: right; }
        .bold { font-weight: bold; }

        .row-total td {
            background: #2c3e50 !important; color: #fff;
            font-weight: bold; border: none; padding: 6px;
        }

        .footer { margin-top: 18px; font-size: 8.5px; color: #6b7280; text-align: right; }
    </style>
</head>
<body>

{{-- KOP SURAT --}}
<div class="kop-container">
    @if($base64Logo)
        <img src="{{ $base64Logo }}" class="kop-logo" alt="Logo">
    @endif
    <div class="kop-text">
        <h2>{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</h2>
        <p>No. Badan Hukum : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
    <div style="clear:both"></div>
</div>

{{-- JUDUL --}}
<div class="report-title">
    <h3>{{ $label }}</h3>
    <p>{{ strtoupper($pengaturan->nama_koperasi ?? 'KOPERASI') }}</p>
    <p>ATAS NAMA : {{ strtoupper($anggota->nama) }}</p>
    <p>PERIODE {{ $labelPeriode }}</p>
    <p>TAHUN BUKU {{ $tahunBuku }}</p>
</div>

{{-- TABEL --}}
<table>
    <thead>
        <tr>
            <th style="width:5%"  class="tc">No</th>
            <th style="width:12%" class="tc">Tanggal</th>
            <th style="width:15%" class="tc">No. Transaksi</th>
            <th>Keterangan</th>
            <th style="width:20%" class="tr">Jumlah</th>
        </tr>
    </thead>
    <tbody>

        @forelse ($transaksi as $i => $trx)
        <tr>
            <td class="tc">{{ $i + 1 }}</td>
            <td class="tc">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</td>
            <td class="tc">{{ $trx->no_transaksi ?? '-' }}</td>
            <td>{{ $trx->keterangan ?? '-' }}</td>
            <td class="tr bold">Rp. {{ number_format($trx->jumlah, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="tc" style="padding:14px; color:#9ca3af">
                Tidak ada transaksi pada periode ini.
            </td>
        </tr>
        @endforelse

        {{-- Total --}}
        <tr class="row-total">
            <td colspan="4" class="tc">TOTAL KONTRIBUSI</td>
            <td class="tr">Rp. {{ number_format($grandTotal, 0, ',', '.') }}</td>
        </tr>

    </tbody>
</table>

<div class="footer">
    Dicetak pada: {{ Carbon::now()->isoFormat('D MMMM Y, HH:mm') }}
</div>

</body>
</html>
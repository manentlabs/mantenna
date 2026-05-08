@php
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();
$judulUnit  = $unit ? strtoupper($unit) : 'GABUNGAN';

$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi
                ? public_path($pengaturan->logo_koperasi)
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type       = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $fileData   = file_get_contents($logoKoperasi);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($fileData);
}

$badgeColor = fn(string $status) => match($status) {
    'Sangat Baik' => '#198754',
    'Baik'        => '#0d6efd',
    'Efisien'     => '#0d6efd',
    'Cukup'       => '#fd7e14',
    'Perlu Perhatian' => '#dc3545',
    'Merugi'      => '#dc3545',
    default       => '#6c757d',
};
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Analisa Kinerja Keuangan - {{ $judulUnit }}</title>
    <style>
        @page { margin: 1.5cm; }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.6;
            color: #000;
        }

        /* ── KOP ── */
        .kop-container {
            width: 100%;
            border-bottom: 2.5px solid #000;
            padding-bottom: 8px;
            margin-bottom: 10px;
            overflow: hidden;
        }
        .kop-logo { width: 60px; float: left; margin-right: 10px; }
        .kop-text { text-align: center; }
        .kop-text h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
        .kop-text p  { margin: 1px 0; font-size: 9px; }

        /* ── JUDUL ── */
        .report-title { text-align: center; margin: 10px 0 14px; }
        .report-title h3 { margin: 0; font-size: 12px; text-transform: uppercase; font-weight: bold; }
        .report-title p  { margin: 2px 0; font-size: 10px; }

        /* ── SECTION HEADER ── */
        .section-header {
            background: #f2f2f2;
            font-weight: bold;
            font-size: 11px;
            padding: 5px 6px;
            margin-top: 14px;
            margin-bottom: 4px;
            border-left: 3px solid #333;
        }
        .section-desc {
            font-size: 9px;
            color: #555;
            margin-bottom: 6px;
            padding-left: 2px;
        }

        /* ── TABEL ── */
        table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }

        th {
            font-size: 10px;
            font-weight: bold;
            background: #e8e8e8;
            padding: 4px 5px;
            border-top: 1px solid #999;
            border-bottom: 1px solid #999;
        }
        th.right  { text-align: right; }
        th.center { text-align: center; }

        td { padding: 3px 5px; border-bottom: 0.5px solid #e0e0e0; font-size: 10px; vertical-align: middle; }

        .col-rasio  { width: 28%; font-weight: bold; }
        .col-rumus  { width: 32%; color: #555; font-size: 9px; }
        .col-nilai  { width: 15%; text-align: right; font-weight: bold; }
        .col-status { width: 13%; text-align: center; }
        .col-acuan  { width: 12%; text-align: center; color: #555; font-size: 9px; }

        /* Badge status */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
        }

        /* ── Tabel posisi keuangan ── */
        .tbl-posisi td { padding: 3px 6px; }
        .tbl-posisi td:first-child { padding-left: 14px; }
        .tbl-posisi td:last-child  { text-align: right; font-weight: bold; }
        .tbl-posisi tr:last-child td { border-bottom: 1.5px solid #000; }

        .text-success { color: #198754; }
        .text-danger  { color: #dc3545; }
    </style>
</head>
<body>

{{-- ── KOP ── --}}
<div class="kop-container">
    @if($base64Logo)
        <img src="{{ $base64Logo }}" class="kop-logo">
    @endif
    <div class="kop-text">
        <h2>{{ strtoupper($pengaturan->nama_koperasi ?? 'KOPERASI') }}</h2>
        <p>No. Badan Hukum : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
    <div style="clear:both;"></div>
</div>

{{-- ── JUDUL ── --}}
<div class="report-title">
    <h3>Analisa Kinerja Keuangan</h3>
    <p>PERIODE {{ strtoupper($labelBerjalan) }}</p>
</div>

{{-- ── RINGKASAN POSISI KEUANGAN ── --}}
<div class="section-header">Ringkasan Posisi Keuangan</div>
<table class="tbl-posisi">
    <tbody>
        @foreach($data['posisi'] as $pos)
        <tr>
            <td style="width:60%">{{ $pos['label'] }}</td>
            <td class="{{ isset($pos['shu']) ? ($pos['shu'] >= 0 ? 'text-success' : 'text-danger') : '' }}">
                {{ $pos['nilai'] }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- ── RASIO KEUANGAN ── --}}
@foreach($data['rasio'] as $kelompok)
<div class="section-header">{{ $kelompok['kelompok'] }}</div>
<div class="section-desc">{{ $kelompok['deskripsi'] }}</div>
<table>
    <thead>
        <tr>
            <th class="col-rasio">Rasio</th>
            <th class="col-rumus">Rumus</th>
            <th class="col-nilai right">Nilai</th>
            <th class="col-status center">Status</th>
            <th class="col-acuan center">Acuan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kelompok['items'] as $item)
        <tr>
            <td class="col-rasio">{{ $item['nama'] }}</td>
            <td class="col-rumus">{{ $item['rumus'] }}</td>
            <td class="col-nilai">{{ $item['nilai'] !== null ? $item['format'] : '-' }}</td>
            <td class="col-status">
                @if($item['nilai'] !== null)
                    <span class="badge" style="background-color: {{ $badgeColor($item['status']) }};">
                        {{ $item['status'] }}
                    </span>
                @else
                    -
                @endif
            </td>
            <td class="col-acuan">{{ $item['acuan'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endforeach

{{-- ── CATATAN ── --}}
<div style="margin-top: 16px; padding: 6px 10px; background: #f0f7ff; border-left: 3px solid #0d6efd; font-size: 9px; color: #444;">
    <strong>Catatan:</strong> Analisa rasio keuangan dihitung otomatis berdasarkan data transaksi pada periode yang dipilih.
    Nilai acuan mengacu pada standar umum koperasi. Konsultasikan hasil analisa dengan pengurus atau auditor untuk interpretasi lebih lanjut.
</div>

</body>
</html>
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

$cols = [
    'sp_pokok' => 'Sp. Pokok',
    'sp_wajib' => 'Sp. Wajib',
    'shu'      => 'SHU',
    'cadangan' => 'Cadangan',
    'ekuitas'  => 'Ekuitas Lain',
];
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Perubahan Modal - {{ $judulUnit }} - {{ $tahunBuku }}</title>
    <style>
        @page { margin: 1.2cm; size: A4 portrait; }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #000;
        }

        /* KOP */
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

        /* JUDUL */
        .report-title { text-align: center; margin: 10px 0 14px; }
        .report-title h3 { margin: 0; font-size: 12px; text-transform: uppercase; font-weight: bold; }
        .report-title p  { margin: 2px 0; font-size: 10px; }

        /* TABEL */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4px 6px; vertical-align: middle; }

        thead tr th {
            font-size: 10px;
            font-weight: bold;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            text-align: right;
        }
        thead tr th:first-child { text-align: left; }

        .col-label { width: 28%; text-align: left; }
        .col-val   { text-align: right; }

        /* Saldo Awal */
        .row-saldo-awal td { border-bottom: 1px solid #888; }

        /* Sub header perubahan */
        .row-subhead td {
            font-weight: bold;
            padding-top: 10px;
            padding-bottom: 3px;
        }

        /* Baris item */
        .row-item td { border-bottom: 0.5px solid #ddd; }

        /* Saldo Akhir */
        .row-saldo-akhir td {
            font-weight: bold;
            border-top: 1.5px solid #000;
            border-bottom: 3px double #000;
        }

        .text-danger { color: #c0392b; }
    </style>
</head>
<body>

{{-- KOP --}}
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

{{-- JUDUL --}}
<div class="report-title">
    <h3>Laporan Perubahan Ekuitas</h3>
</div>

{{-- TABEL --}}
<table>
    <thead>
        <tr>
            <th class="col-label">Uraian</th>
            @foreach($cols as $label)
            <th class="col-val">{{ $label }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>

        {{-- Saldo Awal --}}
        <tr class="row-saldo-awal">
            <td class="col-label">Saldo Awal</td>
            @foreach(array_keys($cols) as $col)
            <td class="col-val">{{ number_format($data['saldoAwal'][$col], 0, ',', '.') }}</td>
            @endforeach
        </tr>

        {{-- Sub header --}}
        <tr class="row-subhead">
            <td colspan="{{ count($cols) + 1 }}">Perubahan ekuitas di Tahun Buku {{ $tahunBuku }}:</td>
        </tr>

        {{-- Baris perubahan --}}
        @foreach($data['perubahan'] as $item)
        <tr class="row-item">
            <td class="col-label" style="padding-left: 16px;">{{ $item['label'] }}</td>
            @foreach(array_keys($cols) as $col)
            <td class="col-val {{ $item[$col] < 0 ? 'text-danger' : '' }}">
                {{ number_format($item[$col], 0, ',', '.') }}
            </td>
            @endforeach
        </tr>
        @endforeach

        {{-- Saldo Akhir --}}
        <tr class="row-saldo-akhir">
            <td class="col-label">Saldo Akhir</td>
            @foreach(array_keys($cols) as $col)
            <td class="col-val {{ $data['saldoAkhir'][$col] < 0 ? 'text-danger' : '' }}">
                {{ number_format($data['saldoAkhir'][$col], 0, ',', '.') }}
            </td>
            @endforeach
        </tr>

    </tbody>
</table>

</body>
</html>
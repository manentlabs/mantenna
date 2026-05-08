@php
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();

// Ambil Logo
$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi 
                ? public_path($pengaturan->logo_koperasi) 
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $data = file_get_contents($logoKoperasi);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
}
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        /* ===== KOP ===== */
        .kop-container { width: 100%; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 10px; }
        .kop-logo { width: 70px; float: left; }
        .kop-text { text-align: center; margin-right: 70px; }
        .kop-text h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-text p { margin: 2px 0; font-size: 9px; }

        /* ===== JUDUL LAPORAN ===== */
        .report-title { text-align: center; margin-top: 15px; margin-bottom: 20px; }
        .report-title h3 { margin: 0; font-size: 12px; text-transform: uppercase; text-decoration: underline; }
        .report-title p { margin: 2px 0; font-weight: bold; }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead { display: table-header-group; }
        tbody { display: table-row-group; }
        tfoot { display: table-footer-group; }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }
        thead tr:first-child th {
            background: #6c757d;
            color: #fff;
            text-align: center;
            font-weight: bold;
        }
        thead tr:nth-child(2) th {
            background: #dee2e6;
            color: #000;
            text-align: center;
            font-weight: bold;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .total-row { background: #f1f3f5; font-weight: bold; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>

<!-- ===== KOP ===== -->
<div class="kop-container">
    @if($base64Logo)
        <img src="{{ $base64Logo }}" class="kop-logo">
    @endif
    <div class="kop-text">
        <h2>{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</h2>
        <p>Nomor : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
    <div style="clear: both;"></div>
</div>

<!-- ===== JUDUL ===== -->
<div class="report-title">
    <h3>DATA TRANSAKSI</h3>
    <p>Bulan: {{ Carbon::now()->isoFormat('MMMM YYYY') }}</p>
</div>

@php
    $total = 0;
@endphp

<!-- ===== TABLE ===== -->
<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="8%">Tanggal</th>
            <th width="8%">No Bkt</th>
            <th width="18%">Kode Transaksi</th>
            <th width="18%">Uraian Transaksi</th>
            <th width="15%">Nama Akun</th>
            <th width="18%">Nama Anggota</th>
            <th width="10%">Jumlah (Rp)</th>
        </tr>
        <tr>
            <th>1</th>
            <th>2</th>
            <th>3</th>
            <th>4</th>
            <th>5</th>
            <th>6</th>
            <th>7</th>
            <th>8</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transaksi as $index => $item)
        @php
            $total += $item->jumlah;
        @endphp
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td class="center">{{ Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
            <td>{{ $item->no_transaksi }}</td>
            <td>{{ $item->label }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>{{ $item->akun }}</td>
            <td>{{ $item->anggota ?? '-' }}</td>
            <td class="right">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="center">Data transaksi tidak tersedia</td>
        </tr>
        @endforelse
        <tr class="total-row">
            <td colspan="7" class="right">TOTAL:</td>
            <td class="right">{{ number_format($total, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

</body>
</html>
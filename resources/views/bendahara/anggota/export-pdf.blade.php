@php
    use Carbon\Carbon;

    $pengaturan = \App\Models\Pengaturan::first();

    // Logo Base64
    $logoFile = ($pengaturan && $pengaturan->logo_koperasi)
        ? public_path($pengaturan->logo_koperasi)
        : null;

    $logoBase64 = null;
    if ($logoFile && file_exists($logoFile)) {
        $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoFile));
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Anggota Koperasi</title>
    <style>
        @page { margin: 1cm; size: A4 portrait; }
        body { font-family: 'Arial', sans-serif; font-size: 9px; color: #000; }

        /* ===== KOP SURAT ===== */
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo  { width: 80px; text-align: center; }
        .kop-logo img { height: 60px; }
        .kop-nama  { font-size: 14px; font-weight: bold; text-align: center; text-transform: uppercase; }
        .kop-info  { font-size: 8.5px; text-align: center; }
        .kop-line  { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 3px; margin: 5px 0 10px; }

        /* ===== JUDUL ===== */
        .report-title    { text-align: center; font-size: 11px; font-weight: bold; margin-bottom: 4px; text-transform: uppercase; }
        .report-subtitle { text-align: center; font-size: 9px; margin-bottom: 10px; }

        /* ===== TABLE ===== */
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
        .wrap-text   { white-space: pre-wrap; }

        .total-row td {
            border-top: 3px double #000 !important;
            font-weight: bold;
            padding: 6px;
            background-color: #eee;
        }

        tr { page-break-inside: avoid; }
    </style>
</head>
<body>

{{-- ===== KOP SURAT ===== --}}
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

{{-- ===== JUDUL ===== --}}
<div class="report-title">Data Anggota Koperasi</div>

{{-- ===== TABEL DATA ===== --}}
<table class="main-table">
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="12%">No Anggota</th>
            <th width="16%">Nama</th>
            <th width="22%">Alamat</th>
            <th width="9%">Desa</th>
            <th width="9%">Kecamatan</th>
            <th width="10%">Tgl Masuk</th>
            <th width="10%">Tgl Keluar</th>
            <th width="8%">No HP</th>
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
            <th>9</th>
        </tr>
    </thead>
    <tbody>
        @forelse($anggota as $index => $item)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">{{ $item->no_anggota }}</td>
            <td>{{ $item->nama }}</td>
            <td class="wrap-text">{{ $item->alamat }}</td>
            <td>{{ $item->desa ?? '-' }}</td>
            <td>{{ $item->kecamatan ?? '-' }}</td>
            <td class="text-center">
                {{ $item->tanggal_gabung ? Carbon::parse($item->tanggal_gabung)->format('d-m-Y') : '-' }}
            </td>
            <td class="text-center">
                {{ $item->tanggal_keluar ? Carbon::parse($item->tanggal_keluar)->format('d-m-Y') : '-' }}
            </td>
            <td>{{ $item->no_hp ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center">Data anggota tidak tersedia</td>
        </tr>
        @endforelse
    </tbody>
    @if(count($anggota) > 0)
    <tfoot>
        <tr class="total-row">
            <td colspan="8" class="text-center">TOTAL ANGGOTA</td>
            <td class="text-center">{{ count($anggota) }} orang</td>
        </tr>
    </tfoot>
    @endif
</table>

</body>
</html>
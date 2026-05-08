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
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Catatan Atas Laporan Keuangan - {{ $judulUnit }}</title>
    <style>
        @page { margin: 1.5cm; }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.6;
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

        th {
            font-size: 11px;
            font-weight: bold;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            padding: 4px 5px;
        }
        th.right { text-align: right; }
        th.center { text-align: center; }

        td { padding: 2px 5px; vertical-align: bottom; }

        .col-no     { width: 4%; }
        .col-label  { width: 57%; }
        .col-rp     { width: 5%; text-align: center; color: #555; font-size: 10px; }
        .col-val    { width: 34%; text-align: right; }

        /* Baris judul per nomor */
        .row-judul td {
            font-weight: bold;
            padding-top: 10px;
            padding-bottom: 2px;
            border-top: 1px solid #ccc;
        }

        /* Baris biasa */
        .row-item td { border-bottom: 0.3px solid #eee; }

        /* Jumlah */
        .row-jumlah td {
            font-weight: bold;
            border-top: 0.5px solid #888;
            border-bottom: 0.5px solid #888;
        }

        /* Saldo akhir */
        .row-saldo-akhir td {
            font-weight: bold;
            border-bottom: 2px solid #000;
        }

        /* Gap antar blok */
        .row-gap td { height: 8px; }

        .text-danger { color: #c0392b; }
        .indent { padding-left: 14px; }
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
    <h3>Catatan Atas Laporan Keuangan</h3>
    <p>Tahun Buku {{ $tahunBuku }}</p>
</div>

{{-- TABEL --}}
<table>
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th class="col-label">Uraian</th>
            <th class="col-rp center"></th>
            <th class="col-val right">Jumlah</th>
        </tr>
    </thead>
    <tbody>

        @foreach($catatan as $cat)

            {{-- Nomor & Judul --}}
            <tr class="row-judul">
                <td class="col-no">{{ $cat['nomor'] }}</td>
                <td colspan="3">{{ $cat['judul'] }}</td>
            </tr>

            @foreach($cat['blok'] as $blok)

                {{-- Saldo Awal --}}
                <tr class="row-item">
                    <td></td>
                    <td class="indent">{{ $blok['labelSaldoAwal'] }}</td>
                    <td class="col-rp">Rp</td>
                    <td class="col-val">{{ number_format($blok['saldoAwal'], 0, ',', '.') }}</td>
                </tr>

                {{-- Penambahan --}}
                <tr class="row-item">
                    <td></td>
                    <td class="indent">{{ $blok['labelPenambahan'] }}</td>
                    <td class="col-rp">Rp</td>
                    <td class="col-val {{ $blok['penambahan'] < 0 ? 'text-danger' : '' }}">
                        {{ $blok['penambahan'] == 0 ? '-   ' : number_format($blok['penambahan'], 0, ',', '.') }}
                    </td>
                </tr>

                {{-- Jumlah --}}
                <tr class="row-jumlah">
                    <td></td>
                    <td class="indent">Jumlah</td>
                    <td class="col-rp">Rp</td>
                    <td class="col-val">{{ number_format($blok['jumlah'], 0, ',', '.') }}</td>
                </tr>

                {{-- Pengurangan --}}
                <tr class="row-item">
                    <td></td>
                    <td class="indent">{{ $blok['labelPengurangan'] }}</td>
                    <td class="col-rp">Rp</td>
                    <td class="col-val {{ $blok['pengurangan'] < 0 ? 'text-danger' : '' }}">
                        {{ $blok['pengurangan'] == 0 ? '-   ' : number_format($blok['pengurangan'], 0, ',', '.') }}
                    </td>
                </tr>

                {{-- Saldo Akhir --}}
                <tr class="row-saldo-akhir">
                    <td></td>
                    <td class="indent">{{ $blok['labelSaldoAkhir'] }}</td>
                    <td class="col-rp">Rp</td>
                    <td class="col-val {{ $blok['saldoAkhir'] < 0 ? 'text-danger' : '' }}">
                        @if($blok['saldoAkhir'] < 0)
                            ({{ number_format(abs($blok['saldoAkhir']), 0, ',', '.') }})
                        @else
                            {{ number_format($blok['saldoAkhir'], 0, ',', '.') }}
                        @endif
                    </td>
                </tr>

                <tr class="row-gap"><td colspan="4"></td></tr>

            @endforeach

        @endforeach

    </tbody>
</table>

</body>
</html>
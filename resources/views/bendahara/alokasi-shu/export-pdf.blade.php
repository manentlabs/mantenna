@php
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();
$tahunBuku  = Carbon::parse($querySampai ?? now())->format('Y');

$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi
                ? public_path($pengaturan->logo_koperasi) : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type       = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $dataImg    = file_get_contents($logoKoperasi);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($dataImg);
}
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Alokasi SHU {{ $tahunBuku }}</title>
    <style>
        @page { margin: 1.5cm 1cm; }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #000;
        }

        /* KOP */
        .kop-container {
            width: 100%;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
            margin-bottom: 12px;
            overflow: hidden;
        }
        .kop-logo { width: 65px; float: left; }
        .kop-text { text-align: center; margin-right: 65px; }
        .kop-text h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
        .kop-text p  { margin: 1px 0; font-size: 9px; }

        /* JUDUL */
        .report-title { text-align: center; margin: 10px 0 16px; }
        .report-title h3 {
            margin: 0 0 4px;
            font-size: 12px;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .report-title p { margin: 2px 0; font-size: 11px; font-weight: bold; }

        /* TABEL */
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th {
            font-weight: bold;
            text-align: center;
            padding: 5px 6px;
            border: 1px solid #999;
            font-size: 10px;
        }
        td { padding: 4px 6px; border: 1px solid #ccc; font-size: 10px; }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .bold        { font-weight: bold; }

        .row-total {
            font-weight: bold;
            border-top: 2px solid #555;
        }
        .row-total td { border-color: #999; }

        .section-anggota {
            font-size: 11px;
            font-weight: normal;
            margin: 4px 0 6px;
        }
        table.tbl-anggota {
            width: 100%;
            border-collapse: collapse;
        }
        table.tbl-anggota td {
            padding: 3px 8px;
            border: none;
            font-size: 11px;
        }
        table.tbl-anggota .col-no  { width: 5%; }
        table.tbl-anggota .col-ket { width: 30%; padding-left: 30px; }
        table.tbl-anggota .col-pct { width: 12%; text-align: center; }
        table.tbl-anggota .col-rp  { width: 4%;  text-align: center; }
        table.tbl-anggota .col-val { width: 20%; text-align: right; }
        table.tbl-anggota .col-jml { width: 18%; text-align: right; }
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
    Alokasi SHU Tahun Buku {{ $tahunBuku }}
</div>

{{-- TABEL ALOKASI SHU --}}
<table>
    <thead>
        <tr>
            <th width="6%">NO.</th>
            <th width="34%">Keterangan</th>
            <th width="12%">Persentase</th>
            <th width="4%"></th>
            <th width="22%">PHU</th>
            <th width="4%"></th>
            <th width="18%">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $i => $item)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $item['keterangan'] }}</td>
            <td class="text-center">{{ number_format($item['persentase'], 0, ',', '.') }}%</td>
            <td class="text-center">Rp</td>
            <td class="text-right">{{ number_format($shu, 2, ',', '.') }}</td>
            <td class="text-center">Rp</td>
            <td class="text-right">{{ number_format($item['jumlah'], 2, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr class="row-total">
            <td colspan="2" class="bold">TOTAL AKTIVA</td>
            <td class="text-center bold">{{ number_format($totalPersentase, 0, ',', '.') }}%</td>
            <td class="text-center">Rp</td>
            <td class="text-right bold">{{ number_format($shu, 2, ',', '.') }}</td>
            <td class="text-center">Rp</td>
            <td class="text-right bold">{{ number_format($totalJumlah, 2, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

{{-- ── ALOKASI SHU ANGGOTA ──────────────────────────────────── --}}
@if($shuAnggota > 0 && count($alokasiJasa) > 0)
<p class="section-anggota">Alokasi SHU Anggota</p>
<table class="tbl-anggota">
    <tbody>
        @foreach($alokasiJasa as $item)
        <tr>
            <td class="col-no"></td>
            <td class="col-ket">{{ $item['keterangan'] }}</td>
            <td class="col-pct">{{ number_format($item['persentase'], 0, ',', '.') }}%</td>
            <td class="col-rp">Rp</td>
            <td class="col-val">{{ number_format($shuAnggota, 0, ',', '.') }}</td>
            <td class="col-rp">Rp</td>
            <td class="col-jml">{{ number_format($item['jumlah'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

</body>
</html>
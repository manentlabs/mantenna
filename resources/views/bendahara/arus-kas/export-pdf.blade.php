@php
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();
$tahunBuku  = Carbon::parse($querySampai ?? now())->format('Y');
$judulUnit  = $unit ? strtoupper($unit) : 'GABUNGAN';

$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi
                ? public_path($pengaturan->logo_koperasi)
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type       = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $data       = file_get_contents($logoKoperasi);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
}

$kenaikanKas = $totalOperasi + $totalInvestasi + $totalPendanaan;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Arus Kas - {{ $judulUnit }} - {{ $tahunBuku }}</title>
    <style>
        @page { margin: 1.5cm 1.5cm 1.5cm 1.5cm; }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.5;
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
        .kop-logo { width: 65px; float: left; margin-right: 10px; }
        .kop-text { text-align: center; }
        .kop-text h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
        .kop-text p  { margin: 1px 0; font-size: 9px; }

        /* ── JUDUL ── */
        .report-title { text-align: center; margin: 10px 0 14px; }
        .report-title h3 {
            margin: 0;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .report-title p { margin: 2px 0; font-size: 10px; }

        /* ── TABEL UTAMA ── */
        table { width: 100%; border-collapse: collapse; }

        .col-label    { width: 55%; }
        .col-rp       { width: 5%;  text-align: center; font-size: 10px; color: #555; }
        .col-value    { width: 22%; text-align: right; }
        .col-total    { width: 18%; text-align: right; }

        td { padding: 2px 4px; vertical-align: bottom; }

        /* ── Header seksi (Arus Kas dari …) ── */
        .section-head td {
            font-weight: bold;
            font-size: 11px;
            padding: 6px 4px 3px;
            border-bottom: 1px solid #aaa;
        }

        /* ── Baris item biasa ── */
        .row-item td { border-bottom: 0.5px solid #ddd; }
        .indent-1 { padding-left: 16px; }

        /* ── Baris total per seksi ── */
        .row-total td {
            font-weight: bold;
            padding: 4px 4px;
            border-top: 1px solid #000;
            border-bottom: 2px solid #000;
        }

        /* ── Baris kosong jeda antar seksi ── */
        .row-gap { height: 10px; }

        /* ── Kenaikan kas bersih ── */
        .row-kenaikan td {
            font-weight: bold;
            padding: 5px 4px;
            border-top: 1px solid #555;
        }

        /* ── Saldo kas awal & akhir ── */
        .row-kas td { padding: 4px 4px; }
        .row-kas-akhir td {
            font-weight: bold;
            border-bottom: 3px double #000;
        }

        .text-right  { text-align: right; }
        .text-danger { color: #c0392b; }
        .bold        { font-weight: bold; }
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
    <h3>LAPORAN ARUS KAS</h3>
</div>

{{-- ── ISI LAPORAN ── --}}
<table>
    <col class="col-label">
    <col class="col-rp">
    <col class="col-value">
    <col class="col-total">

    {{-- ===== A. AKTIVITAS OPERASI ===== --}}
    <tr class="section-head">
        <td colspan="4">Arus Kas dari <span style="font-weight:bold;">Aktivitas Operasi</span></td>
    </tr>

    {{-- Baris-baris penyesuaian (aset lancar & kewajiban lancar) --}}
    @foreach($penyesuaian as $item)
    <tr class="row-item">
        <td class="indent-1">{{ $item['nama'] }}</td>
        <td class="col-rp">Rp</td>
        <td class="col-value {{ $item['nilai'] < 0 ? 'text-danger' : '' }}">
            {{ number_format($item['nilai'], 0, ',', '.') }}
        </td>
        <td></td>
    </tr>
    @endforeach

    {{-- SHU --}}
    <tr class="row-item">
        <td class="indent-1">Sisa Hasil Usaha Periode Berjalan</td>
        <td class="col-rp">Rp</td>
        <td class="col-value {{ $shu < 0 ? 'text-danger' : '' }}">
            {{ number_format($shu, 0, ',', '.') }}
        </td>
        <td></td>
    </tr>

    <tr class="row-total">
        <td colspan="3"><strong>Jumlah Arus Kas Operasi</strong></td>
        <td class="col-total {{ $totalOperasi < 0 ? 'text-danger' : '' }}">
            {{ number_format($totalOperasi, 0, ',', '.') }}
        </td>
    </tr>
    <tr class="row-gap"><td colspan="4"></td></tr>

    {{-- ===== B. AKTIVITAS INVESTASI ===== --}}
    @if(count($investasi) > 0)
    <tr class="section-head">
        <td colspan="4">Arus Kas dari <span style="font-weight:bold;">Aktivitas Investasi</span></td>
    </tr>
    @foreach($investasi as $item)
    <tr class="row-item">
        <td class="indent-1">{{ $item['nama'] }}</td>
        <td class="col-rp">Rp</td>
        <td class="col-value {{ $item['nilai'] < 0 ? 'text-danger' : '' }}">
            {{ number_format($item['nilai'], 0, ',', '.') }}
        </td>
        <td></td>
    </tr>
    @endforeach
    <tr class="row-total">
        <td colspan="3"><strong>Jumlah Arus Kas Investasi</strong></td>
        <td class="col-total {{ $totalInvestasi < 0 ? 'text-danger' : '' }}">
            {{ number_format($totalInvestasi, 0, ',', '.') }}
        </td>
    </tr>
    <tr class="row-gap"><td colspan="4"></td></tr>
    @endif

    {{-- ===== C. AKTIVITAS PENDANAAN ===== --}}
    @if(count($pendanaan) > 0)
    <tr class="section-head">
        <td colspan="4">Arus Kas dari <span style="font-weight:bold;">Aktivitas Pendanaan</span></td>
    </tr>
    @foreach($pendanaan as $item)
    <tr class="row-item">
        <td class="indent-1">{{ $item['nama'] }}</td>
        <td class="col-rp">Rp</td>
        <td class="col-value {{ $item['nilai'] < 0 ? 'text-danger' : '' }}">
            {{ number_format($item['nilai'], 0, ',', '.') }}
        </td>
        <td></td>
    </tr>
    @endforeach
    <tr class="row-total">
        <td colspan="3"><strong>Jumlah Arus Kas Pendanaan</strong></td>
        <td class="col-total {{ $totalPendanaan < 0 ? 'text-danger' : '' }}">
            {{ number_format($totalPendanaan, 0, ',', '.') }}
        </td>
    </tr>
    <tr class="row-gap"><td colspan="4"></td></tr>
    @endif

    {{-- ===== KENAIKAN / PENURUNAN KAS BERSIH ===== --}}
    <tr class="row-kenaikan">
        <td colspan="3"><strong>KENAIKAN (PENURUNAN) KAS BERSIH</strong></td>
        <td class="col-total {{ $kenaikanKas < 0 ? 'text-danger' : '' }}">
            <strong>{{ number_format($kenaikanKas, 0, ',', '.') }}</strong>
        </td>
    </tr>

    {{-- ===== SALDO KAS ===== --}}
    <tr class="row-kas">
        <td>Saldo Kas Awal Periode</td>
        <td class="col-rp">Rp</td>
        <td></td>
        <td class="col-total">{{ number_format($kasAwal, 0, ',', '.') }}</td>
    </tr>
    <tr class="row-kas row-kas-akhir">
        <td><strong>SALDO KAS AKHIR PERIODE</strong></td>
        <td></td>
        <td></td>
        <td class="col-total {{ $kasAkhir < 0 ? 'text-danger' : '' }}">
            {{ number_format($kasAkhir, 0, ',', '.') }}
        </td>
    </tr>

</table>

</body>
</html>
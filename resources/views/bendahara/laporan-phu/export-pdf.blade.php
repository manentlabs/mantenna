@php
use Illuminate\Support\Str;
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();
$tahunBuku  = Carbon::parse($sampai ?? now())->format('Y');

// Logo
$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi 
                ? public_path($pengaturan->logo_koperasi) 
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $data = file_get_contents($logoKoperasi);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
}

$tahunBuku  = Carbon::parse($querySampai)->format('Y');
$judulUnit  = $unit ? strtoupper($unit) : '';
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan PHU - {{ $judulUnit }} - {{ $tahunBuku }}</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Arial', sans-serif; font-size: 11px; line-height: 1.4; color: #000; }

        .kop-container { width: 100%; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 10px; }
        .kop-logo { width: 70px; float: left; }
        .kop-text { text-align: center; margin-right: 70px; }
        .kop-text h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-text p { margin: 2px 0; font-size: 9px; }

        .report-title { text-align: center; margin-top: 15px; margin-bottom: 20px; }
        .report-title h3 { margin: 0; font-size: 12px; text-transform: uppercase; text-decoration: underline; }
        .report-title p { margin: 2px 0; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        td { padding: 2px 5px; vertical-align: bottom; }
        .label-cell { width: 55%; }
        .currency-symbol { width: 5%; text-align: left; }
        .value-cell { width: 25%; text-align: right; }
        .total-cell { width: 15%; text-align: right; font-weight: bold; }

        .indent { padding-left: 30px; }
        .bold { font-weight: bold; }
        .underline { border-bottom: 1px solid #000; }
        .double-underline { border-bottom: 3px double #000; }
        .section-gap { height: 12px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

{{-- KOP --}}
<div class="kop-container">
    @if($base64Logo)
        <img src="{{ $base64Logo }}" class="kop-logo">
    @endif
    <div class="kop-text">
        <h2>{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</h2>
        <p>No. Badan Hukum : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
    <div style="clear: both;"></div>
</div>

{{-- JUDUL --}}
<div class="report-title">
    <h3>LAPORAN PERHITUNGAN HASIL USAHA</h3>
    <p>{{ strtoupper($pengaturan->nama_koperasi ?? 'KOPERASI') }}  <br>
	   {{ $judulUnit }}</p>
    <p>PERIODE {{ $labelBerjalan }}</p>
    <p>TAHUN BUKU {{ $tahunBuku }}</p>
</div>

{{-- ISI LAPORAN --}}
<table>
    {{-- PENDAPATAN --}}
    @if(count($berjalan['pendapatan']) > 0)
    <tr>
        <td colspan="4" class="bold">PENDAPATAN</td>
    </tr>
    @foreach($berjalan['pendapatan'] as $item)
    <tr>
        <td class="indent">{{ $item['nama_akun'] }}</td>
        <td class="currency-symbol">Rp.</td>
        <td class="value-cell">{{ number_format($item['total'], 2, ',', '.') }}</td>
        <td></td>
    </tr>
    @endforeach
    <tr>
        <td colspan="3"></td>
        <td class="total-cell underline">Rp. {{ number_format($berjalan['totalPendapatan'], 2, ',', '.') }}</td>
    </tr>
    <tr class="section-gap"><td colspan="4"></td></tr>
    @endif

    {{-- BEBAN --}}
    @if(count($berjalan['beban']) > 0)
    <tr>
        <td colspan="4" class="bold">PENGELUARAN</td>
    </tr>
    @foreach($berjalan['beban'] as $item)
    <tr>
        <td class="indent">{{ $item['nama_akun'] }}</td>
        <td class="currency-symbol">Rp.</td>
        <td class="value-cell">{{ number_format($item['total'], 2, ',', '.') }}</td>
        <td></td>
    </tr>
    @endforeach
    <tr>
        <td class="indent bold underline">Total Biaya</td>
        <td class="currency-symbol underline">Rp.</td>
        <td class="value-cell underline">{{ number_format($berjalan['totalBeban'], 2, ',', '.') }}</td>
        <td class="text-right bold">( - )</td>
    </tr>
    <tr class="section-gap"><td colspan="4"></td></tr>
    @endif

    {{-- SISA HASIL USAHA --}}
    <tr>
        <td class="bold">SISA HASIL USAHA</td>
        <td colspan="2"></td>
        <td class="total-cell double-underline">Rp. {{ number_format($berjalan['sisaHasilUsaha'], 2, ',', '.') }}</td>
    </tr>
</table>

</body>
</html>
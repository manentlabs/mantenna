@php
use Carbon\Carbon;
$pengaturan = \App\Models\Pengaturan::first();
$tRencana   = $data['tahunRencanaBefore'];
$tRealisasi = $data['tahunRealisasi'];
$tNext      = $data['tahunRencanaNext'];

$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi ? public_path($pengaturan->logo_koperasi) : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode(file_get_contents($logoKoperasi));
}
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Rencana Realisasi Anggaran {{ $tRealisasi }}</title>
<style>
    @page { margin: 1.2cm 1.5cm; size: A4 potrait; }
    * { box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 9px; color: #000; line-height: 1.4; }

    /* KOP */
    .kop-inner { display: table; width: 100%; }
    .kop-logo-cell { display: table-cell; width: 65px; vertical-align: middle; padding-right: 8px; }
    .kop-logo-cell img { width: 60px; height: auto; }
    .kop-text-cell { display: table-cell; vertical-align: middle; text-align: center; }
    .kop-nama { font-size: 13px; font-weight: bold; text-transform: uppercase; margin: 0 0 2px; letter-spacing: .5px; }
    .kop-text-cell p { margin: 1px 0; font-size: 8px; }
    .kop-line1 { border: none; border-top: 2.5px solid #000; margin: 6px 0 2px; }
    .kop-line2 { border: none; border-top: 1px solid #000; margin: 0 0 10px; }

    /* JUDUL */
    .judul { text-align: center; margin-bottom: 10px; }
    .judul h3 { margin: 0; font-size: 10.5px; text-transform: uppercase; font-weight: bold; letter-spacing: .5px; }

    /* TABLE */
    table { width: 100%; border-collapse: collapse; }

    thead th {
        border: 1px solid #000;
        font-weight: bold;
        text-align: center;
        padding: 4px 5px;
        font-size: 8.5px;
        background: #fff;
        vertical-align: middle;
    }

    tbody td {
        border: 1px solid #000;
        padding: 3px 5px;
        font-size: 8.5px;
        vertical-align: middle;
    }

    .text-center { text-align: center; }
    .text-right  { text-align: right; }
    .bold        { font-weight: bold; }

    .td-rp {
        text-align: center;
        width: 14px;
        padding-left: 2px !important;
        padding-right: 2px !important;
        white-space: nowrap;
    }

    /* Section header */
    .tr-section td { font-weight: bold; background: #fff; padding-top: 5px; padding-bottom: 5px; }

    /* Subtotal */
    .tr-subtotal td { font-weight: bold; border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; }

    /* SHU */
    .tr-shu td { font-weight: bold; border-top: 2px solid #000; border-bottom: 2px solid #000; }

    /* Gap */
    .tr-gap td { border: none !important; height: 5px; }

    .text-danger { color: #c0392b; }
</style>
</head>
<body>

{{-- KOP --}}
<div class="kop-inner">
    @if($base64Logo)
    <div class="kop-logo-cell"><img src="{{ $base64Logo }}"></div>
    @endif
    <div class="kop-text-cell">
        <div class="kop-nama">{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</div>
        <p>No. Badan Hukum : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
</div>
<hr class="kop-line1">
<hr class="kop-line2">

{{-- JUDUL --}}
<div class="judul">
    <h3>Rencana Anggaran Pendapatan dan Belanja Koperas</h3>
</div>

{{-- TABEL --}}
<table>
    <thead>
        {{-- Baris 1 --}}
        <tr>
            <th rowspan="2" width="2%"></th>
            <th rowspan="2" width="3%">No</th>
            <th rowspan="2" width="24%">Keterangan</th>
            <th colspan="2">Rencana {{ $tRencana }}</th>
            <th colspan="2">Realisasi {{ $tRealisasi }}</th>
            <th colspan="2">Rencana {{ $tNext }}</th>
            <th rowspan="2" width="8%">Persentase</th>
        </tr>
        {{-- Baris 2 --}}
        <tr>
            <th width="2%"></th>
            <th width="13%">Jumlah (Rp)</th>
            <th width="2%"></th>
            <th width="13%">Jumlah (Rp)</th>
            <th width="2%"></th>
            <th width="13%">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>

        {{-- A. PENDAPATAN --}}
        <tr class="tr-section">
            <td class="bold">A.</td>
            <td colspan="9" class="bold">PENDAPATAN</td>
        </tr>
        @foreach($data['pendapatan']['items'] as $i => $item)
        <tr>
            <td></td>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $item['nama'] }}</td>
            <td class="td-rp">Rp</td>
            <td class="text-right">{{ $item['rencanaBefore'] > 0 ? number_format($item['rencanaBefore'], 0, ',', '.') : '-' }}</td>
            <td class="td-rp">Rp</td>
            <td class="text-right">{{ $item['realisasi'] > 0 ? number_format($item['realisasi'], 0, ',', '.') : '-' }}</td>
            <td class="td-rp">Rp</td>
            <td class="text-right">{{ $item['rencanaNext'] > 0 ? number_format($item['rencanaNext'], 0, ',', '.') : '-' }}</td>
            <td class="text-center {{ $item['persentase'] < 0 ? 'text-danger' : '' }}">
                {{ number_format($item['persentase'], 2, ',', '.') }}%
            </td>
        </tr>
        @endforeach
        @php
            $pctP = $data['pendapatan']['totalRealisasi'] != 0
                ? round((($data['pendapatan']['totalRencanaNext'] - $data['pendapatan']['totalRealisasi']) / abs($data['pendapatan']['totalRealisasi'])) * 100, 2)
                : 0;
        @endphp
        <tr class="tr-subtotal">
            <td colspan="3" class="text-right bold">Jumlah</td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold">{{ number_format($data['pendapatan']['totalRencanaBefore'], 0, ',', '.') }}</td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold">{{ number_format($data['pendapatan']['totalRealisasi'], 0, ',', '.') }}</td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold">{{ number_format($data['pendapatan']['totalRencanaNext'], 0, ',', '.') }}</td>
            <td class="text-center bold {{ $pctP < 0 ? 'text-danger' : '' }}">
                {{ number_format($pctP, 2, ',', '.') }}%
            </td>
        </tr>

        <tr class="tr-gap"><td colspan="10"></td></tr>

        {{-- B. BIAYA --}}
        <tr class="tr-section">
            <td class="bold">B.</td>
            <td colspan="9" class="bold">BIAYA</td>
        </tr>
        @foreach($data['beban']['items'] as $i => $item)
        <tr>
            <td></td>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $item['nama'] }}</td>
            <td class="td-rp">Rp</td>
            <td class="text-right">{{ $item['rencanaBefore'] > 0 ? number_format($item['rencanaBefore'], 0, ',', '.') : '-' }}</td>
            <td class="td-rp">Rp</td>
            <td class="text-right">{{ $item['realisasi'] > 0 ? number_format($item['realisasi'], 0, ',', '.') : '-' }}</td>
            <td class="td-rp">Rp</td>
            <td class="text-right">{{ $item['rencanaNext'] > 0 ? number_format($item['rencanaNext'], 0, ',', '.') : '-' }}</td>
            <td class="text-center {{ $item['persentase'] < 0 ? '' : 'text-danger' }}">
                {{ number_format($item['persentase'], 2, ',', '.') }}%
            </td>
        </tr>
        @endforeach
        @php
            $pctB = $data['beban']['totalRealisasi'] != 0
                ? round((($data['beban']['totalRencanaNext'] - $data['beban']['totalRealisasi']) / abs($data['beban']['totalRealisasi'])) * 100, 2)
                : 0;
        @endphp
        <tr class="tr-subtotal">
            <td colspan="3" class="text-right bold">Jumlah</td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold">{{ number_format($data['beban']['totalRencanaBefore'], 0, ',', '.') }}</td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold">{{ number_format($data['beban']['totalRealisasi'], 0, ',', '.') }}</td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold">{{ number_format($data['beban']['totalRencanaNext'], 0, ',', '.') }}</td>
            <td class="text-center bold {{ $pctB > 0 ? 'text-danger' : '' }}">
                {{ number_format($pctB, 2, ',', '.') }}%
            </td>
        </tr>

        <tr class="tr-gap"><td colspan="10"></td></tr>

        {{-- C. SHU --}}
        <tr class="tr-shu">
            <td class="bold">C.</td>
            <td colspan="2" class="bold">SISA HASIL USAHA ( SHU )</td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold {{ $data['shuRencanaBefore'] < 0 ? 'text-danger' : '' }}">
                {{ number_format($data['shuRencanaBefore'], 0, ',', '.') }}
            </td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold {{ $data['shuRealisasi'] < 0 ? 'text-danger' : '' }}">
                {{ number_format($data['shuRealisasi'], 0, ',', '.') }}
            </td>
            <td class="td-rp bold">Rp</td>
            <td class="text-right bold {{ $data['shuRencanaNext'] < 0 ? 'text-danger' : '' }}">
                {{ number_format($data['shuRencanaNext'], 0, ',', '.') }}
            </td>
            <td class="text-center bold {{ $data['shuPersentase'] < 0 ? 'text-danger' : '' }}">
                {{ number_format($data['shuPersentase'], 2, ',', '.') }}%
            </td>
        </tr>

    </tbody>
</table>

</body>
</html>
@php
use Illuminate\Support\Str;
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();
$user       = auth()->user();
$roleName   = \App\Models\Role::where('id', $user->role_id ?? null)->value('name');

// Logo Base64
$logoFile = ($pengaturan && $pengaturan->logo_koperasi)
    ? public_path($pengaturan->logo_koperasi)
    : null;

$logoBase64 = null;
if ($logoFile && file_exists($logoFile)) {
    $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoFile));
}

// Helper format angka akuntansi
if (!function_exists('formatAkuntansi')) {
    function formatAkuntansi($angka) {
        $val = (float) $angka;
        if ($val < 0) {
            return '(' . number_format(abs($val), 0, ',', '.') . ')';
        }
        return number_format($val, 0, ',', '.');
    }
}

$kolomCount = count($jenisTabungan);
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tabungan Anggota</title>
    <style>
        @page { margin: 1cm; size: A4 portrait; }
        body { font-family: 'Arial', sans-serif; font-size: 9px; color: #000; }

        /* KOP */
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo { width: 80px; text-align: center; }
        .kop-logo img { height: 60px; }
        .kop-nama { font-size: 14px; font-weight: bold; text-align: center; text-transform: uppercase; }
        .kop-info { font-size: 8.5px; text-align: center; }
        .kop-line { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 3px; margin: 5px 0 10px; }

        .report-title    { text-align: center; font-size: 11px; font-weight: bold; margin-bottom: 4px; text-transform: uppercase; }
        .report-subtitle { text-align: center; font-size: 9px; margin-bottom: 10px; }

        /* TABLE */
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
        .font-bold   { font-weight: bold; }

        .total-row td {
            border-top: 3px double #000 !important;
            font-weight: bold;
            padding: 6px;
            background-color: #eee;
        }

        /* Filter info */
        .filter-info { font-size: 8.5px; margin-bottom: 8px; }
        .filter-info span { margin-right: 12px; }

        /* Tanda tangan */
        .signature-wrapper { margin-top: 30px; width: 100%; }
        .signature-box { float: right; width: 200px; text-align: center; font-size: 9px; }
        .ttd-space { height: 40px; }
        .clearfix::after { content: ""; clear: both; display: table; }

        tr { page-break-inside: avoid; }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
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

    {{-- JUDUL --}}
    <div class="report-title">Laporan Tabungan Anggota</div>
    <div class="report-subtitle">
        Per Tanggal: {{ Carbon::now()->isoFormat('D MMMM YYYY') }}
        <p style="text-align: right; margin: 2px 0;">
            Saldo Akhir: <strong>Rp {{ number_format($totalAkhir, 0, ',', '.') }}</strong>
        </p>
    </div>

    {{-- FILTER AKTIF --}}
    @if(request('nama_anggota') || request('no_anggota') || request('tanggal_dari') || request('tanggal_sampai'))
    <div class="filter-info">
        <strong>Filter Aktif:</strong>
        @if(request('nama_anggota'))
            <span>Nama Anggota: <strong>{{ request('nama_anggota') }}</strong></span>
        @endif
        @if(request('no_anggota'))
            <span>No Anggota: <strong>{{ request('no_anggota') }}</strong></span>
        @endif
        @if(request('tanggal_dari'))
            <span>Dari: <strong>{{ Carbon::parse(request('tanggal_dari'))->format('d/m/Y') }}</strong></span>
        @endif
        @if(request('tanggal_sampai'))
            <span>Sampai: <strong>{{ Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') }}</strong></span>
        @endif
    </div>
    @endif

    {{-- TABEL --}}
    <table class="main-table">
        <thead>
            <tr>
                <th width="4%" rowspan="2">NO.</th>
                <th width="10%" rowspan="2">NO. ANGGOTA</th>
                <th width="22%" rowspan="2">NAMA ANGGOTA</th>
                <th colspan="{{ $kolomCount }}">TABUNGAN (Rp)</th>
                <th width="13%" rowspan="2">TOTAL (Rp)</th>
            </tr>
            <tr>
                @php
                    $sisaWidth  = 51;
                    $lebarKolom = $kolomCount > 0 ? round($sisaWidth / $kolomCount, 1) : 10;
                @endphp
                @foreach($jenisTabungan as $kolom)
                @php
                    $label = ucwords(str_replace(['tabungan_', '_'], ['', ' '], $kolom));
                @endphp
                <th width="{{ $lebarKolom }}%">{{ $label }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse($tabungan as $index => $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item->no_anggota ?? '-' }}</td>
                <td>{{ $item->nama ?? '-' }}</td>
                @foreach($jenisTabungan as $kolom)
                <td class="text-right">{{ formatAkuntansi($item->$kolom ?? 0) }}</td>
                @endforeach
                <td class="text-right font-bold">{{ formatAkuntansi($item->total_tabungan ?? 0) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ $kolomCount + 4 }}" class="text-center">
                    Data tabungan tidak tersedia
                </td>
            </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-center">TOTAL</td>
                @foreach($jenisTabungan as $kolom)
                <td class="text-right">{{ formatAkuntansi($totals[$kolom] ?? 0) }}</td>
                @endforeach
                <td class="text-right">{{ formatAkuntansi($totalAkhir) }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="signature-wrapper clearfix">
        <div class="signature-box">
            <p>Bandung, {{ Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
            <p>{{ Str::title($roleName ?? 'Pengurus') }}</p>
            <div class="ttd-space"></div>
            <p><strong>{{ $user->name ?? '-' }}</strong></p>
        </div>
    </div>

</body>
</html>
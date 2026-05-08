@php
use Illuminate\Support\Str;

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
        if ($val < 0) return '(' . number_format(abs($val), 0, ',', '.') . ')';
        return number_format($val, 0, ',', '.');
    }
}

// Hitung totals
$totalsRow = [];
foreach ($jenisPiutang as $kolom) {
    $totalsRow[$kolom] = $piutang->sum($kolom);
}
$totalsRow['total_piutang'] = $piutang->sum('total_piutang');
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Piutang Anggota</title>
    <style>
        @page { margin: 1cm; size: A4 landscape; }
        body { font-family: 'Arial', sans-serif; font-size: 8.5px; color: #000; }

        /* KOP */
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-logo  { width: 70px; text-align: center; }
        .kop-logo img { height: 55px; }
        .kop-nama  { font-size: 13px; font-weight: bold; text-align: center; text-transform: uppercase; }
        .kop-info  { font-size: 8px; text-align: center; }
        .kop-line  { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 3px; margin: 5px 0 10px; }

        .report-title    { text-align: center; font-size: 11px; font-weight: bold; margin-bottom: 3px; text-transform: uppercase; }
        .report-subtitle { text-align: center; font-size: 8.5px; margin-bottom: 8px; }

        /* Info filter */
        .filter-info { font-size: 8.5px; margin-bottom: 8px; }
        .filter-info span { margin-right: 20px; }

        /* TABLE UTAMA */
        .main-table { width: 100%; border-collapse: collapse; table-layout: fixed; border: 1.5px solid #000; }

        .main-table thead tr:first-child th {
            background-color: #6c757d;
            color: #fff;
            border: 1px solid #000;
            padding: 5px 4px;
            font-size: 8.5px;
            text-align: center;
            font-weight: bold;
        }

        .main-table thead tr:nth-child(2) th {
            background-color: #dee2e6;
            color: #000;
            border: 1px solid #000;
            padding: 4px;
            font-size: 8px;
            text-align: center;
            font-weight: bold;
        }

        .main-table td {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: middle;
            font-size: 8.5px;
        }

        .text-right  { text-align: right; }
        .text-center { text-align: center; }
        .font-bold   { font-weight: bold; }

        .total-row td {
            border-top: 3px double #000 !important;
            font-weight: bold;
            padding: 5px;
            background-color: #eee;
        }

        /* Tanda tangan */
        .signature-wrapper { margin-top: 25px; width: 100%; }
        .signature-box { float: right; width: 180px; text-align: center; font-size: 8.5px; }
        .ttd-space { height: 35px; }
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
                    {{ $pengaturan->alamat_koperasi ?? 'Alamat Belum Diatur' }}
                </div>
            </td>
            <td style="width:70px"></td>
        </tr>
    </table>
    <div class="kop-line"></div>

    {{-- JUDUL --}}
    <div class="report-title">Laporan Piutang Anggota</div>
    <div class="report-subtitle">Per Tanggal: {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</div>

    {{-- INFO FILTER --}}
    @if(request('nama_anggota') || request('no_anggota') || request('tanggal_dari') || request('tanggal_sampai'))
    <div class="filter-info">
        @if(request('nama_anggota'))
            <span>Anggota: <strong>{{ request('nama_anggota') }}</strong></span>
        @endif
        @if(request('no_anggota'))
            <span>No Anggota: <strong>{{ request('no_anggota') }}</strong></span>
        @endif
        @if(request('tanggal_dari') || request('tanggal_sampai'))
            <span>Periode:
                <strong>
                    {{ request('tanggal_dari')   ? \Carbon\Carbon::parse(request('tanggal_dari'))->format('d/m/Y')   : '-' }}
                    s/d
                    {{ request('tanggal_sampai') ? \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') : '-' }}
                </strong>
            </span>
        @endif
    </div>
    @endif

    {{-- TABEL --}}
    <table class="main-table">
        <thead>
            <tr>
                <th width="4%">NO.</th>
                <th width="10%">NO ANGGOTA</th>
                <th>NAMA ANGGOTA</th>
                {{-- Header dinamis per jenis piutang --}}
                @foreach($jenisPiutang as $kolom)
                @php $key = str_replace('piutang_', '', $kolom); @endphp
                <th>{{ strtoupper(str_replace('_', ' ', $key)) }} (Rp)</th>
                @endforeach
                <th>TOTAL (Rp)</th>
            </tr>
            <tr>
                <th>1</th>
                <th>2</th>
                <th>3</th>
                @foreach($jenisPiutang as $i => $kolom)
                <th>{{ $i + 4 }}</th>
                @endforeach
                <th>{{ count($jenisPiutang) + 4 }}</th>
            </tr>
        </thead>
        <tbody>

            @forelse($piutang as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $item->no_anggota }}</td>
                <td>{{ $item->nama }}</td>
                @foreach($jenisPiutang as $kolom)
                <td class="text-right">
                    {{ ($item->$kolom ?? 0) > 0 ? formatAkuntansi($item->$kolom) : '-' }}
                </td>
                @endforeach
                <td class="text-right font-bold">
                    {{ formatAkuntansi($item->total_piutang ?? 0) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($jenisPiutang) + 4 }}" class="text-center">
                    Tidak ada data piutang
                </td>
            </tr>
            @endforelse

        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-center">TOTAL</td>
                @foreach($jenisPiutang as $kolom)
                <td class="text-right">{{ formatAkuntansi($totalsRow[$kolom] ?? 0) }}</td>
                @endforeach
                <td class="text-right">{{ formatAkuntansi($totalsRow['total_piutang'] ?? 0) }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>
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

    /**
     * Format angka akuntansi: negatif → (1.234.567), positif → 1.234.567
     */
    function fmtAkuntansi($nilai) {
        $n = (float) ($nilai ?? 0);
        if ($n < 0) {
            return '(' . number_format(abs($n), 0, ',', '.') . ')';
        }
        return number_format($n, 0, ',', '.');
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Saldo Awal Akun</title>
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
        .report-subtitle { text-align: center; font-size: 9px; margin-bottom: 4px; }
        .report-filter   { text-align: center; font-size: 9px; margin-bottom: 10px; color: #555; }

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
        .font-bold   { font-weight: bold; }

        /* Nilai negatif berwarna merah */
        .negatif { color: #c0392b; }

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
<div class="report-title">Daftar Saldo Awal Akun</div>
@if(!empty($tipe_akun))
<div class="report-filter">Filter: Jenis Akun = <strong>{{ ucfirst($tipe_akun) }}</strong></div>
@endif

{{-- ===== TABEL DATA ===== --}}
<table class="main-table">
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="12%">Kode Akun</th>
            <th width="34%">Nama Akun</th>
            <th width="14%">Tipe Akun</th>
            <th width="22%">Saldo Awal (Rp)</th>
            <th width="14%">Pajak</th>
        </tr>
        <tr>
            <th>1</th>
            <th>2</th>
            <th>3</th>
            <th>4</th>
            <th>5</th>
            <th>6</th>
        </tr>
    </thead>
    <tbody>
        @forelse($akuns as $index => $akun)
        @php $saldo = (float)($akun->saldo_awal ?? 0); @endphp
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">{{ $akun->kode_akun }}</td>
            <td>{{ $akun->nama_akun }}</td>
            <td class="text-center">{{ ucfirst($akun->tipe_akun) }}</td>
            <td class="text-right {{ $saldo < 0 ? 'negatif' : '' }}">
                {{ fmtAkuntansi($saldo) }}
            </td>
            <td class="text-right">{{ number_format($akun->pajak ?? 0, 0, ',', '.') }}%</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Data saldo awal tidak tersedia</td>
        </tr>
        @endforelse
    </tbody>
    @if($akuns->isNotEmpty())
    <tfoot>
        @php $totalNegatif = (float)$totalSaldoAwal < 0; @endphp
        <tr class="total-row">
            <td colspan="3" class="text-center">TOTAL</td>
            <td class="text-center"></td>
            <td class="text-right {{ $totalNegatif ? 'negatif' : '' }}">
                {{ fmtAkuntansi($totalSaldoAwal) }}
            </td>
            <td class="text-right">{{ number_format($totalPajak, 0, ',', '.') }}%</td>
        </tr>
    </tfoot>
    @endif
</table>

</body>
</html>
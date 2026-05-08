@php
use Illuminate\Support\Str;

$pengaturan = \App\Models\Pengaturan::first();
$user       = auth()->user();
$roleName   = \App\Models\Role::where('id', $user->role_id ?? null)->value('name');

@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Besar</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        .header {
            margin-bottom: 15px;
        }

        .title {
            text-align: center;
            margin: 0;
        }

        .subtitle {
            text-align: center;
            margin: 2px 0 8px 0;
        }

        .koperasi-info p {
            margin: 2px 0;
        }

        .right { text-align: right; }
        .center { text-align: center; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead { display: table-header-group; }
        tbody { display: table-row-group; }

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
            text-align: center;
            font-weight: bold;
        }

        .total-row {
            background: #f1f3f5;
            font-weight: bold;
        }

        tr { page-break-inside: avoid; }

        .signature {
            width: 100%;
            margin-top: 40px;
            clear: both;
        }

        .signature-box {
            width: 250px;
            float: right;
            text-align: center;
        }

        .ttd-space {
            height: 40px;
        }
    </style>
</head>

<body>

<div class="header">
    <h3 class="title">LAPORAN BUKU BESAR</h3>
    <p class="subtitle">
        Per: {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}
    </p>

    <div class="koperasi-info">
        <p><strong>{{ $pengaturan->nama_koperasi ?? 'Nama Koperasi' }}</strong></p>
        <p>{{ $pengaturan->alamat_koperasi ?? 'Alamat Koperasi' }}</p>
        <p><strong>Kode Akun:</strong> {{ $akun->kode_akun }}</p>
        <p><strong>Nama Akun:</strong> {{ $akun->nama_akun }}</p>

        @if($tanggal_mulai || $tanggal_selesai)
            <p>
                <strong>Periode:</strong>
                {{ $tanggal_mulai ? \Carbon\Carbon::parse($tanggal_mulai)->format('d/m/Y') : '-' }}
                s/d
                {{ $tanggal_selesai ? \Carbon\Carbon::parse($tanggal_selesai)->format('d/m/Y') : '-' }}
            </p>
        @endif

        <p class="right">
            Saldo Awal: 
            <strong>Rp {{ number_format($saldoAwal, 0, ',', '.') }}</strong>
        </p>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="12%">Tanggal</th>
            <th width="15%">No Bukti</th>
            <th width="28%">Uraian Transaksi</th>
            <th width="13%">Debet (Rp)</th>
            <th width="13%">Kredit (Rp)</th>
            <th width="14%">Saldo (Rp)</th>
        </tr>
        <tr>
            <th>1</th>
            <th>2</th>
            <th>3</th>
            <th>4</th>
            <th>5</th>
            <th>6</th>
            <th>7</th>
        </tr>
    </thead>

    <tbody>

        {{-- Saldo Awal --}}
        <tr>
            <td class="center">-</td>
            <td class="center">-</td>
            <td class="center">-</td>
            <td><strong>SALDO AWAL</strong></td>
            <td class="right">-</td>
            <td class="right">-</td>
            <td class="right">
                <strong>{{ number_format($saldoAwal, 0, ',', '.') }}</strong>
            </td>
        </tr>

        {{-- Data transaksi --}}
        @forelse($data as $index => $item)
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td class="center">
                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
            </td>
            <td class="center">{{ $item->no_bukti ?? '-' }}</td>
            <td>{{ $item->keterangan ?? '-' }}</td>
            <td class="right">
                {{ $item->debet ? number_format($item->debet, 0, ',', '.') : '-' }}
            </td>
            <td class="right">
                {{ $item->kredit ? number_format($item->kredit, 0, ',', '.') : '-' }}
            </td>
            <td class="right">
                {{ number_format($item->saldo, 0, ',', '.') }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="center">Data buku besar tidak tersedia</td>
        </tr>
        @endforelse

        {{-- TOTAL --}}
        <tr class="total-row">
            <td colspan="4" class="right">TOTAL</td>
            <td class="right">{{ number_format($totalDebet, 0, ',', '.') }}</td>
            <td class="right">{{ number_format($totalKredit, 0, ',', '.') }}</td>
            <td class="right"></td>
        </tr>

        {{-- SALDO AKHIR --}}
        <tr class="total-row">
            <td colspan="6" class="right">SALDO AKHIR</td>
            <td class="right">
                {{ number_format($saldoAkhir, 0, ',', '.') }}
            </td>
        </tr>

    </tbody>
</table>

<div class="signature">
    <div class="signature-box">
        <p>Bandung, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
        <p>{{ Str::title($roleName ?? 'Pengurus') }}</p>

        <div class="ttd-space"></div>

        <p><strong>{{ $user->name ?? '-' }}</strong></p>
    </div>
</div>

</body>
</html>
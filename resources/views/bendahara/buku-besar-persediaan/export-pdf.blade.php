@php
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();

// Ambil Logo
$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi
                ? public_path($pengaturan->logo_koperasi)
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $data = file_get_contents($logoKoperasi);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
}
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Buku Besar Persediaan</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: sans-serif;
            font-size: 7.5px;
            margin: 0;
            padding: 8px;
        }

        /* ===== KOP ===== */
        .kop-container { width: 100%; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 8px; }
        .kop-logo { width: 60px; float: left; }
        .kop-text { text-align: center; margin-right: 60px; }
        .kop-text h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
        .kop-text p { margin: 1px 0; font-size: 8px; }

        /* ===== JUDUL ===== */
        .report-title { text-align: center; margin: 8px 0; }
        .report-title h3 { margin: 0; font-size: 11px; text-transform: uppercase; text-decoration: underline; font-weight: bold; }
        .report-title p { margin: 2px 0; font-size: 9px; font-weight: bold; }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        thead { display: table-header-group; }
        tbody { display: table-row-group; }
        tfoot { display: table-footer-group; }
        th, td {
            border: 0.5px solid #000;
            padding: 2px 3px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        th {
            background: #6c757d;
            color: #fff;
            text-align: center;
            font-weight: bold;
            font-size: 7px;
        }
        th.subhead {
            background: #adb5bd;
            color: #000;
            font-size: 7px;
        }
        th.subhead2 {
            background: #dee2e6;
            color: #000;
            font-size: 7px;
        }
        .center { text-align: center; }
        .right  { text-align: right; }
        .left   { text-align: left; }
        .bold   { font-weight: bold; }

        .total-row td {
            background: #e9ecef;
            font-weight: bold;
        }
        .grand-total-row td {
            background: #ced4da;
            font-weight: bold;
        }

        tr { page-break-inside: avoid; }

        /* group header berwarna */
        .group-stok-awal    { background: #d1ecf1 !important; color: #0c5460 !important; }
        .group-pembelian    { background: #d4edda !important; color: #155724 !important; }
        .group-persediaan   { background: #fff3cd !important; color: #856404 !important; }
        .group-penjualan    { background: #f8d7da !important; color: #721c24 !important; }
        .group-saldo-akhir  { background: #e2d9f3 !important; color: #3d1a78 !important; }
        .group-labarugi     { background: #fde8d8 !important; color: #7d3c0f !important; }
    </style>
</head>
<body>

<!-- ===== KOP ===== -->
<div class="kop-container">
    @if($base64Logo)
        <img src="{{ $base64Logo }}" class="kop-logo">
    @endif
    <div class="kop-text">
        <h2>{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</h2>
        <p>Nomor : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
    <div style="clear:both;"></div>
</div>

<!-- ===== JUDUL ===== -->
<div class="report-title">
    <h3>BUKU BESAR PERSEDIAAN BARANG DAGANG</h3>
</div>

<!-- ===== TABLE ===== -->
<table>
    <thead>
        {{-- ROW 1: Group Header --}}
        <tr>
            <th rowspan="3" style="width:2.5%">No</th>
            <th rowspan="3" style="width:5%">Tanggal</th>
            <th rowspan="3" style="width:8%">Nama Barang</th>
            <th rowspan="3" style="width:4%">Kode</th>
            <th rowspan="3" style="width:3.5%">Satuan</th>
            {{-- Stok Awal --}}
            <th colspan="3" class="group-stok-awal" style="width:12%">STOK AWAL</th>
            {{-- Pembelian --}}
            <th colspan="3" class="group-pembelian" style="width:12%">PEMBELIAN</th>
            {{-- Persediaan Siap Jual --}}
            <th colspan="3" class="group-persediaan" style="width:10%">PERSEDIAAN SIAP JUAL</th>
            {{-- Penjualan --}}
            <th colspan="3" class="group-penjualan" style="width:12%">PENJUALAN</th>
            {{-- Saldo Akhir --}}
            <th colspan="3" class="group-saldo-akhir" style="width:12%">SALDO AKHIR</th>
            {{-- Laba / Rugi --}}
            <th colspan="2" class="group-labarugi" style="width:8%">LABA / RUGI</th>
        </tr>
        {{-- ROW 2: Sub-header --}}
        <tr>
            {{-- Stok Awal --}}
            <th class="subhead group-stok-awal">Stok (Pcs)</th>
            <th class="subhead group-stok-awal">Harga/Pcs</th>
            <th class="subhead group-stok-awal">Saldo Awal</th>
            {{-- Pembelian --}}
            <th class="subhead group-pembelian">Pcs</th>
            <th class="subhead group-pembelian">Harga/Pcs</th>
            <th class="subhead group-pembelian">Total</th>
            {{-- Persediaan --}}
            <th class="subhead group-persediaan">Pcs</th>
            <th class="subhead group-persediaan">HPP/Pcs</th>
            <th class="subhead group-persediaan">Jumlah</th>
            {{-- Penjualan --}}
            <th class="subhead group-penjualan">Pcs</th>
            <th class="subhead group-penjualan">Harga/Pcs</th>
            <th class="subhead group-penjualan">Total</th>
            {{-- Saldo Akhir --}}
            <th class="subhead group-saldo-akhir">Stok</th>
            <th class="subhead group-saldo-akhir">Harga/Pcs</th>
            <th class="subhead group-saldo-akhir">Saldo Akhir</th>
            {{-- Laba Rugi --}}
            <th class="subhead group-labarugi">Keuntungan</th>
            <th class="subhead group-labarugi">Kerugian</th>
        </tr>
        {{-- ROW 3: Nomor Kolom --}}
        <tr>
            @foreach(range(1, 17) as $n)
                <th class="subhead2">{{ $n }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @forelse($items as $index => $item)
        @php
            $persediaanPcs  = ($item->stok_awal ?? 0) + ($item->pembelian_pcs ?? 0);
            $totalHpp       = $persediaanPcs * ($item->hpp_per_pcs ?? 0);
            $totalPenjualan = ($item->penjualan_pcs ?? 0) * ($item->harga_penjualan ?? 0);
        @endphp
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td class="center">{{ $item->tanggal ? Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}</td>
            <td class="left">{{ $item->nama_barang }}</td>
            <td class="center">{{ $item->kode_barang }}</td>
            <td class="center">{{ $item->satuan }}</td>

            {{-- Stok Awal --}}
            <td class="center">{{ $item->stok_awal > 0 ? number_format($item->stok_awal, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ $item->harga_awal > 0 ? number_format($item->harga_awal, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ $item->saldo_awal > 0 ? number_format($item->saldo_awal, 0, ',', '.') : '-' }}</td>

            {{-- Pembelian --}}
            <td class="center">{{ ($item->pembelian_pcs ?? 0) > 0 ? number_format($item->pembelian_pcs, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ ($item->harga_pembelian ?? 0) > 0 ? number_format($item->harga_pembelian, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ ($item->total_pembelian ?? 0) > 0 ? number_format($item->total_pembelian, 0, ',', '.') : '-' }}</td>

            {{-- Persediaan Siap Jual --}}
            <td class="center">{{ $persediaanPcs > 0 ? number_format($persediaanPcs, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ ($item->hpp_per_pcs ?? 0) > 0 ? number_format($item->hpp_per_pcs, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ $totalHpp > 0 ? number_format($totalHpp, 0, ',', '.') : '-' }}</td>

            {{-- Penjualan --}}
            <td class="center">{{ ($item->penjualan_pcs ?? 0) > 0 ? number_format($item->penjualan_pcs, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ ($item->harga_penjualan ?? 0) > 0 ? number_format($item->harga_penjualan, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ $totalPenjualan > 0 ? number_format($totalPenjualan, 0, ',', '.') : '-' }}</td>

            {{-- Saldo Akhir --}}
            <td class="center">{{ ($item->stok_akhir ?? 0) > 0 ? number_format($item->stok_akhir, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ ($item->hpp_per_pcs ?? 0) > 0 ? number_format($item->hpp_per_pcs, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ ($item->saldo_akhir ?? 0) > 0 ? number_format($item->saldo_akhir, 0, ',', '.') : '-' }}</td>

            {{-- Laba / Rugi --}}
            <td class="right">{{ ($item->keuntungan ?? 0) > 0 ? number_format($item->keuntungan, 0, ',', '.') : '-' }}</td>
            <td class="right">{{ ($item->kerugian ?? 0) > 0 ? number_format($item->kerugian, 0, ',', '.') : '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="22" class="center">Tidak ada data persediaan pada periode ini</td>
        </tr>
        @endforelse
    </tbody>

    <tfoot>
        <tr class="grand-total-row">
            <td colspan="7" class="right bold">TOTAL</td>
            {{-- Saldo Awal --}}
            <td class="right">{{ number_format($totalSaldoAwal, 0, ',', '.') }}</td>
            {{-- Pembelian --}}
            <td colspan="2" class="center bold">Pembelian</td>
            <td class="right">{{ number_format($totalPembelian, 0, ',', '.') }}</td>
            {{-- Persediaan HPP --}}
            <td colspan="2" class="center bold">HPP Total</td>
            <td class="right">{{ number_format($totalHpp, 0, ',', '.') }}</td>
            {{-- Penjualan --}}
            <td colspan="2" class="center bold">Penjualan</td>
            <td class="right">{{ number_format($totalPenjualan, 0, ',', '.') }}</td>
            {{-- Saldo Akhir --}}
            <td colspan="2" class="center bold">Persediaan Akhir</td>
            <td class="right">{{ number_format($totalSaldoAkhir, 0, ',', '.') }}</td>
            {{-- Laba Rugi --}}
            <td class="right">{{ number_format($totalKeuntungan, 0, ',', '.') }}</td>
            <td class="right">{{ number_format($totalKerugian, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>

</body>
</html>
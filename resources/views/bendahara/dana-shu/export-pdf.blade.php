{{-- resources/views/bendahara/dana-shu/export-pdf.blade.php --}}
@php
use Carbon\Carbon;

$pengaturan = \App\Models\Pengaturan::first();

// Logo base64
$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi
                ? public_path($pengaturan->logo_koperasi)
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $ext        = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $base64Logo = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($logoKoperasi));
}

$tahunBuku = Carbon::parse(explode(' – ', $label)[1] ?? now())->format('Y');
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Buku Kas {{ $persentase->keterangan }} - {{ $tahunBuku }}</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Arial', sans-serif; font-size: 11px; line-height: 1.5; color: #000; }

        /* ── KOP ─────────────────────────────────────────────────────── */
        .kop-container { width: 100%; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 10px; }
        .kop-logo      { width: 70px; float: left; }
        .kop-text      { text-align: center; margin-right: 70px; }
        .kop-text h2   { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-text p    { margin: 2px 0; font-size: 9px; }

        /* ── JUDUL ───────────────────────────────────────────────────── */
        .report-title      { text-align: center; margin: 14px 0 18px; }
        .report-title h3   { margin: 0; font-size: 12px; text-transform: uppercase; text-decoration: underline; }
        .report-title p    { margin: 2px 0; font-weight: bold; font-size: 11px; }

        /* ── TABEL ───────────────────────────────────────────────────── */
        table              { width: 100%; border-collapse: collapse; margin-top: 4px; }
        td, th             { padding: 4px 6px; vertical-align: middle; }

        thead th {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            border: 1px solid #2c3e50;
        }
        thead th.tc { text-align: center; }
        thead th.tr { text-align: right; }

        tbody td              { font-size: 10px; border-bottom: 1px solid #e5e7eb; }
        tbody tr:nth-child(even) td { background: #f8fafb; }

        .tc  { text-align: center; }
        .tr  { text-align: right; }
        .bold { font-weight: bold; }

        /* Baris saldo awal */
        .row-awal td { background: #f1f5f9 !important; font-weight: bold; }

        /* Baris total */
        .row-total td {
            font-weight: bold;
            border: none;
            padding: 6px;
        }

        /* ── FOOTER ──────────────────────────────────────────────────── */
        .footer { margin-top: 18px; font-size: 8.5px; color: #6b7280; text-align: right; }
    </style>
</head>
<body>

{{-- ══ KOP SURAT ══════════════════════════════════════════════════════════ --}}
<div class="kop-container">
    @if($base64Logo)
        <img src="{{ $base64Logo }}" class="kop-logo" alt="Logo">
    @endif
    <div class="kop-text">
        <h2>{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</h2>
        <p>No. Badan Hukum : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
    <div style="clear:both"></div>
</div>

{{-- ══ JUDUL LAPORAN ══════════════════════════════════════════════════════ --}}
<div class="report-title">
    <h3>Buku Kas {{ $persentase->keterangan }}</h3>
    <p>TAHUN BUKU {{ $tahunBuku }}</p>
</div>

{{-- ══ TABEL ══════════════════════════════════════════════════════════════ --}}
<table>
    <thead>
        <tr>
            <th style="width:4%"  class="tc">No</th>
            <th style="width:11%" class="tc">Tanggal</th>
            <th style="width:35%">Keterangan</th>
            <th style="width:16%" class="tr">Debet</th>
            <th style="width:16%" class="tr">Kredit</th>
            <th style="width:18%" class="tr">Saldo</th>
        </tr>
    </thead>
    <tbody>

        {{-- Saldo Awal --}}
        <tr class="row-awal">
            <td class="tc">-</td>
            <td class="tc" style="color:#9ca3af">-</td>
            <td>Jumlah Bulan Lalu</td>
            <td class="tr" style="color:#9ca3af">-</td>
            <td class="tr" style="color:#9ca3af">-</td>
            <td class="tr bold">Rp. {{ number_format($saldoAwal, 0, ',', '.') }}</td>
        </tr>

        @forelse ($rows as $i => $row)
        <tr>
            <td class="tc">{{ $i + 1 }}</td>
            <td class="tc">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $row->keterangan }}</td>
            <td class="tr">
                @if($row->debet > 0) Rp. {{ number_format($row->debet, 0, ',', '.') }}
                @else <span style="color:#9ca3af">-</span>
                @endif
            </td>
            <td class="tr">
                @if($row->kredit > 0) Rp. {{ number_format($row->kredit, 0, ',', '.') }}
                @else <span style="color:#9ca3af">-</span>
                @endif
            </td>
            <td class="tr bold">Rp. {{ number_format($row->saldo, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="tc" style="padding:14px; color:#9ca3af">
                Tidak ada transaksi pada periode ini.
            </td>
        </tr>
        @endforelse

        {{-- Total --}}
        <tr class="row-total">
            <td colspan="3" class="tc">TOTAL</td>
            <td class="tr">Rp. {{ number_format($totalDebet,  0, ',', '.') }}</td>
            <td class="tr">Rp. {{ number_format($totalKredit, 0, ',', '.') }}</td>
            <td class="tr">Rp. {{ number_format($saldoAkhir,  0, ',', '.') }}</td>
        </tr>

    </tbody>
</table>

<div class="footer">
    Dicetak pada: {{ Carbon::now()->isoFormat('D MMMM Y, HH:mm') }}
</div>

</body>
</html>
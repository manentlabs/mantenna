@extends('layouts.app')
@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

{{-- Global reset background --}}
<style>
body,
.container-fluid,
.row,
.col-lg-9,
.col-md-8,
main,
[role="main"],
.content-wrapper,
#content,
#main-content {
    background: #ede9fe !important;
}
.container-fluid { padding: 0 !important; }
.row              { margin: 0 !important; }
.col-lg-3, .col-md-4 { padding: 0 !important; }
.col-lg-9, .col-md-8 { padding: 0 !important; }
</style>

<div class="container-fluid">
<div class="row">
    {{-- Sidebar --}}
    <div class="col-lg-3 col-md-4 mb-4">
        @include('layouts.menu-bendahara')
    </div>

    {{-- Main Content --}}
    <div class="col-lg-9 col-md-8">
        <div class="phu-wrapper">

            {{-- ════════════════ PAGE HEADER ════════════════ --}}
            <div class="phu-header">
                <div class="phu-header-left">
                    <div class="phu-header-icon">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                    </div>
                    <div>
                        <h1 class="phu-title">
                            Perhitungan Hasil Usaha
                            @if($unit) - {{ ucwords($unit) }} @endif
                        </h1>
                        <p class="phu-subtitle">{{ $labelBerjalan }}</p>
                    </div>
                </div>
            </div>

            {{-- ════════════════ STATS CARDS ════════════════ --}}
            <div class="phu-stats-grid">
                {{-- Total Pendapatan --}}
                <div class="phu-stat-card phu-stat-green">
                    <div class="phu-stat-body">
                        <p class="phu-stat-label">Total Pendapatan</p>
                        <h2 class="phu-stat-value">
                            Rp {{ number_format($berjalan['totalPendapatan'], 0, ',', '.') }}
                        </h2>
                        <span class="phu-stat-badge">
                            <i class="bi bi-graph-up-arrow"></i> Pendapatan
                        </span>
                    </div>
                    <div class="phu-stat-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>

                {{-- Total Beban --}}
                <div class="phu-stat-card phu-stat-red">
                    <div class="phu-stat-body">
                        <p class="phu-stat-label">Total Beban</p>
                        <h2 class="phu-stat-value">
                            Rp {{ number_format($berjalan['totalBeban'], 0, ',', '.') }}
                        </h2>
                        <span class="phu-stat-badge">
                            <i class="bi bi-graph-down-arrow"></i> Beban
                        </span>
                    </div>
                    <div class="phu-stat-icon">
                        <i class="bi bi-graph-down-arrow"></i>
                    </div>
                </div>

                {{-- Sisa Hasil Usaha --}}
                <div class="phu-stat-card {{ $berjalan['sisaHasilUsaha'] >= 0 ? 'phu-stat-teal' : 'phu-stat-amber' }}">
                    <div class="phu-stat-body">
                        <p class="phu-stat-label">Sisa Hasil Usaha</p>
                        <h2 class="phu-stat-value {{ $berjalan['sisaHasilUsaha'] >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($berjalan['sisaHasilUsaha'], 0, ',', '.') }}
                        </h2>
                        <span class="phu-stat-badge">
                            <i class="bi bi-calculator"></i> SHU
                        </span>
                    </div>
                    <div class="phu-stat-icon">
                        <i class="bi bi-calculator"></i>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="phu-card">
                <button type="button" class="phu-card-header phu-toggle-btn" onclick="toggleFilterExport()">
                    <span class="phu-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="display: none;">
                    <div class="phu-filter-body">
                        {{-- Filter --}}
                        <div class="phu-filter-section">
                            <p class="phu-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Periode
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.laporan-phu.index') }}">
                                <div class="phu-filter-grid">
                                    <div class="phu-filter-item">
                                        <label class="phu-label">Dari Tanggal</label>
                                        <input type="date" name="dari" class="phu-input" value="{{ $dari }}">
                                    </div>
                                    <div class="phu-filter-item">
                                        <label class="phu-label">Sampai Tanggal</label>
                                        <input type="date" name="sampai" class="phu-input" value="{{ $sampai }}">
                                    </div>
                                </div>
                                <div class="phu-filter-actions">
                                    <button type="submit" class="phu-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.laporan-phu.index') }}" class="phu-btn-reset">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>

                        {{-- Export --}}
                        <div class="phu-export-section">
                            <p class="phu-section-label">
                                <i class="bi bi-download"></i> Export Data
                            </p>
                            <div class="phu-export-btns">
                                <button onclick="exportData('excel')" class="phu-btn-excel">
                                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                                </button>
                                <button onclick="exportData('pdf')" class="phu-btn-pdf">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                                </button>
                            </div>
                            <p class="phu-export-note">
                                <i class="bi bi-info-circle"></i>
                                Export akan menggunakan filter aktif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL PHU ════════════════ --}}
            <div class="phu-card">
                <div class="phu-card-header">
                    <span class="phu-card-title">
                        <i class="bi bi-table"></i>
                        Perhitungan Hasil Usaha
                    </span>
                </div>

                <div class="phu-table-wrap">
                    <table class="phu-table">
                        <colgroup>
                            <col class="c-uraian">
                            <col class="c-nominal">
                            <col class="c-total">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>URAIAN</th>
                                <th class="text-end">JUMLAH</th>
                                <th class="text-end">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- ===== PENDAPATAN ===== --}}
                            @if(count($berjalan['pendapatan']) > 0 || ($berjalan['pendapatan_bank'] ?? 0) > 0)
                                <tr class="phu-row-group">
                                    <td colspan="3"><strong class="phu-group-label">PENDAPATAN</strong></td>
                                </tr>
                                @foreach($berjalan['pendapatan'] as $item)
                                    <tr class="phu-row-data">
                                        <td class="phu-indent-1">{{ $item['nama_akun'] }}</td>
                                        <td class="text-end phu-amount">
                                            {{ number_format($item['total'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">--</td>
                                    </tr>
                                @endforeach

                                {{-- Pendapatan Bunga Bank (jika ada) --}}
                                @if(($berjalan['pendapatan_bank'] ?? 0) > 0)
                                    <tr class="phu-row-data">
                                        <td class="phu-indent-1">Pendapatan Bunga Bank</td>
                                        <td class="text-end phu-amount">
                                            {{ number_format($berjalan['pendapatan_bank'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">--</td>
                                    </tr>
                                @endif

                                {{-- Total Pendapatan --}}
                                <tr class="phu-row-subtotal">
                                    <td><strong>Total Pendapatan</strong></td>
                                    <td class="text-end">--</td>
                                    <td class="text-end phu-amount fw-bold">
                                        Rp {{ number_format($berjalan['totalPendapatan'], 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr class="phu-row-spacer"><td colspan="3"></td></tr>
                            @endif

                            {{-- ===== HARGA POKOK PENJUALAN (jika ada) ===== --}}
                            @php $totalHpp = $berjalan['totalHpp'] ?? 0; @endphp
                            @if($totalHpp > 0)
                                <tr class="phu-row-group">
                                    <td colspan="3"><strong class="phu-group-label">Harga Pokok Penjualan</strong></td>
                                </tr>
                                @if(($berjalan['persediaan_awal'] ?? 0) > 0)
                                    <tr class="phu-row-data">
                                        <td class="phu-indent-1">Persediaan Barang Dagang Awal</td>
                                        <td class="text-end phu-amount">
                                            {{ number_format($berjalan['persediaan_awal'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">--</td>
                                    </tr>
                                @endif
                                @if(($berjalan['pembelian'] ?? 0) > 0)
                                    <tr class="phu-row-data">
                                        <td class="phu-indent-1">Pembelian</td>
                                        <td class="text-end phu-amount">
                                            {{ number_format($berjalan['pembelian'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">--</td>
                                    </tr>
                                @endif
                                <tr class="phu-row-subtotal">
                                    <td><strong>Harga Pokok Penjualan</strong></td>
                                    <td class="text-end phu-amount">
                                        {{ number_format($totalHpp, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end text-muted small">( - )</td>
                                </tr>

                                {{-- SHU Kotor --}}
                                <tr class="phu-row-shu">
                                    <td><strong>SHU Kotor</strong></td>
                                    <td class="text-end">--</td>
                                    <td class="text-end phu-amount fw-bold">
                                        Rp {{ number_format($berjalan['totalPendapatan'] - $totalHpp, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr class="phu-row-spacer"><td colspan="3"></td></tr>
                            @endif

                            {{-- ===== PENGELUARAN (BEBAN) ===== --}}
                            @if(count($berjalan['beban']) > 0)
                                <tr class="phu-row-group">
                                    <td colspan="3"><strong class="phu-group-label">PENGELUARAN</strong></td>
                                </tr>
                                @foreach($berjalan['beban'] as $item)
                                    <tr class="phu-row-data">
                                        <td class="phu-indent-1">{{ $item['nama_akun'] }}</td>
                                        <td class="text-end phu-amount">
                                            {{ number_format($item['total'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">--</td>
                                    </tr>
                                @endforeach
                                <tr class="phu-row-subtotal">
                                    <td><strong>Total Biaya</strong></td>
                                    <td class="text-end phu-amount">
                                        {{ number_format($berjalan['totalBeban'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-end text-muted small">( - )</td>
                                </tr>
                                <tr class="phu-row-spacer"><td colspan="3"> </td></tr>
                            @endif

                            {{-- ===== SISA HASIL USAHA (FINAL) ===== --}}
                            <tr class="phu-row-total">
                                <td><strong>SISA HASIL USAHA</strong></td>
                                <td class="text-end">--</td>
                                <td class="text-end phu-amount fw-bold">
                                    Rp {{ number_format($berjalan['sisaHasilUsaha'], 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- /.phu-wrapper --}}
    </div>{{-- /.col-lg-9 --}}
</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ═══════════════════════════════════════════════════════════════
   PHU-WRAPPER – gaya identik dengan NC-WRAPPER dan AC-WRAPPER
═══════════════════════════════════════════════════════════════ */
.phu-wrapper {
    --acc:      #7c3aed;
    --acc-dim:  rgba(139,92,246,.15);
    --acc-bdr:  rgba(139,92,246,.30);

    --bg:       #ede9fe;
    --surface:  #ffffff;
    --surface2: #f5f3ff;
    --border:   rgba(139,92,246,.15);
    --border2:  rgba(139,92,246,.25);

    --text:     rgba(46,26,110,.85);
    --muted:    rgba(100,80,160,.55);
    --muted2:   rgba(100,80,160,.30);

    --green:    #16a34a;
    --green-dim:rgba(22,163,74,.12);
    --green-bdr:rgba(22,163,74,.25);
    --red:      #dc2626;
    --red-dim:  rgba(220,38,38,.12);
    --red-bdr:  rgba(220,38,38,.25);
    --teal:     #0d9488;
    --teal-dim: rgba(13,148,136,.12);
    --teal-bdr: rgba(13,148,136,.25);
    --amber:    #d97706;
    --amber-dim:rgba(217,119,6,.12);
    --amber-bdr:rgba(217,119,6,.25);

    --radius:   12px;
    --radius-sm:8px;
    --mono:     'Courier New', monospace;

    font-family: 'Segoe UI', system-ui, sans-serif;
    color: var(--text);
    background: var(--bg);
    min-height: 100vh;
    padding: 1.5rem 1rem 3rem 0;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

/* ── HEADER ── */
.phu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 6px rgba(139,92,246,.08);
}
.phu-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.phu-header-icon {
    width: 48px; height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: var(--acc); flex-shrink: 0;
}
.phu-title {
    font-size: 1.15rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0; letter-spacing: -0.01em;
}
.phu-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

/* ── STATS GRID (3 kolom) ── */
.phu-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}
.phu-stat-card {
    border-radius: var(--radius);
    border: 1px solid var(--border);
    background: var(--surface);
    padding: 1.25rem 1.25rem 1rem;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1rem; position: relative; overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.phu-stat-card::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}
.phu-stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(139,92,246,.12); }

.phu-stat-green  { border-color: var(--green-bdr); }
.phu-stat-green::before { background: var(--green); }
.phu-stat-green .phu-stat-icon  { color: var(--green);  background: var(--green-dim);  border-color: var(--green-bdr); }
.phu-stat-green .phu-stat-badge { color: var(--green);  background: var(--green-dim);  border-color: var(--green-bdr); }

.phu-stat-red  { border-color: var(--red-bdr); }
.phu-stat-red::before { background: var(--red); }
.phu-stat-red .phu-stat-icon  { color: var(--red);   background: var(--red-dim);   border-color: var(--red-bdr); }
.phu-stat-red .phu-stat-badge { color: var(--red);   background: var(--red-dim);   border-color: var(--red-bdr); }

.phu-stat-teal  { border-color: var(--teal-bdr); }
.phu-stat-teal::before { background: var(--teal); }
.phu-stat-teal .phu-stat-icon  { color: var(--teal);  background: var(--teal-dim);  border-color: var(--teal-bdr); }
.phu-stat-teal .phu-stat-badge { color: var(--teal);  background: var(--teal-dim);  border-color: var(--teal-bdr); }

.phu-stat-amber { border-color: var(--amber-bdr); }
.phu-stat-amber::before { background: var(--amber); }
.phu-stat-amber .phu-stat-icon  { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.phu-stat-amber .phu-stat-badge { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }

.phu-stat-body  { flex: 1; min-width: 0; }
.phu-stat-label {
    font-size: 0.72rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: 0.06em;
    color: var(--muted); margin: 0 0 0.3rem;
}
.phu-stat-value {
    font-size: 1.15rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0 0 0.5rem;
    line-height: 1.1; white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis;
}
.phu-stat-badge {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 0.68rem; font-weight: 600;
    padding: 3px 8px; border-radius: 20px; border: 1px solid;
}
.phu-stat-icon {
    width: 50px; height: 50px;
    border-radius: var(--radius-sm); border: 1px solid;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; flex-shrink: 0;
}

/* ── CARD ── */
.phu-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.phu-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
    width: 100%; text-align: left;
}
button.phu-card-header { border: none; cursor: pointer; transition: background .15s; }
button.phu-card-header:hover { background: rgba(139,92,246,.07); }
.phu-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.phu-card-title i { color: var(--acc); font-size: 1rem; }

/* ── FILTER BODY ── */
.phu-filter-body {
    padding: 1.25rem; background: var(--surface2);
    display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem;
}
@media (max-width: 991px) { .phu-filter-body { grid-template-columns: 1fr; } }

.phu-filter-section, .phu-export-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 1.25rem;
}
.phu-section-label {
    display: flex; align-items: center; gap: 0.4rem;
    font-size: 0.72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    color: var(--acc); margin: 0 0 1rem;
}
.phu-filter-grid {
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 1rem; margin-bottom: 1.25rem;
}
.phu-label {
    display: block; font-size: 0.72rem; font-weight: 600;
    color: var(--muted); margin-bottom: 0.3rem;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.phu-input {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s; outline: none;
}
.phu-input:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
.phu-filter-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.phu-btn-filter {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--acc); color: #fff; border: none;
    padding: 0.55rem 1.1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.84rem; cursor: pointer; transition: all .2s;
}
.phu-btn-filter:hover { background: #6d28d9; transform: translateY(-1px); }
.phu-btn-reset {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--surface2); color: var(--muted);
    border: 1px solid var(--border2); padding: 0.55rem 1.1rem;
    border-radius: var(--radius-sm); font-weight: 600;
    font-size: 0.84rem; text-decoration: none; transition: all .2s;
}
.phu-btn-reset:hover { color: var(--text); border-color: var(--acc-bdr); }
.phu-export-btns { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 0.875rem; }
.phu-btn-excel, .phu-btn-pdf {
    display: flex; align-items: center; justify-content: center;
    gap: 0.5rem; padding: 0.65rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.875rem; border: none;
    cursor: pointer; transition: all .2s;
}
.phu-btn-excel { background: rgba(22,163,74,.1); color: #16a34a; border: 1px solid rgba(22,163,74,.2); }
.phu-btn-excel:hover { background: #16a34a; color: #fff; }
.phu-btn-pdf { background: var(--acc-dim); color: var(--acc); border: 1px solid var(--acc-bdr); }
.phu-btn-pdf:hover { background: var(--acc); color: #fff; }
.phu-export-note { font-size: 0.7rem; color: var(--muted); display: flex; align-items: center; gap: 0.35rem; margin: 0; }

/* ── TABEL PHU ── */
.phu-table-wrap { overflow-x: auto; }
.phu-table {
    width: 100%; border-collapse: collapse;
    font-size: 0.85rem; color: var(--text);
}
.phu-table col.c-uraian  { width: 60%; }
.phu-table col.c-nominal { width: 20%; }
.phu-table col.c-total   { width: 20%; }

.phu-table thead tr { background: var(--acc); }
.phu-table thead th {
    padding: 0.65rem 1rem;
    font-size: 0.7rem; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase;
    color: #fff; border: 1px solid rgba(255,255,255,.15);
    white-space: normal;
}
.phu-table thead th.text-end { text-align: right; }

.phu-table tbody td {
    padding: 0.5rem 1rem;
    border-right: 1px solid var(--border);
    border-bottom: 1px solid rgba(139,92,246,.07);
    vertical-align: middle;
}
.phu-table tbody td.text-end { text-align: right; white-space: nowrap; font-family: var(--mono); }

/* Row types */
.phu-row-group td {
    background: rgba(139,92,246,.06);
}
.phu-group-label {
    font-size: 0.75rem; font-weight: 700;
    letter-spacing: 0.5px; color: rgba(46,26,110,.9);
    text-transform: uppercase;
}
.phu-row-data:hover td { background: rgba(139,92,246,.04); }
.phu-row-subtotal td {
    border-top: 1px solid var(--border2);
    background: rgba(139,92,246,.09);
    font-weight: 600;
}
.phu-row-total td {
    background: var(--acc); color: #fff; font-weight: 700;
    font-size: 0.85rem; border-top: 2px solid rgba(46,26,110,.4);
    padding: 0.7rem 1rem;
}
.phu-row-total .phu-amount { color: #fff !important; }
.phu-row-shu td {
    background: rgba(217,119,6,.1);
    font-weight: 700;
}
.phu-row-spacer td { padding: 8px 0 !important; border: none !important; background: transparent !important; }

.phu-indent-1 { padding-left: 1.2rem !important; display: inline-block; }
.phu-amount { font-family: var(--mono); font-weight: 600; color: var(--acc); }
.text-muted.small { color: var(--muted) !important; font-size: 0.7rem; }

/* Responsive */
@media (max-width: 991px) {
    .phu-stats-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 767px) {
    .phu-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .phu-stats-grid { grid-template-columns: 1fr; gap: 0.75rem; }
    .phu-stat-value { font-size: 0.95rem; }
    .phu-filter-body { grid-template-columns: 1fr; }
    .phu-filter-actions { flex-direction: column; }
    .phu-btn-filter, .phu-btn-reset { justify-content: center; }
    .phu-table thead th, .phu-table tbody td { padding: 0.5rem 0.75rem; }
    .phu-indent-1 { padding-left: 0.75rem !important; }
}
</style>

<script>
function toggleFilterExport() {
    const content = document.getElementById('filterExportContent');
    const icon    = document.getElementById('filterToggleIcon');
    if (content.style.display === 'none') {
        content.style.display = 'block';
        icon.classList.remove('bi-chevron-down');
        icon.classList.add('bi-chevron-up');
    } else {
        content.style.display = 'none';
        icon.classList.remove('bi-chevron-up');
        icon.classList.add('bi-chevron-down');
    }
}

function exportData(type) {
    const form   = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    params.append('export', type);
    window.location.href = `{{ route('bendahara.laporan-phu.export') }}?${params.toString()}`;
}

document.addEventListener('DOMContentLoaded', function () {
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});
</script>
@endsection
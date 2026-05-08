@extends('layouts.app')
@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp
<style>
/* ===== GLOBAL RESET (sama dengan neraca) ===== */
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
        <div class="ac-wrapper">
            {{-- ════════════════ PAGE HEADER (gaya neraca) ════════════════ --}}
            <div class="ac-header">
                <div class="ac-header-left">
                    <div class="ac-header-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <div>
                        <h1 class="ac-title">Laporan Arus Kas</h1>
                        <p class="ac-subtitle">{{ $labelBerjalan }}</p>
                    </div>
                </div>
            </div>

            {{-- ════════════════ STATS CARDS (gaya neraca) ════════════════ --}}
            <div class="ac-stats-grid">
                {{-- Arus Kas Operasi --}}
                <div class="ac-stat-card ac-stat-blue">
                    <div class="ac-stat-body">
                        <p class="ac-stat-label">Arus Kas Operasi</p>
                        <h2 class="ac-stat-value {{ $data['totalOperasi'] >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($data['totalOperasi'], 0, ',', '.') }}
                        </h2>
                        <span class="ac-stat-badge">
                            <i class="bi bi-gear-fill"></i> Operasi
                        </span>
                    </div>
                    <div class="ac-stat-icon">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                </div>

                {{-- Arus Kas Investasi --}}
                <div class="ac-stat-card ac-stat-purple">
                    <div class="ac-stat-body">
                        <p class="ac-stat-label">Arus Kas Investasi</p>
                        <h2 class="ac-stat-value {{ $data['totalInvestasi'] >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($data['totalInvestasi'], 0, ',', '.') }}
                        </h2>
                        <span class="ac-stat-badge">
                            <i class="bi bi-graph-up"></i> Investasi
                        </span>
                    </div>
                    <div class="ac-stat-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                </div>

                {{-- Arus Kas Pendanaan --}}
                <div class="ac-stat-card ac-stat-amber">
                    <div class="ac-stat-body">
                        <p class="ac-stat-label">Arus Kas Pendanaan</p>
                        <h2 class="ac-stat-value {{ $data['totalPendanaan'] >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($data['totalPendanaan'], 0, ',', '.') }}
                        </h2>
                        <span class="ac-stat-badge">
                            <i class="bi bi-bank"></i> Pendanaan
                        </span>
                    </div>
                    <div class="ac-stat-icon">
                        <i class="bi bi-bank"></i>
                    </div>
                </div>

                {{-- Saldo Kas Awal --}}
                <div class="ac-stat-card ac-stat-teal">
                    <div class="ac-stat-body">
                        <p class="ac-stat-label">Saldo Kas Awal</p>
                        <h2 class="ac-stat-value">
                            Rp {{ number_format($data['kasAwal'], 0, ',', '.') }}
                        </h2>
                        <span class="ac-stat-badge">
                            <i class="bi bi-wallet2"></i> Awal
                        </span>
                    </div>
                    <div class="ac-stat-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>

                {{-- Saldo Kas Akhir (highlight) --}}
                <div class="ac-stat-card ac-stat-green">
                    <div class="ac-stat-body">
                        <p class="ac-stat-label">Saldo Kas Akhir</p>
                        <h2 class="ac-stat-value {{ $data['kasAkhir'] >= 0 ? 'text-primary' : 'text-danger' }}">
                            Rp {{ number_format($data['kasAkhir'], 0, ',', '.') }}
                        </h2>
                        <span class="ac-stat-badge">
                            <i class="bi bi-cash-stack"></i> Akhir
                        </span>
                    </div>
                    <div class="ac-stat-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT (gaya neraca) ════════════════ --}}
            <div class="ac-card">
                <button type="button" class="ac-card-header ac-toggle-btn" onclick="toggleFilterExport()">
                    <span class="ac-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="display: none;">
                    <div class="ac-filter-body">
                        {{-- Filter --}}
                        <div class="ac-filter-section">
                            <p class="ac-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Periode
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.arus-kas.index') }}">
                                <div class="ac-filter-grid">
                                    <div class="ac-filter-item">
                                        <label class="ac-label">Dari Tanggal</label>
                                        <input type="date" name="dari" class="ac-input" value="{{ $dari }}">
                                    </div>
                                    <div class="ac-filter-item">
                                        <label class="ac-label">Sampai Tanggal</label>
                                        <input type="date" name="sampai" class="ac-input" value="{{ $sampai }}">
                                    </div>
                                </div>
                                <div class="ac-filter-actions">
                                    <button type="submit" class="ac-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.arus-kas.index') }}" class="ac-btn-reset">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>

                        {{-- Export --}}
                        <div class="ac-export-section">
                            <p class="ac-section-label">
                                <i class="bi bi-download"></i> Export Data
                            </p>
                            <div class="ac-export-btns">
                                <button onclick="exportData('excel')" class="ac-btn-excel">
                                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                                </button>
                                <button onclick="exportData('pdf')" class="ac-btn-pdf">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                                </button>
                            </div>
                            <p class="ac-export-note">
                                <i class="bi bi-info-circle"></i>
                                Export akan menggunakan filter aktif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL ARUS KAS (gaya neraca) ════════════════ --}}
            <div class="ac-card">
                <div class="ac-card-header">
                    <span class="ac-card-title">
                        <i class="bi bi-table"></i>
                        Laporan Arus Kas
                        @if($unit)
                            <span class="ac-badge-unit">{{ strtoupper($unit) }}</span>
                        @endif
                    </span>
                </div>

                <div class="ac-table-wrap">
                    <table class="ac-table">
                        <colgroup>
                            <col class="c-uraian">
                            <col class="c-nominal">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>URAIAN</th>
                                <th class="text-end">JUMLAH</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- A. AKTIVITAS OPERASI --}}
                            <tr class="ac-row-group">
                                <td colspan="2"><strong class="ac-group-label">Arus Kas dari Aktivitas Operasi</strong></td>
                            </tr>
                            @foreach($data['penyesuaian'] as $item)
                            <tr class="ac-row-data">
                                <td class="ac-uraian">{{ $item['nama'] }}</td>
                                <td class="text-end ac-amount {{ $item['nilai'] < 0 ? 'ac-minus' : '' }}">
                                    {{ number_format($item['nilai'], 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                            <tr class="ac-row-data">
                                <td class="ac-uraian">Sisa Hasil Usaha Periode Berjalan</td>
                                <td class="text-end ac-amount {{ $data['shu'] < 0 ? 'ac-minus' : '' }}">
                                    {{ number_format($data['shu'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="ac-row-subtotal">
                                <td><strong>Jumlah Arus Kas Operasi</strong></td>
                                <td class="text-end ac-amount {{ $data['totalOperasi'] < 0 ? 'ac-minus' : '' }}">
                                    {{ number_format($data['totalOperasi'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="ac-row-spacer"><td colspan="2"></td></tr>

                            {{-- B. AKTIVITAS INVESTASI --}}
                            @if(count($data['investasi']) > 0)
                            <tr class="ac-row-group">
                                <td colspan="2"><strong class="ac-group-label">Arus Kas dari Aktivitas Investasi</strong></td>
                            </tr>
                            @foreach($data['investasi'] as $item)
                            <tr class="ac-row-data">
                                <td class="ac-uraian">{{ $item['nama'] }}</td>
                                <td class="text-end ac-amount {{ $item['nilai'] < 0 ? 'ac-minus' : '' }}">
                                    {{ number_format($item['nilai'], 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                            <tr class="ac-row-subtotal">
                                <td><strong>Jumlah Arus Kas Investasi</strong></td>
                                <td class="text-end ac-amount {{ $data['totalInvestasi'] < 0 ? 'ac-minus' : '' }}">
                                    {{ number_format($data['totalInvestasi'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="ac-row-spacer"><td colspan="2"></td></tr>
                            @endif

                            {{-- C. AKTIVITAS PENDANAAN --}}
                            @if(count($data['pendanaan']) > 0)
                            <tr class="ac-row-group">
                                <td colspan="2"><strong class="ac-group-label">Arus Kas dari Aktivitas Pendanaan</strong></td>
                            </tr>
                            @foreach($data['pendanaan'] as $item)
                            <tr class="ac-row-data">
                                <td class="ac-uraian">{{ $item['nama'] }}</td>
                                <td class="text-end ac-amount {{ $item['nilai'] < 0 ? 'ac-minus' : '' }}">
                                    {{ number_format($item['nilai'], 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                            <tr class="ac-row-subtotal">
                                <td><strong>Jumlah Arus Kas Pendanaan</strong></td>
                                <td class="text-end ac-amount {{ $data['totalPendanaan'] < 0 ? 'ac-minus' : '' }}">
                                    {{ number_format($data['totalPendanaan'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="ac-row-spacer"><td colspan="2"></td></tr>
                            @endif

                            {{-- KENAIKAN BERSIH & SALDO --}}
                            <tr class="ac-row-total">
                                <td><strong>KENAIKAN (PENURUNAN) KAS BERSIH</strong></td>
                                <td class="text-end">
                                    {{ number_format($data['totalOperasi'] + $data['totalInvestasi'] + $data['totalPendanaan'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="ac-row-data">
                                <td>Saldo Kas Awal Periode</td>
                                <td class="text-end">{{ number_format($data['kasAwal'], 0, ',', '.') }}</td>
                            </tr>
                            <tr class="ac-row-total ac-row-final">
                                <td><strong>SALDO KAS AKHIR PERIODE</strong></td>
                                <td class="text-end fw-bold">{{ number_format($data['kasAkhir'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- /.ac-wrapper --}}
    </div>{{-- /.col-lg-9 --}}
</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ════════════════════════════════════════════
   AC-WRAPPER – gaya identik dengan NC-WRAPPER
════════════════════════════════════════════ */
.ac-wrapper {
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

    --blue:     #6366f1;
    --blue-dim: rgba(99,102,241,.12);
    --blue-bdr: rgba(99,102,241,.25);
    --purple:   #8b5cf6;
    --purple-dim: rgba(139,92,246,.12);
    --purple-bdr: rgba(139,92,246,.25);
    --amber:    #d97706;
    --amber-dim:rgba(217,119,6,.12);
    --amber-bdr:rgba(217,119,6,.25);
    --teal:     #0d9488;
    --teal-dim: rgba(13,148,136,.12);
    --teal-bdr: rgba(13,148,136,.25);
    --green:    #16a34a;
    --green-dim:rgba(22,163,74,.12);
    --green-bdr:rgba(22,163,74,.25);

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
.ac-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 6px rgba(139,92,246,.08);
}
.ac-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.ac-header-icon {
    width: 48px; height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: var(--acc); flex-shrink: 0;
}
.ac-title {
    font-size: 1.15rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0; letter-spacing: -0.01em;
}
.ac-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

/* ── STATS GRID (5 kolom, responsif) ── */
.ac-stats-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 1rem;
}
.ac-stat-card {
    border-radius: var(--radius);
    border: 1px solid var(--border);
    background: var(--surface);
    padding: 1rem 1rem 0.9rem;
    display: flex; align-items: center; justify-content: space-between;
    gap: 0.75rem; position: relative; overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.ac-stat-card::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}
.ac-stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(139,92,246,.12); }

.ac-stat-blue  { border-color: var(--blue-bdr); }
.ac-stat-blue::before { background: var(--blue); }
.ac-stat-blue .ac-stat-icon  { color: var(--blue);  background: var(--blue-dim);  border-color: var(--blue-bdr); }
.ac-stat-blue .ac-stat-badge { color: var(--blue);  background: var(--blue-dim);  border-color: var(--blue-bdr); }

.ac-stat-purple  { border-color: var(--purple-bdr); }
.ac-stat-purple::before { background: var(--purple); }
.ac-stat-purple .ac-stat-icon  { color: var(--purple);  background: var(--purple-dim);  border-color: var(--purple-bdr); }
.ac-stat-purple .ac-stat-badge { color: var(--purple);  background: var(--purple-dim);  border-color: var(--purple-bdr); }

.ac-stat-amber { border-color: var(--amber-bdr); }
.ac-stat-amber::before { background: var(--amber); }
.ac-stat-amber .ac-stat-icon  { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.ac-stat-amber .ac-stat-badge { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }

.ac-stat-teal  { border-color: var(--teal-bdr); }
.ac-stat-teal::before { background: var(--teal); }
.ac-stat-teal .ac-stat-icon  { color: var(--teal);  background: var(--teal-dim);  border-color: var(--teal-bdr); }
.ac-stat-teal .ac-stat-badge { color: var(--teal);  background: var(--teal-dim);  border-color: var(--teal-bdr); }

.ac-stat-green { border-color: var(--green-bdr); }
.ac-stat-green::before { background: var(--green); }
.ac-stat-green .ac-stat-icon  { color: var(--green); background: var(--green-dim); border-color: var(--green-bdr); }
.ac-stat-green .ac-stat-badge { color: var(--green); background: var(--green-dim); border-color: var(--green-bdr); }

.ac-stat-body  { flex: 1; min-width: 0; }
.ac-stat-label {
    font-size: 0.7rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: 0.06em;
    color: var(--muted); margin: 0 0 0.3rem;
}
.ac-stat-value {
    font-size: 1rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0 0 0.4rem;
    line-height: 1.1; white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis;
}
.ac-stat-badge {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 0.65rem; font-weight: 600;
    padding: 2px 8px; border-radius: 20px; border: 1px solid;
}
.ac-stat-icon {
    width: 44px; height: 44px;
    border-radius: var(--radius-sm); border: 1px solid;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; flex-shrink: 0;
}

/* ── CARD ── */
.ac-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.ac-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
    width: 100%; text-align: left;
}
button.ac-card-header { border: none; cursor: pointer; transition: background .15s; }
button.ac-card-header:hover { background: rgba(139,92,246,.07); }
.ac-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.ac-card-title i { color: var(--acc); font-size: 1rem; }
.ac-badge-unit {
    background: var(--acc-dim); color: var(--acc);
    font-size: 0.7rem; padding: 0.2rem 0.6rem;
    border-radius: 20px; font-weight: 600;
    margin-left: 0.5rem;
}

/* ── FILTER BODY ── */
.ac-filter-body {
    padding: 1.25rem; background: var(--surface2);
    display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem;
}
@media (max-width: 991px) { .ac-filter-body { grid-template-columns: 1fr; } }

.ac-filter-section, .ac-export-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 1.25rem;
}
.ac-section-label {
    display: flex; align-items: center; gap: 0.4rem;
    font-size: 0.72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    color: var(--acc); margin: 0 0 1rem;
}
.ac-filter-grid {
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 1rem; margin-bottom: 1.25rem;
}
.ac-label {
    display: block; font-size: 0.72rem; font-weight: 600;
    color: var(--muted); margin-bottom: 0.3rem;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.ac-input {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s; outline: none;
}
.ac-input:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
.ac-filter-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.ac-btn-filter {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--acc); color: #fff; border: none;
    padding: 0.55rem 1.1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.84rem; cursor: pointer; transition: all .2s;
}
.ac-btn-filter:hover { background: #6d28d9; transform: translateY(-1px); }
.ac-btn-reset {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--surface2); color: var(--muted);
    border: 1px solid var(--border2); padding: 0.55rem 1.1rem;
    border-radius: var(--radius-sm); font-weight: 600;
    font-size: 0.84rem; text-decoration: none; transition: all .2s;
}
.ac-btn-reset:hover { color: var(--text); border-color: var(--acc-bdr); }
.ac-export-btns { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 0.875rem; }
.ac-btn-excel, .ac-btn-pdf {
    display: flex; align-items: center; justify-content: center;
    gap: 0.5rem; padding: 0.65rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.875rem; border: none;
    cursor: pointer; transition: all .2s;
}
.ac-btn-excel { background: rgba(22,163,74,.1); color: #16a34a; border: 1px solid rgba(22,163,74,.2); }
.ac-btn-excel:hover { background: #16a34a; color: #fff; }
.ac-btn-pdf { background: var(--acc-dim); color: var(--acc); border: 1px solid var(--acc-bdr); }
.ac-btn-pdf:hover { background: var(--acc); color: #fff; }
.ac-export-note { font-size: 0.7rem; color: var(--muted); display: flex; align-items: center; gap: 0.35rem; margin: 0; }

/* ── TABEL ── */
.ac-table-wrap { overflow-x: auto; }
.ac-table {
    width: 100%; border-collapse: collapse;
    font-size: 0.85rem; color: var(--text);
}
.ac-table col.c-uraian  { width: 70%; }
.ac-table col.c-nominal { width: 30%; }

.ac-table thead tr { background: var(--acc); }
.ac-table thead th {
    padding: 0.65rem 1rem;
    font-size: 0.7rem; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase;
    color: #fff; border: 1px solid rgba(255,255,255,.15);
    white-space: normal;
}
.ac-table thead th.text-end { text-align: right; }

.ac-table tbody td {
    padding: 0.5rem 1rem;
    border-right: 1px solid var(--border);
    border-bottom: 1px solid rgba(139,92,246,.07);
    vertical-align: middle;
}
.ac-table tbody td.text-end { text-align: right; white-space: nowrap; font-family: var(--mono); }

/* Row styles */
.ac-row-group td {
    background: var(--bg-group, rgba(139,92,246,.06));
}
.ac-group-label {
    font-size: 0.75rem; font-weight: 700;
    letter-spacing: 0.5px; color: rgba(46,26,110,.9);
    text-transform: uppercase;
}
.ac-row-data:hover td { background: rgba(139,92,246,.04); }
.ac-row-subtotal td {
    border-top: 1px solid var(--border2);
    background: var(--bg-sub, rgba(139,92,246,.09));
    font-weight: 600;
}
.ac-row-total td {
    background: var(--acc); color: #fff; font-weight: 700;
    font-size: 0.85rem; border-top: 2px solid rgba(46,26,110,.4);
    padding: 0.6rem 1rem;
}
.ac-row-total .text-end { font-family: var(--mono); }
.ac-row-final td { border-bottom: 3px double rgba(46,26,110,.4); }
.ac-row-spacer td { padding: 6px 0 !important; border: none !important; background: transparent !important; }
.ac-amount { font-family: var(--mono); font-weight: 600; color: var(--acc); }
.ac-minus  { color: var(--red, #dc2626) !important; }

/* Responsive */
@media (max-width: 1199px) {
    .ac-stats-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 767px) {
    .ac-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ac-stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
    .ac-stat-value { font-size: 0.9rem; }
    .ac-filter-body { grid-template-columns: 1fr; }
    .ac-filter-actions { flex-direction: column; }
    .ac-btn-filter, .ac-btn-reset { justify-content: center; }
    .ac-table thead th, .ac-table tbody td { padding: 0.5rem 0.75rem; }
}
@media (max-width: 480px) {
    .ac-stats-grid { grid-template-columns: 1fr; }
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
    window.location.href = `{{ route('bendahara.arus-kas.export') }}?${params.toString()}`;
}

document.addEventListener('DOMContentLoaded', function () {
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});
</script>
@endsection
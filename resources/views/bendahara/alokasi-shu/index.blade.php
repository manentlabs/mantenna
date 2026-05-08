@extends('layouts.app')
@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

<style>
/* ── RESET BACKGROUND ── */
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

/* ═══════════════════════════════════════════════════
   CK-WRAPPER
═══════════════════════════════════════════════════ */
.ck-wrapper {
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
    --radius:   12px;
    --radius-sm:8px;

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
.ck-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 6px rgba(139,92,246,.08);
}
.ck-header-left { display: flex; align-items: center; gap: 1rem; }
.ck-header-icon {
    width: 48px; height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: var(--acc); flex-shrink: 0;
}
.ck-title  { font-size: 1.15rem; font-weight: 700; color: rgba(46,26,110,.95); margin: 0; letter-spacing: -0.01em; }
.ck-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

/* ── ALERT ── */
.ck-alert-success {
    background: #dcfce7; color: #166534; border-left: 4px solid #16a34a;
    padding: 0.75rem 1rem; border-radius: var(--radius-sm);
    display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem;
}
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #166534; }

/* ── STATS GRID ── */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}
.ck-stat-card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border2);
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ck-stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(139,92,246,.1); }
.ck-stat-icon {
    width: 56px; height: 56px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; color: white; flex-shrink: 0;
}
.ck-stat-value { font-size: 1.25rem; font-weight: 700; color: rgba(46,26,110,.95); line-height: 1; }
.ck-stat-label { font-size: 0.75rem; color: var(--muted); margin-top: 0.25rem; }

/* ── CARD ── */
.ck-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.ck-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
}
.ck-toggle-btn {
    cursor: pointer;
    user-select: none;
    transition: background .15s;
    border: none;
    width: 100%;
    text-align: left;
}
.ck-toggle-btn:hover { background: rgba(139,92,246,.07); }
.ck-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.ck-card-title i { color: var(--acc); font-size: 1rem; }

/* ── FILTER ── */
.ck-filter-body {
    padding: 1rem 1.25rem;
    background: var(--surface2);
    display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem;
}
.ck-filter-section, .ck-export-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 1rem 1.25rem;
}
.ck-section-label {
    display: flex; align-items: center; gap: 0.4rem;
    font-size: 0.72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    color: var(--acc); margin: 0 0 1rem;
}
.ck-filter-grid {
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 1rem; margin-bottom: 1.25rem;
}
.ck-label {
    display: block; font-size: 0.72rem; font-weight: 600;
    color: var(--muted); margin-bottom: 0.3rem;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.ck-input {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s; outline: none;
}
.ck-input:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
.ck-filter-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.ck-btn-filter {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--acc); color: #fff; border: none;
    padding: 0.55rem 1.1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.84rem; cursor: pointer; transition: all .2s;
}
.ck-btn-filter:hover { background: #6d28d9; transform: translateY(-1px); }
.ck-btn-reset {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--surface2); color: var(--muted);
    border: 1px solid var(--border2); padding: 0.55rem 1.1rem;
    border-radius: var(--radius-sm); font-weight: 600;
    font-size: 0.84rem; text-decoration: none; transition: all .2s;
}
.ck-btn-reset:hover { color: var(--text); border-color: var(--acc-bdr); }
.ck-export-btns { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 0.875rem; }
.ck-btn-excel, .ck-btn-pdf {
    display: flex; align-items: center; justify-content: center;
    gap: 0.5rem; padding: 0.65rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.875rem; border: none;
    cursor: pointer; transition: all .2s;
}
.ck-btn-excel { background: rgba(22,163,74,.1); color: #16a34a; border: 1px solid rgba(22,163,74,.2); }
.ck-btn-excel:hover { background: #16a34a; color: #fff; }
.ck-btn-pdf { background: var(--acc-dim); color: var(--acc); border: 1px solid var(--acc-bdr); }
.ck-btn-pdf:hover { background: var(--acc); color: #fff; }
.ck-export-note { font-size: 0.7rem; color: var(--muted); display: flex; align-items: center; gap: 0.35rem; margin: 0; }

/* ── TABEL ── */
.ck-table-wrap { overflow-x: auto; }
.ck-table {
    width: 100%; border-collapse: collapse;
    font-size: 0.85rem; color: var(--text);
}
.ck-table thead tr { background: var(--acc); }
.ck-table thead th {
    padding: 0.65rem 0.75rem;
    font-size: 0.7rem; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase;
    color: #fff; border: 1px solid rgba(255,255,255,.15);
    white-space: nowrap;
}
.ck-table thead th.text-end    { text-align: right; }
.ck-table thead th.text-center { text-align: center; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-table tbody tr:last-child td { border-bottom: none; }
.ck-row-total { background: var(--surface2); font-weight: 700; }
.ck-row-empty td { padding: 2rem; text-align: center; color: var(--muted); }

/* ── ACTION BUTTONS ── */
.ck-action-buttons { display: flex; gap: 0.5rem; justify-content: center; }
.ck-btn-icon {
    width: 32px; height: 32px; border: none; border-radius: 8px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.875rem; cursor: pointer; transition: all 0.2s;
}
.ck-btn-edit   { background: #fef3c7; color: #92400e; }
.ck-btn-edit:hover   { background: #fbbf24; color: white; }
.ck-btn-delete { background: #ffe4e6; color: #be123c; }
.ck-btn-delete:hover { background: #dc3545; color: white; }
.ck-btn-primary {
    background: var(--acc); color: white; border: none;
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem;
    display: inline-flex; align-items: center; gap: 0.5rem;
    cursor: pointer; transition: all 0.2s;
}
.ck-btn-primary:hover { background: #6d28d9; transform: translateY(-1px); }
.ck-btn-secondary {
    background: var(--surface2); color: var(--muted);
    border: 1px solid var(--border2);
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem; cursor: pointer;
    transition: background .2s;
}
.ck-btn-secondary:hover { background: #e9e5f5; }

/* ══════════════════════════════════════════════════
   MODAL – PERBAIKAN UTAMA
   Jangan override .modal-backdrop opacity!
   Bootstrap mengelolanya sendiri (default 0.5).
   Override opacity: 1 menyebabkan backdrop solid
   hitam menutupi modal → klik dianggap klik luar.
══════════════════════════════════════════════════ */

/* Hanya bersihkan style default Bootstrap pada .modal-content */
.modal-content {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

/* Kontainer modal kustom kita */
.ck-modal-content {
    background: #ffffff;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
    position: relative;
    z-index: 1;
}
.ck-modal-header {
    padding: 1.25rem;
    background: #f8fafc;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.ck-modal-title-wrap { display: flex; align-items: center; gap: 1rem; }
.ck-modal-icon {
    width: 44px; height: 44px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.25rem; flex-shrink: 0;
}
.ck-modal-title-wrap h5 { margin: 0; font-size: 1rem; font-weight: 700; color: rgba(46,26,110,.95); }
.ck-modal-title-wrap p  { margin: 0; font-size: 0.75rem; color: var(--muted); }
.ck-modal-close {
    width: 32px; height: 32px; border: none;
    background: rgba(139,92,246,.1);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: var(--muted); transition: all 0.2s;
    flex-shrink: 0;
}
.ck-modal-close:hover { background: rgba(139,92,246,.2); color: var(--acc); }
.ck-modal-body {
    padding: 1.5rem;
    background: #ffffff;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
.ck-form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.ck-select {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    background: #ffffff;
    font-size: 0.84rem; color: var(--text);
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}
.ck-select:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
.ck-input-group {
    display: flex; align-items: center;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    overflow: hidden;
    background: #ffffff;
    transition: border-color .2s, box-shadow .2s;
}
.ck-input-group:focus-within { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
.ck-input-group .ck-input {
    border: none;
    border-radius: 0;
    background: #ffffff;
    box-shadow: none !important;
}
.ck-input-addon {
    padding: 0 0.75rem;
    background: #f8fafc;
    color: var(--muted);
    border-left: 1px solid var(--border2);
    font-size: 0.84rem;
    white-space: nowrap;
}
.ck-hint { font-size: 0.7rem; color: var(--muted); }
.ck-modal-footer {
    padding: 1rem 1.5rem;
    background: #f8fafc;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
}

/* ── RESPONSIVE ── */
@media (max-width: 991px) {
    .ck-stats-grid    { grid-template-columns: repeat(2, 1fr); }
    .ck-filter-body   { grid-template-columns: 1fr; }
    .ck-wrapper       { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper        { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-stats-grid     { grid-template-columns: 1fr; }
    .ck-filter-actions { flex-direction: column; }
    .ck-table thead th,
    .ck-table tbody td { padding: 0.4rem 0.5rem; font-size: 0.75rem; white-space: normal; }
}
</style>

<div class="container-fluid">
<div class="row">

    {{-- ── Sidebar ── --}}
    <div class="col-lg-3 col-md-4 mb-4">
        @include('layouts.menu-bendahara')
    </div>

    {{-- ── Main Content ── --}}
    <div class="col-lg-9 col-md-8">
        <div class="ck-wrapper">

            {{-- ════ PAGE HEADER ════ --}}
            <div class="ck-header">
                <div class="ck-header-left">
                    <div class="ck-header-icon">
                        <i class="bi bi-pie-chart-fill"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Alokasi Sisa Hasil Usaha</h1>
                        <p class="ck-subtitle">{{ $labelBerjalan }}</p>
                    </div>
                </div>
            </div>

            {{-- ════ ALERT ════ --}}
            @if(session('success'))
            <div class="ck-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- ════ STATS GRID ════ --}}
            <div class="ck-stats-grid">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background:#7c3aed;">
                        <i class="bi bi-calculator"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($data['shu'], 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total SHU (PHU)</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background:#3b82f6;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($data['shuAnggota'], 0, ',', '.') }}</div>
                        <div class="ck-stat-label">SHU Bagian Anggota</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background:#f59e0b;">
                        <i class="bi bi-percent"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ number_format($data['totalPersentase'], 0, ',', '.') }}%</div>
                        <div class="ck-stat-label">Total Persentase</div>
                    </div>
                </div>
            </div>

            {{-- ════ FILTER & EXPORT ════ --}}
            <div class="ck-card">
                {{-- Gunakan <div> bukan <button> agar tidak ada konflik event Bootstrap --}}
                <div class="ck-card-header ck-toggle-btn" onclick="toggleFilterExport()" role="button" tabindex="0"
                     onkeydown="if(event.key==='Enter'||event.key===' ')toggleFilterExport()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter &amp; Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </div>

                <div id="filterExportContent" style="display:none;">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Periode
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.alokasi-shu.index') }}">
                                <div class="ck-filter-grid">
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Dari Tanggal</label>
                                        <input type="date" name="dari" class="ck-input" value="{{ $dari }}">
                                    </div>
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Sampai Tanggal</label>
                                        <input type="date" name="sampai" class="ck-input" value="{{ $sampai }}">
                                    </div>
                                </div>
                                <div class="ck-filter-actions">
                                    <button type="submit" class="ck-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.alokasi-shu.index') }}" class="ck-btn-reset">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>

                        {{-- Export --}}
                        <div class="ck-export-section">
                            <p class="ck-section-label">
                                <i class="bi bi-download"></i> Export Data
                            </p>
                            <div class="ck-export-btns">
                                <button type="button" onclick="exportData('excel')" class="ck-btn-excel">
                                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                                </button>
                                <button type="button" onclick="exportData('pdf')" class="ck-btn-pdf">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                                </button>
                            </div>
                            <p class="ck-export-note">
                                <i class="bi bi-info-circle"></i>
                                Export menggunakan filter aktif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ════ TABEL ALOKASI SHU ════ --}}
            <div class="ck-card">
                <div class="ck-card-header">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Alokasi SHU
                    </span>
                </div>
                <div class="ck-table-wrap">
                    <table class="ck-table">
                        <colgroup>
                            <col style="width:5%">
                            <col style="width:33%">
                            <col style="width:12%">
                            <col style="width:5%">
                            <col style="width:20%">
                            <col style="width:5%">
                            <col style="width:20%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Keterangan</th>
                                <th class="text-center">Persentase</th>
                                <th class="text-center"></th>
                                <th class="text-end">PHU</th>
                                <th class="text-center"></th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['items'] as $i => $item)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ $item['keterangan'] }}</td>
                                <td class="text-center">{{ number_format($item['persentase'], 0, ',', '.') }}%</td>
                                <td class="text-center text-muted small">Rp</td>
                                <td class="text-end">{{ number_format($data['shu'], 0, ',', '.') }}</td>
                                <td class="text-center text-muted small">Rp</td>
                                <td class="text-end fw-semibold">{{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            <tr class="ck-row-total">
                                <td colspan="2" class="fw-bold">TOTAL AKTIVA</td>
                                <td class="text-center fw-bold">{{ number_format($data['totalPersentase'], 0, ',', '.') }}%</td>
                                <td class="text-center text-muted small">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['shu'], 0, ',', '.') }}</td>
                                <td class="text-center text-muted small">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['totalJumlah'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ════ TABEL ALOKASI SHU ANGGOTA ════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content:space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-people"></i> Alokasi SHU Anggota
                    </span>
                    <button type="button" class="ck-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
                </div>
                <div class="ck-table-wrap">
                    <table class="ck-table">
                        <colgroup>
                            <col style="width:5%">
                            <col style="width:35%">
                            <col style="width:12%">
                            <col style="width:5%">
                            <col style="width:20%">
                            <col style="width:5%">
                            <col style="width:13%">
                            <col style="width:5%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Keterangan</th>
                                <th class="text-center">Persentase</th>
                                <th class="text-center"></th>
                                <th class="text-end">SHU Anggota</th>
                                <th class="text-center"></th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data['alokasiJasa'] as $i => $item)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ $item['keterangan'] }}</td>
                                <td class="text-center">{{ number_format($item['persentase'], 0, ',', '.') }}%</td>
                                <td class="text-center text-muted small">Rp</td>
                                <td class="text-end">{{ number_format($data['shuAnggota'], 0, ',', '.') }}</td>
                                <td class="text-center text-muted small">Rp</td>
                                <td class="text-end fw-semibold">{{ number_format($item['jumlah'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="ck-action-buttons">
                                        <button type="button"
                                            class="ck-btn-icon ck-btn-edit"
                                            onclick="openEdit({{ $item['id'] }}, '{{ addslashes($item['keterangan']) }}', {{ $item['persentase'] }})"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="POST"
                                            action="{{ route('bendahara.alokasi-shu.persentase.destroy', $item['id']) }}"
                                            onsubmit="return confirm('Hapus item ini?')"
                                            style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="ck-btn-icon ck-btn-delete" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="ck-row-empty">
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox"></i> Belum ada data. Klik <strong>Tambah</strong> untuk menambahkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>{{-- /.col-lg-9 --}}
</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}


{{-- ══════════════════ MODAL TAMBAH ══════════════════ --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="labelModalTambah" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="ck-modal-content">

                <div class="ck-modal-header">
                    <div class="ck-modal-title-wrap">
                        <div class="ck-modal-icon" style="background:#7c3aed;">
                            <i class="bi bi-plus-circle"></i>
                        </div>
                        <div>
                            <h5 id="labelModalTambah">Tambah Alokasi Persentase</h5>
                            <p>Alokasi SHU Anggota</p>
                        </div>
                    </div>
                    <button type="button" class="ck-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('bendahara.alokasi-shu.persentase.store') }}">
                    @csrf
                    <div class="ck-modal-body">
                        <div class="ck-form-group">
                            <label class="ck-label" for="selectTambah">Keterangan</label>
                            <select name="keterangan" id="selectTambah" class="ck-select"
                                    onchange="toggleCustomTambah(this.value)">
                                @foreach($pilihanKeterangan as $pilihan)
                                    <option value="{{ $pilihan }}">{{ $pilihan }}</option>
                                @endforeach
                                <option value="lainnya">— Lainnya (isi manual) —</option>
                            </select>
                        </div>
                        <div class="ck-form-group" id="wrapCustomTambah" style="display:none;">
                            <label class="ck-label" for="inputCustomTambah">Keterangan Lainnya</label>
                            <input type="text" name="keterangan_custom" id="inputCustomTambah" class="ck-input">
                        </div>
                        <div class="ck-form-group">
                            <label class="ck-label" for="inputPersentaseTambah">Persentase (%)</label>
                            <div class="ck-input-group">
                                <input type="number" name="persentase" id="inputPersentaseTambah"
                                       class="ck-input" placeholder="0"
                                       min="0" max="100" step="0.01" required>
                                <span class="ck-input-addon">%</span>
                            </div>
                            <small class="ck-hint">Masukkan angka 0–100</small>
                        </div>
                    </div>
                    <div class="ck-modal-footer">
                        <button type="button" class="ck-btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="ck-btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>


{{-- ══════════════════ MODAL EDIT ══════════════════ --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="labelModalEdit" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="ck-modal-content">

                <div class="ck-modal-header">
                    <div class="ck-modal-title-wrap">
                        <div class="ck-modal-icon" style="background:#f59e0b;">
                            <i class="bi bi-pencil"></i>
                        </div>
                        <div>
                            <h5 id="labelModalEdit">Edit Alokasi Persentase</h5>
                            <p>Alokasi SHU Anggota</p>
                        </div>
                    </div>
                    <button type="button" class="ck-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form method="POST" id="formEdit" action="">
                    @csrf @method('PUT')
                    <div class="ck-modal-body">
                        <div class="ck-form-group">
                            <label class="ck-label" for="selectEdit">Keterangan</label>
                            <select name="keterangan" id="selectEdit" class="ck-select"
                                    onchange="toggleCustomEdit(this.value)">
                                @foreach($pilihanKeterangan as $pilihan)
                                    <option value="{{ $pilihan }}">{{ $pilihan }}</option>
                                @endforeach
                                <option value="lainnya">— Lainnya (isi manual) —</option>
                            </select>
                        </div>
                        <div class="ck-form-group" id="wrapCustomEdit" style="display:none;">
                            <label class="ck-label" for="inputCustomEdit">Keterangan Lainnya</label>
                            <input type="text" name="keterangan_custom" id="inputCustomEdit" class="ck-input">
                        </div>
                        <div class="ck-form-group">
                            <label class="ck-label" for="inputPersentaseEdit">Persentase (%)</label>
                            <div class="ck-input-group">
                                <input type="number" name="persentase" id="inputPersentaseEdit"
                                       class="ck-input" placeholder="0"
                                       min="0" max="100" step="0.01" required>
                                <span class="ck-input-addon">%</span>
                            </div>
                            <small class="ck-hint">Masukkan angka 0–100</small>
                        </div>
                    </div>
                    <div class="ck-modal-footer">
                        <button type="button" class="ck-btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="ck-btn-primary">
                            <i class="bi bi-check-lg"></i> Perbarui
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>


<script>
/* ── Toggle filter panel ── */
function toggleFilterExport() {
    const content = document.getElementById('filterExportContent');
    const icon    = document.getElementById('filterToggleIcon');
    const open    = content.style.display === 'none' || content.style.display === '';
    content.style.display = open ? 'block' : 'none';
    icon.className = open ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
}

/* ── Export ── */
function exportData(type) {
    const form   = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    params.append('export', type);
    window.location.href = '{{ route("bendahara.alokasi-shu.export") }}?' + params.toString();
}

/* ── Tambah: toggle field kustom ── */
function toggleCustomTambah(val) {
    const wrap = document.getElementById('wrapCustomTambah');
    const inp  = document.getElementById('inputCustomTambah');
    const show = val === 'lainnya';
    wrap.style.display = show ? 'block' : 'none';
    inp.required = show;
    if (!show) inp.value = '';
}

/* ── Edit: toggle field kustom ── */
function toggleCustomEdit(val) {
    const wrap = document.getElementById('wrapCustomEdit');
    const inp  = document.getElementById('inputCustomEdit');
    const show = val === 'lainnya';
    wrap.style.display = show ? 'block' : 'none';
    inp.required = show;
}

/* ── Buka modal edit dengan data yang benar ── */
function openEdit(id, keterangan, persentase) {
    const pilihanKeterangan = @json($pilihanKeterangan);

    document.getElementById('formEdit').action =
        '{{ url("bendahara/alokasi-shu/persentase") }}/' + id;

    document.getElementById('inputPersentaseEdit').value = persentase;

    const select = document.getElementById('selectEdit');
    if (pilihanKeterangan.includes(keterangan)) {
        select.value = keterangan;
        toggleCustomEdit(keterangan);
    } else {
        select.value = 'lainnya';
        document.getElementById('inputCustomEdit').value = keterangan;
        toggleCustomEdit('lainnya');
    }

    const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
    modal.show();
}

/* ── Cegah duplikasi history saat modal ditutup ── */
document.addEventListener('DOMContentLoaded', function () {
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});
</script>
@endsection
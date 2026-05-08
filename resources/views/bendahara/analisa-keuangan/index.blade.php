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
        <div class="ck-wrapper">

            {{-- ════════════════ PAGE HEADER ════════════════ --}}
            <div class="ck-header">
                <div class="ck-header-left">
                    <div class="ck-header-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Analisa Kinerja Keuangan</h1>
                        <p class="ck-subtitle">{{ $labelBerjalan }}</p>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="ck-card">
                <button type="button" class="ck-card-header ck-toggle-btn" onclick="toggleFilterExport()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="display: none;">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Periode
                            </p>
                            <form method="GET" action="{{ route('bendahara.analisa-keuangan.index') }}">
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
                                    <a href="{{ route('bendahara.analisa-keuangan.index') }}" class="ck-btn-reset">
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
                                <button onclick="exportData('excel')" class="ck-btn-excel">
                                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                                </button>
                                <button onclick="exportData('pdf')" class="ck-btn-pdf">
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

            {{-- ════════════════ RINGKASAN POSISI KEUANGAN ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header">
                    <span class="ck-card-title">
                        <i class="bi bi-bar-chart-fill"></i>
                        Ringkasan Posisi Keuangan
                        @if($unit)
                            <span class="ck-badge-unit">{{ strtoupper($unit) }}</span>
                        @endif
                    </span>
                    <span class="ck-tahun-buku">Periode {{ $labelBerjalan }}</span>
                </div>

                <div class="ck-table-wrap">
                    <table class="ck-table">
                        <colgroup>
                            <col style="width: 60%">
                            <col style="width: 40%">
                        </colgroup>
                        <tbody>
                            @foreach($data['posisi'] as $pos)
                            <tr>
                                <td class="fw-bold" style="padding-left: 1rem;">{{ $pos['label'] }}</td>
                                <td class="text-end ck-amount
                                    @isset($pos['shu'])
                                        {{ $pos['shu'] >= 0 ? 'text-success' : 'text-danger' }}
                                    @endisset
                                ">
                                    {{ $pos['nilai'] }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ════════════════ RASIO KEUANGAN ════════════════ --}}
            @foreach($data['rasio'] as $kelompok)
            <div class="ck-card">
                <div class="ck-card-header">
                    <span class="ck-card-title">
                        <i class="bi bi-calculator"></i>
                        {{ $kelompok['kelompok'] }}
                    </span>
                    <span class="ck-tahun-buku">{{ $kelompok['deskripsi'] }}</span>
                </div>

                <div class="ck-table-wrap">
                    <table class="ck-table ck-table-rasio">
                        <colgroup>
                            <col style="width: 25%">
                            <col style="width: 35%">
                            <col style="width: 15%">
                            <col style="width: 12%">
                            <col style="width: 13%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>RASIO</th>
                                <th>RUMUS</th>
                                <th class="text-end">NILAI</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">ACUAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelompok['items'] as $item)
                            <tr>
                                <td class="fw-bold">{{ $item['nama'] }}</td>
                                <td class="text-muted" style="font-size: 0.75rem;">{{ $item['rumus'] }}</td>
                                <td class="text-end ck-amount">
                                    {{ $item['nilai'] !== null ? $item['format'] : '-' }}
                                </td>
                                <td class="text-center">
                                    @if($item['nilai'] !== null)
                                        <span class="ck-status-badge ck-status-{{ $item['warna'] }}">
                                            {{ $item['status'] }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center text-muted" style="font-size: 0.7rem;">{{ $item['acuan'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach

            {{-- ════════════════ CATATAN ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header">
                    <span class="ck-card-title">
                        <i class="bi bi-info-circle-fill"></i>
                        Catatan
                    </span>
                </div>
                <div style="padding: 1.25rem; font-size: 0.8rem; color: var(--muted);">
                    <i class="bi bi-info-circle me-1"></i>
                    Analisa rasio keuangan ini dihitung otomatis berdasarkan data transaksi pada periode yang dipilih. Nilai acuan mengacu pada standar umum koperasi. Konsultasikan hasil analisa dengan pengurus atau auditor untuk interpretasi lebih lanjut.
                </div>
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>{{-- /.col-lg-9 --}}
</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ═══════════════════════════════════════════════════════════════
   CK-WRAPPER – gaya identik dengan halaman catatan keuangan
═══════════════════════════════════════════════════════════════ */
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
    --muted2:   rgba(100,80,160,.30);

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
.ck-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.ck-header-icon {
    width: 48px; height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: var(--acc); flex-shrink: 0;
}
.ck-title {
    font-size: 1.15rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0; letter-spacing: -0.01em;
}
.ck-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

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
    width: 100%; text-align: left;
}
button.ck-card-header { border: none; cursor: pointer; transition: background .15s; }
button.ck-card-header:hover { background: rgba(139,92,246,.07); }
.ck-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.ck-card-title i { color: var(--acc); font-size: 1rem; }
.ck-badge-unit {
    background: var(--acc-dim); color: var(--acc);
    font-size: 0.7rem; padding: 0.2rem 0.6rem;
    border-radius: 20px; font-weight: 600;
    margin-left: 0.5rem;
}
.ck-tahun-buku {
    font-size: 0.7rem; color: var(--muted);
    background: var(--surface2);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
}

/* ── FILTER BODY ── */
.ck-filter-body {
    padding: 1rem 1.25rem;
    background: var(--surface2);
    display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem;
}
@media (max-width: 991px) { .ck-filter-body { grid-template-columns: 1fr; } }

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

/* ── TABEL UMUM ── */
.ck-table-wrap {
    overflow-x: auto;
}
.ck-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
    color: var(--text);
}
.ck-table thead tr {
    background: var(--acc);
}
.ck-table thead th {
    padding: 0.65rem 0.75rem;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: #fff;
    border: 1px solid rgba(255,255,255,.15);
}
.ck-table thead th.text-end { text-align: right; }
.ck-table thead th.text-center { text-align: center; }

.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-table tbody tr:last-child td {
    border-bottom: none;
}
.ck-amount {
    font-family: var(--mono);
    font-weight: 600;
    color: var(--acc);
}
.text-success { color: #16a34a !important; }
.text-danger  { color: #dc2626 !important; }

/* Badge status rasio */
.ck-status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    border: 1px solid;
}
.ck-status-success {
    background: rgba(22,163,74,.1);
    color: #16a34a;
    border-color: rgba(22,163,74,.3);
}
.ck-status-warning {
    background: rgba(245,158,11,.1);
    color: #b45309;
    border-color: rgba(245,158,11,.3);
}
.ck-status-danger {
    background: rgba(220,38,38,.1);
    color: #b91c1c;
    border-color: rgba(220,38,38,.3);
}
.ck-status-secondary {
    background: rgba(100,80,160,.1);
    color: var(--muted);
    border-color: var(--border);
}

/* Responsive */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-filter-body { grid-template-columns: 1fr; }
    .ck-filter-actions { flex-direction: column; }
    .ck-btn-filter, .ck-btn-reset { justify-content: center; }
    .ck-table thead th, .ck-table tbody td { padding: 0.4rem 0.5rem; font-size: 0.75rem; }
    .ck-table-rasio td, .ck-table-rasio th { white-space: normal; }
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
    const params = new URLSearchParams(window.location.search);
    params.set('export', type);
    window.location.href = '{{ route("bendahara.analisa-keuangan.export") }}?' + params.toString();
}

document.addEventListener('DOMContentLoaded', function () {
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});
</script>
@endsection
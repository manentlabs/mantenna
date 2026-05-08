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
        <div class="pm-wrapper">

            {{-- ════════════════ PAGE HEADER ════════════════ --}}
            <div class="pm-header">
                <div class="pm-header-left">
                    <div class="pm-header-icon">
                        <i class="bi bi-bar-chart-steps"></i>
                    </div>
                    <div>
                        <h1 class="pm-title">Laporan Perubahan Modal</h1>
                        <p class="pm-subtitle">{{ $labelBerjalan }}</p>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="pm-card">
                <button type="button" class="pm-card-header pm-toggle-btn" onclick="toggleFilterExport()">
                    <span class="pm-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="display: none;">
                    <div class="pm-filter-body">
                        {{-- Filter --}}
                        <div class="pm-filter-section">
                            <p class="pm-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Periode
                            </p>
                            <form method="GET" action="{{ route('bendahara.perubahan-modal.index') }}">
                                <div class="pm-filter-grid">
                                    <div class="pm-filter-item">
                                        <label class="pm-label">Dari Tanggal</label>
                                        <input type="date" name="dari" class="pm-input" value="{{ $dari }}">
                                    </div>
                                    <div class="pm-filter-item">
                                        <label class="pm-label">Sampai Tanggal</label>
                                        <input type="date" name="sampai" class="pm-input" value="{{ $sampai }}">
                                    </div>
                                </div>
                                <div class="pm-filter-actions">
                                    <button type="submit" class="pm-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.perubahan-modal.index') }}" class="pm-btn-reset">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>

                        {{-- Export --}}
                        <div class="pm-export-section">
                            <p class="pm-section-label">
                                <i class="bi bi-download"></i> Export Data
                            </p>
                            <div class="pm-export-btns">
                                <button onclick="exportData('excel')" class="pm-btn-excel">
                                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                                </button>
                                <button onclick="exportData('pdf')" class="pm-btn-pdf">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                                </button>
                            </div>
                            <p class="pm-export-note">
                                <i class="bi bi-info-circle"></i>
                                Export akan menggunakan filter aktif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL PERUBAHAN MODAL ════════════════ --}}
            <div class="pm-card">
                <div class="pm-card-header">
                    <span class="pm-card-title">
                        <i class="bi bi-table"></i>
                        Laporan Perubahan Ekuitas
                        @if($unit)
                            <span class="pm-badge-unit">{{ strtoupper($unit) }}</span>
                        @endif
                    </span>
                </div>

                <div class="pm-table-wrap">
                    <table class="pm-table">
                        <colgroup>
                            <col class="c-uraian">
                            @foreach(['sp_pokok', 'sp_wajib', 'shu', 'cadangan', 'ekuitas'] as $col)
                            <col class="c-nominal">
                            @endforeach
                        </colgroup>
                        <thead>
                            <tr>
                                <th>URAIAN</th>
                                <th class="text-end">Sp. Pokok</th>
                                <th class="text-end">Sp. Wajib</th>
                                <th class="text-end">SHU</th>
                                <th class="text-end">Cadangan</th>
                                <th class="text-end">Ekuitas Lain</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $cols = ['sp_pokok', 'sp_wajib', 'shu', 'cadangan', 'ekuitas'];
                                $fmt = fn($val) => number_format($val, 0, ',', '.');
                            @endphp

                            {{-- Saldo Awal --}}
                            <tr class="pm-row-balance">
                                <td class="fw-bold">Saldo Awal</td>
                                @foreach($cols as $col)
                                    <td class="text-end pm-amount">{{ $fmt($data['saldoAwal'][$col] ?? 0) }}</td>
                                @endforeach
                            </tr>

                            {{-- Subheader perubahan --}}
                            <tr class="pm-row-group">
                                <td colspan="{{ count($cols) + 1 }}">
                                    <strong class="pm-group-label">Perubahan ekuitas di Tahun Buku {{ $tahunBuku }}:</strong>
                                </td>
                            </tr>

                            {{-- Baris perubahan --}}
                            @foreach($data['perubahan'] as $item)
                                <tr class="pm-row-data">
                                    <td class="pm-indent-1">{{ $item['label'] }}</td>
                                    @foreach($cols as $col)
                                        <td class="text-end pm-amount {{ ($item[$col] ?? 0) < 0 ? 'pm-minus' : '' }}">
                                            {{ $fmt($item[$col] ?? 0) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach

                            {{-- Saldo Akhir --}}
                            <tr class="pm-row-total">
                                <td class="fw-bold">Saldo Akhir</td>
                                @foreach($cols as $col)
                                    <td class="text-end pm-amount fw-bold {{ ($data['saldoAkhir'][$col] ?? 0) < 0 ? 'pm-minus' : '' }}">
                                        {{ $fmt($data['saldoAkhir'][$col] ?? 0) }}
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- /.pm-wrapper --}}
    </div>{{-- /.col-lg-9 --}}
</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ═══════════════════════════════════════════════════════════════
   PM-WRAPPER – gaya identik dengan wrapper lainnya (neraca, arus kas, phu)
═══════════════════════════════════════════════════════════════ */
.pm-wrapper {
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
.pm-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 6px rgba(139,92,246,.08);
}
.pm-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.pm-header-icon {
    width: 48px; height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: var(--acc); flex-shrink: 0;
}
.pm-title {
    font-size: 1.15rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0; letter-spacing: -0.01em;
}
.pm-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

/* ── CARD ── */
.pm-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.pm-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
    width: 100%; text-align: left;
}
button.pm-card-header { border: none; cursor: pointer; transition: background .15s; }
button.pm-card-header:hover { background: rgba(139,92,246,.07); }
.pm-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.pm-card-title i { color: var(--acc); font-size: 1rem; }
.pm-badge-unit {
    background: var(--acc-dim); color: var(--acc);
    font-size: 0.7rem; padding: 0.2rem 0.6rem;
    border-radius: 20px; font-weight: 600;
    margin-left: 0.5rem;
}

/* ── FILTER BODY ── */
.pm-filter-body {
    padding: 1.25rem; background: var(--surface2);
    display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem;
}
@media (max-width: 991px) { .pm-filter-body { grid-template-columns: 1fr; } }

.pm-filter-section, .pm-export-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 1.25rem;
}
.pm-section-label {
    display: flex; align-items: center; gap: 0.4rem;
    font-size: 0.72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    color: var(--acc); margin: 0 0 1rem;
}
.pm-filter-grid {
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 1rem; margin-bottom: 1.25rem;
}
.pm-label {
    display: block; font-size: 0.72rem; font-weight: 600;
    color: var(--muted); margin-bottom: 0.3rem;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.pm-input {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s; outline: none;
}
.pm-input:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
.pm-filter-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.pm-btn-filter {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--acc); color: #fff; border: none;
    padding: 0.55rem 1.1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.84rem; cursor: pointer; transition: all .2s;
}
.pm-btn-filter:hover { background: #6d28d9; transform: translateY(-1px); }
.pm-btn-reset {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--surface2); color: var(--muted);
    border: 1px solid var(--border2); padding: 0.55rem 1.1rem;
    border-radius: var(--radius-sm); font-weight: 600;
    font-size: 0.84rem; text-decoration: none; transition: all .2s;
}
.pm-btn-reset:hover { color: var(--text); border-color: var(--acc-bdr); }
.pm-export-btns { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 0.875rem; }
.pm-btn-excel, .pm-btn-pdf {
    display: flex; align-items: center; justify-content: center;
    gap: 0.5rem; padding: 0.65rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.875rem; border: none;
    cursor: pointer; transition: all .2s;
}
.pm-btn-excel { background: rgba(22,163,74,.1); color: #16a34a; border: 1px solid rgba(22,163,74,.2); }
.pm-btn-excel:hover { background: #16a34a; color: #fff; }
.pm-btn-pdf { background: var(--acc-dim); color: var(--acc); border: 1px solid var(--acc-bdr); }
.pm-btn-pdf:hover { background: var(--acc); color: #fff; }
.pm-export-note { font-size: 0.7rem; color: var(--muted); display: flex; align-items: center; gap: 0.35rem; margin: 0; }

/* ── TABEL ── */
.pm-table-wrap { overflow-x: auto; }
.pm-table {
    width: 100%; border-collapse: collapse;
    font-size: 0.85rem; color: var(--text);
}
.pm-table col.c-uraian  { width: 35%; }
.pm-table col.c-nominal { width: 13%; }

.pm-table thead tr { background: var(--acc); }
.pm-table thead th {
    padding: 0.65rem 1rem;
    font-size: 0.7rem; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase;
    color: #fff; border: 1px solid rgba(255,255,255,.15);
    white-space: normal;
}
.pm-table thead th.text-end { text-align: right; }

.pm-table tbody td {
    padding: 0.5rem 1rem;
    border-right: 1px solid var(--border);
    border-bottom: 1px solid rgba(139,92,246,.07);
    vertical-align: middle;
}
.pm-table tbody td.text-end { text-align: right; white-space: nowrap; font-family: var(--mono); }

/* Row types */
.pm-row-group td {
    background: rgba(139,92,246,.06);
    padding: 0.65rem 1rem !important;
}
.pm-group-label {
    font-size: 0.75rem; font-weight: 700;
    letter-spacing: 0.5px; color: rgba(46,26,110,.9);
    text-transform: uppercase;
}
.pm-row-data:hover td { background: rgba(139,92,246,.04); }
.pm-row-balance td {
    background: rgba(139,92,246,.09);
    font-weight: 600;
    border-bottom: 1.5px solid var(--border2);
}
.pm-row-total td {
    background: var(--acc); color: #fff; font-weight: 700;
    font-size: 0.85rem; border-top: 2px solid rgba(46,26,110,.4);
    padding: 0.7rem 1rem;
}
.pm-row-total .pm-amount { color: #fff !important; }

.pm-indent-1 { padding-left: 1.2rem !important; display: inline-block; }
.pm-amount { font-family: var(--mono); font-weight: 600; color: var(--acc); }
.pm-minus  { color: var(--red, #dc2626) !important; }

/* Responsive */
@media (max-width: 991px) {
    .pm-table col.c-uraian  { width: 40%; }
    .pm-table col.c-nominal { width: 12%; }
}
@media (max-width: 767px) {
    .pm-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .pm-filter-body { grid-template-columns: 1fr; }
    .pm-filter-actions { flex-direction: column; }
    .pm-btn-filter, .pm-btn-reset { justify-content: center; }
    .pm-table thead th, .pm-table tbody td { padding: 0.5rem 0.75rem; font-size: 0.75rem; }
    .pm-indent-1 { padding-left: 0.75rem !important; }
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
    window.location.href = '{{ route("bendahara.perubahan-modal.export") }}?' + params.toString();
}

document.addEventListener('DOMContentLoaded', function () {
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});
</script>
@endsection
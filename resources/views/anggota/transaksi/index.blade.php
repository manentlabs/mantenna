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
        @include('layouts.menu-anggota')
    </div>

    {{-- Main Content --}}
    <div class="col-lg-9 col-md-8">
        <div class="ck-wrapper">

            {{-- ════════════════ PAGE HEADER ════════════════ --}}
            <div class="ck-header">
                <div class="ck-header-left">
                    <div class="ck-header-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Manajemen Transaksi</h1>
                        <p class="ck-subtitle">Pencatatan transaksi kas masuk dan kas keluar</p>
                    </div>
                </div>
            </div>

            {{-- Flash messages --}}
            @if(session('success'))
            <div class="ck-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- ════════════════ STATS GRID (6 cards) ════════════════ --}}
            <div class="ck-stats-grid ck-stats-grid-6">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $transaksi->total() }}</div>
                        <div class="ck-stat-label">Total Transaksi</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $totalHariIni ?? 0 }}</div>
                        <div class="ck-stat-label">Transaksi Hari Ini</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-calendar-month"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $totalBulanIni ?? 0 }}</div>
                        <div class="ck-stat-label">Transaksi Bulan Ini</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #06b6d4;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($nominalTotal ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Nominal Total</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-cash"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($nominalHariIni ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Nominal Hari Ini</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($nominalBulanIni ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Nominal Bulan Ini</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER SECTION ════════════════ --}}
            <div class="ck-card">
                <button type="button" class="ck-card-header ck-toggle-btn" onclick="toggleFilterExport()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="display: none;">
                    <div class="ck-filter-body">
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Berdasarkan Tanggal
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('anggota.transaksi.index') }}">
                                <div class="ck-filter-grid" style="grid-template-columns: repeat(2,1fr);">
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Tanggal Mulai</label>
                                        <input type="date" name="tanggal_mulai" class="ck-input" value="{{ request('tanggal_mulai') }}">
                                    </div>
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Tanggal Selesai</label>
                                        <input type="date" name="tanggal_selesai" class="ck-input" value="{{ request('tanggal_selesai') }}">
                                    </div>
                                </div>
                                <div class="ck-filter-actions">
                                    <button type="submit" class="ck-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('anggota.transaksi.index') }}" class="ck-btn-reset">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL TRANSAKSI ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Daftar Transaksi
                    </span>
                    <div class="ck-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" class="ck-input" placeholder="Cari di tabel...">
                    </div>
                </div>

                {{-- DESKTOP TABLE --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table" id="transaksiTable">
                        <colgroup>
                            <col style="width: 60px">
                            <col style="width: 100px">
                            <col>
                            <col>
                            <col>
                            <col style="width: 120px">
                            <col style="width: 100px">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Tanggal</th>
                                <th>No Bukti</th>
                                <th>Kode Transaksi</th>
                                <th>Uraian</th>
                                <th>Nama Akun</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $item)
                            <tr class="data-row" data-search="{{ strtolower($item->no_transaksi . ' ' . $item->label . ' ' . $item->deskripsi . ' ' . $item->akun) }}">
                                <td class="text-center">{{ $transaksi->firstItem() + $loop->index }}</td>
                                <td><span class="ck-date">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</span></td>
                                <td><span class="ck-badge-number">{{ $item->no_transaksi }}</span></td>
                                <td>{{ $item->label }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>{{ $item->akun }}</td>
                                <td class="text-end">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr class="ck-empty-state">
                                <td colspan="7">
                                    <i class="bi bi-inbox"></i> Tidak ada data transaksi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE CARD VIEW --}}
                <div class="mobile-view">
                    @forelse($transaksi as $item)
                    <div class="ck-mobile-card data-row" data-search="{{ strtolower($item->no_transaksi . ' ' . $item->label . ' ' . $item->deskripsi . ' ' . $item->akun) }}">
                        <div class="ck-mobile-card-header">
                            <div class="ck-mobile-info">
                                <div class="ck-mobile-icon bg-primary">
                                    <i class="bi bi-receipt"></i>
                                </div>
                                <div class="ck-mobile-details">
                                    <h6>{{ $item->no_transaksi }}</h6>
                                    <p>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="ck-mobile-amount">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="ck-mobile-card-body">
                            <div class="ck-mobile-meta">
                                <div><span class="ck-meta-label">Kode Transaksi</span><span>{{ $item->label }}</span></div>
                                <div><span class="ck-meta-label">Uraian</span><span>{{ $item->deskripsi }}</span></div>
                                <div><span class="ck-meta-label">Akun</span><span>{{ $item->akun }}</span></div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="ck-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Tidak ada data transaksi</p>
                    </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($transaksi instanceof \Illuminate\Pagination\LengthAwarePaginator && $transaksi->hasPages())
                <div class="ck-card-footer">
                    <span>Menampilkan {{ $transaksi->firstItem() }}–{{ $transaksi->lastItem() }} dari {{ $transaksi->total() }} data</span>
                    <div>
                        {{ $transaksi->links() }}
                    </div>
                </div>
                @endif
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>
</div>
</div>

<style>
/* ═══════════════════════════════════════════════════════════════
   CK-WRAPPER – gaya identik dengan tema ungu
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

/* HEADER */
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
.ck-title { font-size: 1.15rem; font-weight: 700; color: rgba(46,26,110,.95); margin: 0; letter-spacing: -0.01em; }
.ck-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

/* ALERT */
.ck-alert-success {
    background: #dcfce7; color: #166534; border-left: 4px solid #16a34a;
    padding: 0.75rem 1rem; border-radius: var(--radius-sm);
    display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem;
}
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; }

/* STATS GRID */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}
.ck-stats-grid-6 {
    grid-template-columns: repeat(6, 1fr);
}
@media (max-width: 1200px) {
    .ck-stats-grid-6 {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 768px) {
    .ck-stats-grid, .ck-stats-grid-6 {
        grid-template-columns: 1fr;
    }
}
.ck-stat-card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border2);
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ck-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(139,92,246,.1);
}
.ck-stat-icon {
    width: 48px; height: 48px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; color: white; flex-shrink: 0;
}
.ck-stat-value { font-size: 1rem; font-weight: 700; color: rgba(46,26,110,.95); line-height: 1.2; word-break: break-word; }
.ck-stat-label { font-size: 0.7rem; color: var(--muted); margin-top: 0.2rem; }

/* CARD & FILTER */
.ck-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.ck-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
}
button.ck-card-header { width: 100%; text-align: left; cursor: pointer; transition: background .15s; border: none; }
button.ck-card-header:hover { background: rgba(139,92,246,.07); }
.ck-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.ck-card-title i { color: var(--acc); font-size: 1rem; }

/* FILTER BODY */
.ck-filter-body {
    padding: 1rem 1.25rem;
    background: var(--surface2);
}
.ck-filter-section {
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
    display: grid;
    gap: 1rem;
    margin-bottom: 1.25rem;
}
@media (min-width: 768px) {
    .ck-filter-grid { grid-template-columns: repeat(2, 1fr); }
}
.ck-label {
    display: block; font-size: 0.72rem; font-weight: 600;
    color: var(--muted); margin-bottom: 0.3rem;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.ck-input, .ck-select {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s; outline: none;
}
.ck-input:focus, .ck-select:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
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
    font-size: 0.84rem; text-decoration: none;
}
.ck-btn-reset:hover { color: var(--text); border-color: var(--acc-bdr); }

/* SEARCH BOX */
.ck-search-box {
    position: relative;
    width: 250px;
}
.ck-search-box i {
    position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
    color: var(--muted); font-size: 0.9rem;
}
.ck-search-box .ck-input { padding-left: 2rem; }
@media (max-width: 767px) { .ck-search-box { width: 100%; } }

/* TABEL */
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
.ck-table thead th.text-center { text-align: center; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-badge-number {
    background: var(--surface2);
    padding: 0.2rem 0.4rem;
    border-radius: 6px;
    font-weight: 600;
}
.ck-date { font-size: 0.8rem; }
.ck-empty-state { text-align: center; padding: 2rem; color: var(--muted); }
.ck-empty-state i { font-size: 3rem; margin-bottom: 0.5rem; display: block; }

/* MOBILE VIEW */
.mobile-view { display: none; }
@media (max-width: 767px) {
    .desktop-view { display: none; }
    .mobile-view { display: block; padding: 1rem; }
}
.ck-mobile-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    margin-bottom: 1rem;
    overflow: hidden;
}
.ck-mobile-card-header {
    padding: 1rem;
    background: var(--surface2);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    border-bottom: 1px solid var(--border);
}
.ck-mobile-info { display: flex; gap: 0.75rem; flex: 1; align-items: center; }
.ck-mobile-icon {
    width: 40px; height: 40px;
    background: var(--acc);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1rem;
    flex-shrink: 0;
}
.ck-mobile-details h6 { margin: 0; font-size: 0.85rem; font-weight: 700; color: var(--text); }
.ck-mobile-details p { margin: 0.25rem 0 0; font-size: 0.7rem; color: var(--muted); }
.ck-mobile-amount {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--acc);
    white-space: nowrap;
}
.ck-mobile-card-body { padding: 0.75rem 1rem; }
.ck-mobile-meta { display: flex; flex-direction: column; gap: 0.5rem; }
.ck-mobile-meta > div { display: flex; justify-content: space-between; font-size: 0.8rem; }
.ck-meta-label { font-weight: 600; color: var(--muted); text-transform: uppercase; font-size: 0.7rem; }

.ck-card-footer {
    padding: 0.75rem 1.25rem;
    border-top: 1px solid var(--border);
    background: var(--surface2);
    font-size: 0.75rem;
    color: var(--muted);
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.ck-card-footer nav, .ck-card-footer .pagination { margin: 0; }
.ck-card-footer .pagination .page-link {
    background: var(--surface);
    border-color: var(--border2);
    color: var(--text);
    font-size: 0.75rem;
    padding: 0.3rem 0.7rem;
}
.ck-card-footer .pagination .page-item.active .page-link {
    background: var(--acc);
    border-color: var(--acc);
    color: white;
}
.ck-card-footer .pagination .page-link:hover {
    background: var(--acc-dim);
    color: var(--acc);
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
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

document.getElementById('searchInput')?.addEventListener('input', function () {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.data-row').forEach(el => {
        const searchAttr = el.getAttribute('data-search');
        el.style.display = (searchAttr && searchAttr.includes(q)) ? '' : 'none';
    });
});

document.addEventListener('DOMContentLoaded', function () {
    if (window.history.replaceState) window.history.replaceState(null, null, window.location.href);
});
</script>
@endsection
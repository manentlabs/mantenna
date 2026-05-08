{{-- resources/views/bendahara/kontribusi/index.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
    $warnaLayout = $pengaturan->warna_layout ?? '#7c3aed';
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
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">{{ $label }}</h1>
                        <p class="ck-subtitle">
                            {{ $anggotaDipilih ? $anggotaDipilih->nama : 'Pilih anggota untuk melihat data' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- ══ Peringatan akun tidak ditemukan ══ --}}
            @if($akunTidakDitemukan)
            <div class="ck-alert-warning">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Akun pendapatan "{{ $label }}" tidak ditemukan di database.</strong><br>
                    <small>Pastikan nama akun pendapatan di Bagan Akun mengandung kata-kata tersebut.<br>
                    Akun pendapatan yang tersedia:
                    <em>{{ $semuaAkunPendapatan->implode(", ") ?: "— tidak ada akun pendapatan —" }}</em>
                    </small>
                </div>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- Flash messages --}}
            @if(session('success'))
            <div class="ck-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            @if(session('error'))
            <div class="ck-alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- ════════════════ STATS GRID ════════════════ --}}
            <div class="ck-stats-grid">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: {{ $warnaLayout }};">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Kontribusi</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-calendar-month"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $totalBulanIni }} transaksi</div>
                        <div class="ck-stat-label">Bulan Ini — Rp {{ number_format($totalNominalBulanIni, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-calendar-day"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $totalHariIni }} transaksi</div>
                        <div class="ck-stat-label">Hari Ini</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="ck-card">
                <button type="button" class="ck-card-header ck-toggle-btn" onclick="toggleFilter()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter, Pencarian &amp; Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterContent" style="display:none;">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter & Pencarian
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.kontribusi.index', ['jenis' => $slug]) }}">
                                <div class="ck-filter-grid" style="grid-template-columns: 1fr;">
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Nama Anggota</label>
                                        <select name="nama_anggota" class="ck-select">
                                            <option value="">— Pilih Anggota —</option>
                                            @foreach ($namaAnggota as $nama)
                                                <option value="{{ $nama }}" {{ request('nama_anggota') === $nama ? 'selected' : '' }}>
                                                    {{ $nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="ck-filter-grid">
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Tanggal Mulai</label>
                                        <input type="date" name="dari" class="ck-input" value="{{ $dari }}">
                                    </div>
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Tanggal Selesai</label>
                                        <input type="date" name="sampai" class="ck-input" value="{{ $sampai }}">
                                    </div>
                                </div>
                                <div class="ck-filter-item">
                                    <label class="ck-label">Cari Keterangan</label>
                                    <input type="text" name="search" class="ck-input" value="{{ request('search') }}" placeholder="Cari no. transaksi atau keterangan...">
                                </div>
                                <div class="ck-filter-actions" style="margin-top: 1rem;">
                                    <button type="submit" class="ck-btn-filter"><i class="bi bi-funnel-fill"></i> Terapkan</button>
                                    <a href="{{ route('bendahara.kontribusi.index', ['jenis' => $slug]) }}" class="ck-btn-reset"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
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
                                <i class="bi bi-info-circle"></i> Pilih anggota sebelum export
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL TRANSAKSI KONTRIBUSI ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Riwayat {{ $label }}
                        @if($anggotaDipilih)
                            <span class="ck-badge-unit">— {{ $anggotaDipilih->nama }}</span>
                        @endif
                    </span>
                    @if($anggotaDipilih)
                        <span class="ck-tahun-buku">{{ $labelPeriode }}</span>
                    @endif
                </div>

                @if(!$anggotaDipilih)
                <div class="ck-empty-state">
                    <i class="bi bi-person-circle"></i>
                    <p>Pilih nama anggota pada filter untuk menampilkan data kontribusi.</p>
                </div>
                @else
                <div class="ck-table-wrap">
                    <table class="ck-table">
                        <colgroup>
                            <col style="width: 5%">
                            <col style="width: 12%">
                            <col>
                            <col style="width: 15%">
                            <col style="width: 18%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-center">No. Transaksi</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Saldo Awal --}}
                            @if($saldoAwal > 0)
                            <tr class="ck-row-saldo-awal">
                                <td class="text-center">-</td>
                                <td class="text-center text-muted small">-</td>
                                <td class="fw-semibold">Saldo Sebelum Periode</td>
                                <td class="text-center text-muted">-</td>
                                <td class="text-end ck-amount fw-semibold">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td>
                            </tr>
                            @endif

                            @forelse ($transaksiPaginated as $i => $trx)
                            <tr>
                                <td class="text-center">
                                    {{ ($transaksiPaginated->currentPage() - 1) * $transaksiPaginated->perPage() + $i + 1 }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $trx->keterangan ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="ck-badge-trx">{{ $trx->no_transaksi ?? '-' }}</span>
                                </td>
                                <td class="text-end ck-amount text-success fw-semibold">
                                    Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="ck-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    Tidak ada transaksi pada periode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="ck-row-total">
                                <td colspan="4" class="fw-bold">TOTAL KONTRIBUSI</td>
                                <td class="text-end ck-amount fw-bold">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($transaksiPaginated->hasPages())
                <div class="ck-card-footer">
                    <div>
                        {{ $transaksiPaginated->appends(request()->query())->links() }}
                    </div>
                </div>
                @endif
                @endif
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>
</div>
</div>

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
.ck-alert-success, .ck-alert-error, .ck-alert-warning {
    padding: 0.75rem 1rem;
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
    border-left: 4px solid;
}
.ck-alert-success { background: #dcfce7; color: #166534; border-left-color: #16a34a; }
.ck-alert-error   { background: #fee2e2; color: #991b1b; border-left-color: #ef4444; }
.ck-alert-warning { background: #fef9c3; color: #713f12; border-left-color: #f59e0b; }
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; }

/* STATS GRID */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}
@media (max-width: 768px) { .ck-stats-grid { grid-template-columns: 1fr; } }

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
.ck-stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(139,92,246,.1); }
.ck-stat-icon {
    width: 48px; height: 48px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; color: white; flex-shrink: 0;
}
.ck-stat-value { font-size: 1rem; font-weight: 700; color: rgba(46,26,110,.95); line-height: 1.2; }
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
    display: flex; align-items: center; justify-content: space-between;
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

/* FILTER BODY */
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
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1rem;
}
@media (max-width: 768px) { .ck-filter-grid { grid-template-columns: 1fr; } }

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
.ck-table thead th.text-end { text-align: right; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-row-saldo-awal td { background: #f0fdf4; color: #166534; }
.ck-row-total { background: var(--surface2); font-weight: 700; border-top: 2px solid var(--border2); }
.ck-amount { font-family: var(--mono); font-weight: 600; }
.text-success { color: #16a34a !important; }

.ck-badge-trx {
    background: var(--surface2);
    color: var(--text);
    font-size: 0.7rem;
    padding: 0.2rem 0.5rem;
    border-radius: 20px;
    font-weight: 600;
}

.ck-empty-state { text-align: center; padding: 3rem; color: var(--muted); }
.ck-empty-state i { font-size: 3rem; margin-bottom: 0.75rem; display: block; }

/* FOOTER & PAGINATION */
.ck-card-footer {
    padding: 0.75rem 1.25rem;
    border-top: 1px solid var(--border);
    background: var(--surface2);
    display: flex;
    justify-content: center;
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
    .ck-stats-grid { gap: 0.75rem; }
}
</style>

<script>
function toggleFilter() {
    const content = document.getElementById('filterContent');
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
    window.location.href = '{{ route("bendahara.kontribusi.export", $slug) }}?' + params.toString();
}

if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>
@endsection
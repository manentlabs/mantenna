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
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Piutang Awal</h1>
                        <p class="ck-subtitle">
                            Pencatatan piutang awal anggota koperasi per
                            {{ $pengaturan->tgl_awal ? \Carbon\Carbon::parse($pengaturan->tgl_awal)->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('bendahara.piutang-awal.create') }}" class="ck-btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah
                </a>
            </div>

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
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- ════════════════ STATS GRID (dinamis per jenis piutang + total + jumlah anggota) ════════════════ --}}
            @php
                $piutangIcons = [
                    'pinjaman' => ['icon' => 'bi-cash-coin',       'color' => '#3b82f6'],
                    'jasa'     => ['icon' => 'bi-percent',         'color' => '#f59e0b'],
                    'simpanan' => ['icon' => 'bi-piggy-bank-fill', 'color' => '#10b981'],
                    'lainnya'  => ['icon' => 'bi-archive',         'color' => '#6b7280'],
                ];
                $iconPool = [
                    ['icon' => 'bi-wallet2',    'color' => '#3b82f6'],
                    ['icon' => 'bi-cash-coin',  'color' => '#f59e0b'],
                    ['icon' => 'bi-piggy-bank', 'color' => '#10b981'],
                    ['icon' => 'bi-safe',       'color' => '#ef4444'],
                    ['icon' => 'bi-briefcase',  'color' => '#06b6d4'],
                    ['icon' => 'bi-box',        'color' => '#6b7280'],
                    ['icon' => 'bi-bank',       'color' => '#1e293b'],
                ];
                $iconIndex = 0;
                $resolvedIcons = [];
                foreach ($kolomPiutang as $kolom) {
                    $resolvedIcons[$kolom] = $piutangIcons[$kolom] ?? $iconPool[$iconIndex++ % count($iconPool)];
                }
            @endphp

            <div class="ck-stats-grid">
                @foreach($kolomPiutang as $kolom)
                @php $stat = $resolvedIcons[$kolom]; @endphp
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: {{ $stat['color'] }};">
                        <i class="bi {{ $stat['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($saldo[$kolom] ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">{{ $labelKolom[$kolom] }}</div>
                    </div>
                </div>
                @endforeach

                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #ef4444;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalPiutangBulanLalu, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Piutang</div>
                    </div>
                </div>

                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #0ea5e9;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $jumlahAnggotaBulanLalu }} anggota</div>
                        <div class="ck-stat-label">Memiliki Piutang</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="ck-card">
                <button type="button" class="ck-card-header ck-toggle-btn" onclick="toggleFilterExport()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i> Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="display: none;">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Data
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.piutang-awal.index') }}">
                                <div class="ck-filter-grid">
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Nama Anggota</label>
                                        <select name="nama_anggota" class="ck-select searchable">
                                            <option value="">-- Semua Anggota --</option>
                                            @forelse($daftarAnggota as $anggota)
                                                <option value="{{ $anggota }}"
                                                    {{ request('nama_anggota', $selectedAnggota) == $anggota ? 'selected' : '' }}>
                                                    {{ $anggota }}
                                                </option>
                                            @empty
                                                <option disabled>Belum ada data</option>
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="ck-filter-item">
                                        <label class="ck-label">No Anggota</label>
                                        <select name="no_anggota" class="ck-select searchable">
                                            <option value="">-- Semua No Anggota --</option>
                                            @forelse($noAnggota as $no)
                                                <option value="{{ $no }}"
                                                    {{ request('no_anggota') == $no ? 'selected' : '' }}>
                                                    {{ $no }}
                                                </option>
                                            @empty
                                                <option disabled>Belum ada data</option>
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="ck-filter-actions">
                                    <button type="submit" class="ck-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.piutang-awal.index') }}" class="ck-btn-reset">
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
                                <i class="bi bi-info-circle"></i> Export menggunakan filter aktif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL PIUTANG AWAL ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Daftar Piutang Awal
                    </span>
                    <div class="ck-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" class="ck-input" placeholder="Cari piutang...">
                    </div>
                </div>

                {{-- DESKTOP VIEW --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table" id="piutangTable">
                        <colgroup>
                            <col style="width: 60px">
                            <col>
                            <col>
                            @foreach($kolomPiutang as $kolom)
                                <col style="width: 120px">
                            @endforeach
                            <col style="width: 130px">
                            <col style="width: 120px">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>No Anggota</th>
                                <th>Nama Anggota</th>
                                @foreach($kolomPiutang as $kolom)
                                    <th class="text-end">{{ $labelKolom[$kolom] }}</th>
                                @endforeach
                                <th class="text-end">Total</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paginated as $item)
                            @php
                                $totalRow = 0;
                                foreach($kolomPiutang as $kolom) $totalRow += $item->$kolom ?? 0;
                            @endphp
                            <tr class="data-row" data-search="{{ strtolower($item->anggota->nama ?? '' . ' ' . $item->anggota->no_anggota ?? '') }}">
                                <td class="text-center">{{ $paginated->firstItem() + $loop->index }}</td>
                                <td>{{ $item->anggota->no_anggota ?? '-' }}</td>
                                <td><strong>{{ $item->anggota->nama ?? '-' }}</strong></td>
                                @foreach($kolomPiutang as $kolom)
                                    <td class="text-end ck-amount">Rp {{ number_format($item->$kolom ?? 0, 0, ',', '.') }}</td>
                                @endforeach
                                <td class="text-end fw-bold text-success">Rp {{ number_format($totalRow, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="ck-action-buttons">
                                        <a href="{{ route('bendahara.piutang-awal.edit', $item->id) }}" class="ck-btn-icon ck-btn-edit" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('bendahara.piutang-awal.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus piutang awal ini?')" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="ck-btn-icon ck-btn-delete" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="ck-empty-state">
                                <td colspan="{{ count($kolomPiutang) + 4 }}">
                                    <i class="bi bi-inbox"></i> Belum ada data piutang awal
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE VIEW --}}
                <div class="mobile-view">
                    @forelse($paginated as $item)
                    @php
                        $totalMobile = 0;
                        foreach($kolomPiutang as $kolom) $totalMobile += $item->$kolom ?? 0;
                    @endphp
                    <div class="ck-mobile-card data-row" data-search="{{ strtolower($item->anggota->nama ?? '' . ' ' . $item->anggota->no_anggota ?? '') }}">
                        <div class="ck-mobile-card-header">
                            <div class="ck-mobile-info">
                                <div class="ck-mobile-icon">
                                    <i class="bi bi-receipt"></i>
                                </div>
                                <div class="ck-mobile-details">
                                    <h6>{{ $item->anggota->nama ?? '-' }}</h6>
                                    <p><i class="bi bi-person-badge"></i> {{ $item->anggota->no_anggota ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="ck-mobile-amount">
                                <span class="ck-mobile-label">Total</span>
                                <span class="ck-mobile-value">Rp {{ number_format($totalMobile, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="ck-mobile-card-body">
                            <div class="ck-mobile-meta">
                                @foreach($kolomPiutang as $kolom)
                                @php $stat = $resolvedIcons[$kolom]; @endphp
                                <div>
                                    <span class="ck-meta-label"><i class="bi {{ $stat['icon'] }}"></i> {{ $labelKolom[$kolom] }}</span>
                                    <span>Rp {{ number_format($item->$kolom ?? 0, 0, ',', '.') }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="ck-mobile-card-footer">
                            <a href="{{ route('bendahara.piutang-awal.edit', $item->id) }}" class="ck-btn-edit-mobile">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('bendahara.piutang-awal.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus piutang awal ini?')" style="flex:1;">
                                @csrf @method('DELETE')
                                <button type="submit" class="ck-btn-delete-mobile w-100">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="ck-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Belum ada data piutang awal</p>
                    </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($paginated->hasPages())
                <div class="ck-card-footer">
                    <span>Menampilkan {{ $paginated->firstItem() }}–{{ $paginated->lastItem() }} dari {{ $paginated->total() }} data</span>
                    <div>
                        {{ $paginated->withQueryString()->links() }}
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
.ck-alert-success, .ck-alert-error {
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
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; }

/* STATS GRID */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}
@media (max-width: 1200px) { .ck-stats-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px) { .ck-stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 576px) { .ck-stats-grid { grid-template-columns: 1fr; } }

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
    margin-bottom: 1.25rem;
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
.ck-table thead th.text-end { text-align: right; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-amount { font-family: var(--mono); font-weight: 600; }
.text-success { color: #16a34a !important; }

/* ACTION BUTTONS */
.ck-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    background: var(--acc);
    color: #fff;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.875rem;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(124, 58, 237, 0.35);
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
}
.ck-btn-primary:hover {
    background: #6d28d9;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(124, 58, 237, 0.45);
}
.ck-btn-primary:active {
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(124, 58, 237, 0.3);
}
.ck-btn-primary i {
    font-size: 1rem;
}
.ck-action-buttons { display: flex; gap: 0.5rem; justify-content: center; }
.ck-btn-icon {
    width: 30px; height: 30px; border: none; border-radius: 6px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.8rem; cursor: pointer; transition: all 0.2s;
    text-decoration: none;
}
.ck-btn-edit  { background: #fef3c7; color: #92400e; }
.ck-btn-edit:hover { background: #fbbf24; color: white; }
.ck-btn-delete{ background: #ffe4e6; color: #be123c; }
.ck-btn-delete:hover { background: #dc3545; color: white; }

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
    align-items: flex-start;
    gap: 0.5rem;
    border-bottom: 1px solid var(--border);
}
.ck-mobile-info { display: flex; gap: 0.75rem; flex: 1; }
.ck-mobile-icon {
    width: 48px; height: 48px;
    background: var(--acc);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.2rem;
}
.ck-mobile-details h6 { margin: 0 0 0.25rem; font-size: 0.9rem; font-weight: 700; color: var(--text); }
.ck-mobile-details p { margin: 0; font-size: 0.75rem; color: var(--muted); }
.ck-mobile-amount { text-align: right; }
.ck-mobile-label { font-size: 0.7rem; color: var(--muted); display: block; }
.ck-mobile-value { font-weight: 700; color: var(--acc); font-size: 0.9rem; }
.ck-mobile-card-body { padding: 0.75rem 1rem; }
.ck-mobile-meta { display: flex; flex-direction: column; gap: 0.5rem; }
.ck-mobile-meta > div { display: flex; justify-content: space-between; font-size: 0.8rem; }
.ck-meta-label { font-weight: 600; color: var(--muted); text-transform: uppercase; font-size: 0.7rem; }
.ck-mobile-card-footer {
    padding: 0.75rem 1rem;
    background: var(--surface2);
    display: flex;
    gap: 0.5rem;
}
.ck-btn-edit-mobile, .ck-btn-delete-mobile {
    flex: 1; padding: 0.4rem; border-radius: var(--radius-sm);
    font-size: 0.75rem; font-weight: 600;
    display: flex; align-items: center; justify-content: center; gap: 0.3rem;
    text-decoration: none; border: none; cursor: pointer;
}
.ck-btn-edit-mobile { background: #fef3c7; color: #92400e; }
.ck-btn-edit-mobile:hover { background: #fbbf24; color: white; }
.ck-btn-delete-mobile { background: #ffe4e6; color: #be123c; }
.ck-btn-delete-mobile:hover { background: #dc3545; color: white; }
.w-100 { width: 100%; }

.ck-empty-state { text-align: center; padding: 2rem; color: var(--muted); }
.ck-empty-state i { font-size: 3rem; margin-bottom: 0.5rem; display: block; }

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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    window.location.href = '{{ route("bendahara.piutang-awal.export") }}?' + params.toString();
}

document.getElementById('searchInput')?.addEventListener('input', function () {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.data-row').forEach(el => {
        const searchAttr = el.getAttribute('data-search');
        el.style.display = (searchAttr && searchAttr.includes(q)) ? '' : 'none';
    });
});

document.addEventListener('DOMContentLoaded', function () {
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('.searchable').select2({ placeholder: "Cari data...", allowClear: true, width: '100%' });
    }
    if (window.history.replaceState) window.history.replaceState(null, null, window.location.href);
});
</script>
@endsection
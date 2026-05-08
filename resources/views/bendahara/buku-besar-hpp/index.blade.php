@extends('layouts.app')
@section('content')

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
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Buku Besar HPP</h1>
                        <p class="ck-subtitle">
                            Laporan mutasi dan saldo akun
                            {{ $akun->kode_akun ?? '' }} {{ $akun->nama_akun ?? '' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- ════════════════ STATS GRID ════════════════ --}}
            <div class="ck-stats-grid">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($saldoAwal ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Saldo Awal</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #06b6d4;">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalDebet ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Debet</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalKredit ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Kredit</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($saldoAkhir ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Saldo Akhir</div>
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

                <div id="filterExportContent" style="{{ request()->hasAny(['tanggal_mulai','tanggal_selesai']) ? 'display:block' : 'display:none' }}">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Periode
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.buku-besar-hpp.index') }}">
                                <div class="ck-filter-grid" style="grid-template-columns: 1fr 1fr;">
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
                                    <a href="{{ route('bendahara.buku-besar-hpp.index') }}" class="ck-btn-reset">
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
                                <button onclick="exportHPP('excel')" class="ck-btn-excel">
                                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                                </button>
                                <button onclick="exportHPP('pdf')" class="ck-btn-pdf">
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

            {{-- ════════════════ TABEL BUKU BESAR HPP ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Daftar Buku Besar HPP
                    </span>
                    <div class="ck-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" class="ck-input" placeholder="Cari transaksi...">
                    </div>
                </div>

                {{-- DESKTOP VIEW --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table" id="hppTable">
                        <colgroup>
                            <col style="width: 50px">
                            <col style="width: 120px">
                            <col style="width: 140px">
                            <col>
                            <col style="width: 140px">
                            <col style="width: 140px">
                            <col style="width: 160px">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Tanggal</th>
                                <th>No Bukti</th>
                                <th>Uraian</th>
                                <th class="text-end">Debet</th>
                                <th class="text-end">Kredit</th>
                                <th class="text-end">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="ck-row-saldo-awal">
                                <td colspan="6">SALDO AWAL</td>
                                <td class="text-end">Rp {{ number_format($saldoAwal ?? 0, 0, ',', '.') }}</td>
                            </tr>

                            @forelse($data as $index => $row)
                            <tr class="data-row" data-search="{{ strtolower($row->keterangan ?? '') }}">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</td>
                                <td>{{ $row->no_bukti ?? '-' }}</td>
                                <td><strong>{{ $row->keterangan ?? '-' }}</strong></td>
                                <td class="text-end ck-amount text-success">
                                    {{ $row->debet ? 'Rp '.number_format($row->debet,0,',','.') : '-' }}
                                </td>
                                <td class="text-end ck-amount text-danger">
                                    {{ $row->kredit ? 'Rp '.number_format($row->kredit,0,',','.') : '-' }}
                                </td>
                                <td class="text-end ck-amount fw-bold">
                                    Rp {{ number_format($row->saldo ?? 0,0,',','.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="ck-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Tidak ada data pada periode ini</p>
                                </td>
                            </tr>
                            @endforelse

                            @if($data->count())
                            <tr class="ck-row-total">
                                <td colspan="4" class="text-end fw-bold">TOTAL</td>
                                <td class="text-end ck-amount text-success fw-bold">
                                    Rp {{ number_format($totalDebet ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-end ck-amount text-danger fw-bold">
                                    Rp {{ number_format($totalKredit ?? 0, 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                            <tr class="ck-row-saldo-akhir">
                                <td colspan="6">SALDO AKHIR</td>
                                <td class="text-end">Rp {{ number_format($saldoAkhir ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE VIEW --}}
                <div class="mobile-view">
                    <div class="ck-mobile-saldo-awal">
                        <span>Saldo Awal</span>
                        <strong>Rp {{ number_format($saldoAwal ?? 0, 0, ',', '.') }}</strong>
                    </div>

                    @forelse($data as $item)
                    <div class="ck-mobile-card data-row" data-search="{{ strtolower($item->keterangan ?? '') }}">
                        <div class="ck-mobile-card-header">
                            <div class="ck-mobile-info">
                                <div class="ck-mobile-icon">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div class="ck-mobile-details">
                                    <h6>{{ $item->keterangan ?? '-' }}</h6>
                                    <p><i class="bi bi-calendar-event"></i> {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="ck-mobile-amount">
                                <span class="ck-mobile-label">Saldo</span>
                                <span class="ck-mobile-value">Rp {{ number_format($item->saldo ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="ck-mobile-card-body">
                            <div class="ck-mobile-meta">
                                <div>
                                    <span class="ck-meta-label"><i class="bi bi-receipt"></i> No Bukti</span>
                                    <span>{{ $item->no_bukti ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="ck-meta-label text-success"><i class="bi bi-arrow-down-circle"></i> Debet</span>
                                    <span class="text-success">{{ $item->debet ? 'Rp '.number_format($item->debet,0,',','.') : '-' }}</span>
                                </div>
                                <div>
                                    <span class="ck-meta-label text-danger"><i class="bi bi-arrow-up-circle"></i> Kredit</span>
                                    <span class="text-danger">{{ $item->kredit ? 'Rp '.number_format($item->kredit,0,',','.') : '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="ck-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Tidak ada data pada periode ini</p>
                    </div>
                    @endforelse

                    @if($data->count())
                    <div class="ck-mobile-saldo-akhir">
                        <span>Saldo Akhir</span>
                        <strong>Rp {{ number_format($saldoAkhir ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    @endif
                </div>

                <div class="ck-card-footer">
                    <span>Menampilkan <strong>{{ $data->count() }}</strong> transaksi</span>
                    @if(request('tanggal_mulai') && request('tanggal_selesai'))
                        <span>· {{ request('tanggal_mulai') }} s/d {{ request('tanggal_selesai') }}</span>
                    @endif
                </div>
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

/* STATS GRID */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}
@media (max-width: 991px) { .ck-stats-grid { grid-template-columns: repeat(2, 1fr); } }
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
    gap: 1rem;
    margin-bottom: 1.25rem;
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
.ck-row-saldo-awal, .ck-row-saldo-akhir { font-weight: 600; }
.ck-row-saldo-awal { background: #f0fdf4; color: #166534; }
.ck-row-saldo-akhir { background: #eff6ff; color: #1e40af; }
.ck-row-total { background: var(--surface2); font-weight: 700; }

.ck-amount { font-family: var(--mono); font-weight: 600; }
.text-success { color: #16a34a !important; }
.text-danger { color: #dc2626 !important; }

/* MOBILE VIEW */
.mobile-view { display: none; }
@media (max-width: 767px) {
    .desktop-view { display: none; }
    .mobile-view { display: block; padding: 1rem; }
}
.ck-mobile-saldo-awal, .ck-mobile-saldo-akhir {
    display: flex; justify-content: space-between; align-items: center;
    padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.75rem;
    font-size: 0.9rem;
}
.ck-mobile-saldo-awal { background: #f0fdf4; color: #166534; }
.ck-mobile-saldo-akhir { background: #eff6ff; color: #1e40af; margin-top: 0.75rem; margin-bottom: 0; }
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

function exportHPP(type) {
    const form   = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    params.append('export', type);
    window.location.href = '{{ route("bendahara.buku-besar-hpp.export") }}?' + params.toString();
}

document.getElementById('searchInput')?.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.data-row').forEach(el => {
        const searchAttr = el.getAttribute('data-search');
        el.style.display = (searchAttr && searchAttr.includes(q)) ? '' : 'none';
    });
});

if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>
@endsection
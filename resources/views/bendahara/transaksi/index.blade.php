@extends('layouts.app')
@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

<style>
/* ── GLOBAL RESET (sama persis dengan dashboard) ── */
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
    <div class="trx-wrapper">

        {{-- ════════════════ PAGE HEADER ════════════════ --}}
        <div class="trx-header">
            <div class="trx-header-left">
                <div class="trx-header-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div>
                    <h1 class="trx-title">Manajemen Transaksi</h1>
                    <p class="trx-subtitle">Pencatatan transaksi kas masuk dan kas keluar</p>
                </div>
            </div>
            <div class="trx-header-right">
                <a href="{{ route('bendahara.transaksi.create') }}" class="trx-btn-add">
                    <i class="bi bi-plus-circle"></i>
                    <span>Tambah Transaksi</span>
                </a>
            </div>
        </div>

        {{-- ════════════════ ALERT ════════════════ --}}
        @if(session('success'))
        <div class="trx-alert" id="trxAlert">
            <div class="trx-alert-inner">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="document.getElementById('trxAlert').remove()" class="trx-alert-close">
                <i class="bi bi-x"></i>
            </button>
        </div>
        @endif

        {{-- ════════════════ STATS CARDS ════════════════ --}}
        <div class="trx-stats-grid">

            <div class="trx-stat-card trx-stat-blue">
                <div class="trx-stat-body">
                    <p class="trx-stat-label">Total Transaksi</p>
                    <h2 class="trx-stat-value">{{ $transaksi->total() }}</h2>
                    <span class="trx-stat-badge">
                        <i class="bi bi-receipt"></i> Semua periode
                    </span>
                </div>
                <div class="trx-stat-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
            </div>

            <div class="trx-stat-card trx-stat-green">
                <div class="trx-stat-body">
                    <p class="trx-stat-label">Transaksi Hari Ini</p>
                    <h2 class="trx-stat-value">{{ $totalHariIni }}</h2>
                    <span class="trx-stat-badge">
                        <i class="bi bi-calendar-check"></i> Hari ini
                    </span>
                </div>
                <div class="trx-stat-icon">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
            </div>

            <div class="trx-stat-card trx-stat-amber">
                <div class="trx-stat-body">
                    <p class="trx-stat-label">Transaksi Bulan Ini</p>
                    <h2 class="trx-stat-value">{{ $totalBulanIni }}</h2>
                    <span class="trx-stat-badge">
                        <i class="bi bi-calendar-month"></i> Bulan ini
                    </span>
                </div>
                <div class="trx-stat-icon">
                    <i class="bi bi-calendar-month-fill"></i>
                </div>
            </div>

            <div class="trx-stat-card trx-stat-teal">
                <div class="trx-stat-body">
                    <p class="trx-stat-label">Nominal Total</p>
                    <h2 class="trx-stat-value">Rp {{ number_format($nominalTotal, 0, ',', '.') }}</h2>
                    <span class="trx-stat-badge">
                        <i class="bi bi-cash-stack"></i> Semua periode
                    </span>
                </div>
                <div class="trx-stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>

            <div class="trx-stat-card trx-stat-green">
                <div class="trx-stat-body">
                    <p class="trx-stat-label">Nominal Hari Ini</p>
                    <h2 class="trx-stat-value">Rp {{ number_format($nominalHariIni, 0, ',', '.') }}</h2>
                    <span class="trx-stat-badge">
                        <i class="bi bi-cash"></i> Hari ini
                    </span>
                </div>
                <div class="trx-stat-icon">
                    <i class="bi bi-cash"></i>
                </div>
            </div>

            <div class="trx-stat-card trx-stat-amber">
                <div class="trx-stat-body">
                    <p class="trx-stat-label">Nominal Bulan Ini</p>
                    <h2 class="trx-stat-value">Rp {{ number_format($nominalBulanIni, 0, ',', '.') }}</h2>
                    <span class="trx-stat-badge">
                        <i class="bi bi-wallet2"></i> Bulan ini
                    </span>
                </div>
                <div class="trx-stat-icon">
                    <i class="bi bi-wallet-fill"></i>
                </div>
            </div>

        </div>

        {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
        <div class="trx-card">
            <button type="button" class="trx-card-header trx-toggle-btn" onclick="toggleFilter()">
                <span class="trx-card-title">
                    <i class="bi bi-sliders"></i>
                    Filter & Export Data
                </span>
                <i class="bi bi-chevron-down" id="filterIcon"></i>
            </button>

            <div id="filterBody" style="display:none;">
                <div class="trx-filter-body">

                    {{-- Filter --}}
                    <div class="trx-filter-section">
                        <p class="trx-section-label">
                            <i class="bi bi-funnel-fill"></i> Filter Data
                        </p>
                        <form id="filterForm" method="GET" action="{{ route('bendahara.transaksi.index') }}">
                            <div class="trx-filter-grid">

                                <div class="trx-filter-item">
                                    <label class="trx-label">Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" class="trx-input"
                                           value="{{ request('tanggal_mulai') }}">
                                </div>

                                <div class="trx-filter-item">
                                    <label class="trx-label">Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" class="trx-input"
                                           value="{{ request('tanggal_selesai') }}">
                                </div>

                                <div class="trx-filter-item">
                                    <label class="trx-label">Kode Transaksi</label>
                                    <select name="kode_transaksi" class="trx-input searchable">
                                        <option value="">-- Semua Kode --</option>
                                        @forelse($kodeTransaksi as $kode)
                                            <option value="{{ $kode }}" {{ request('kode_transaksi') == $kode ? 'selected' : '' }}>
                                                {{ $kode }}
                                            </option>
                                        @empty
                                            <option disabled>Belum ada data</option>
                                        @endforelse
                                    </select>
                                </div>

                                <div class="trx-filter-item">
                                    <label class="trx-label">Nama Akun</label>
                                    <select name="nama_akun" class="trx-input searchable">
                                        <option value="">-- Semua Akun --</option>
                                        @forelse($namaAkun as $akun)
                                            <option value="{{ $akun }}" {{ request('nama_akun') == $akun ? 'selected' : '' }}>
                                                {{ $akun }}
                                            </option>
                                        @empty
                                            <option disabled>Belum ada data</option>
                                        @endforelse
                                    </select>
                                </div>

                                <div class="trx-filter-item">
                                    <label class="trx-label">Nama Anggota</label>
                                    <select name="nama_anggota" class="trx-input searchable">
                                        <option value="">-- Semua Anggota --</option>
                                        @forelse($namaAnggota as $anggota)
                                            <option value="{{ $anggota }}" {{ request('nama_anggota') == $anggota ? 'selected' : '' }}>
                                                {{ $anggota }}
                                            </option>
                                        @empty
                                            <option disabled>Belum ada data</option>
                                        @endforelse
                                    </select>
                                </div>

                            </div>

                            <div class="trx-filter-actions">
                                <button type="submit" class="trx-btn-filter">
                                    <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                </button>
                                <a href="{{ route('bendahara.transaksi.index') }}" class="trx-btn-reset">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>

                    {{-- Export --}}
                    <div class="trx-export-section">
                        <p class="trx-section-label">
                            <i class="bi bi-download"></i> Export Data
                        </p>
                        <div class="trx-export-btns">
                            <button onclick="exportData('excel')" class="trx-btn-excel">
                                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                            </button>
                            <button onclick="exportData('pdf')" class="trx-btn-pdf">
                                <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                            </button>
                        </div>
                        <p class="trx-export-note">
                            <i class="bi bi-info-circle"></i>
                            Export akan menggunakan filter aktif
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- ════════════════ TABLE CARD ════════════════ --}}
        <div class="trx-card">
            <div class="trx-card-header">
                <span class="trx-card-title">
                    <i class="bi bi-table"></i>
                    Daftar Transaksi
                </span>
                <div class="trx-search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari transaksi...">
                </div>
            </div>

            {{-- Desktop Table --}}
            <div class="trx-table-wrap desktop-view">
                <table class="trx-table" id="transaksiTable">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Tanggal</th>
                            <th>No Bukti</th>
                            <th>Kode Transaksi</th>
                            <th>Uraian</th>
                            <th>Nama Akun</th>
                            <th>Nama Anggota</th>
                            <th class="text-right">Jumlah</th>
                            <th style="width:90px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $item)
                        <tr>
                            <td class="text-center">
                                <span class="trx-row-num">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <span class="trx-date-chip">
                                    {{ $item->tanggal->format('d M Y') }}
                                </span>
                            </td>
                            <td>
                                <code class="trx-code">{{ $item->no_transaksi }}</code>
                            </td>
                            <td>
                                <span class="trx-badge">{{ $item->label }}</span>
                            </td>
                            <td class="trx-desc">{{ $item->deskripsi }}</td>
                            <td>{{ $item->akun }}</td>
                            <td>{{ $item->anggota ?? '—' }}</td>
                            <td class="text-right trx-amount">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="trx-actions">
                                    <a href="{{ route('bendahara.transaksi.edit', $item) }}"
                                       class="trx-btn-icon trx-btn-edit" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('bendahara.transaksi.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="trx-btn-icon trx-btn-del" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9">
                                <div class="trx-empty">
                                    <i class="bi bi-inbox"></i>
                                    <p>Belum ada transaksi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="mobile-view trx-mobile-list">
                @forelse($transaksi as $item)
                <div class="trx-m-card">
                    <div class="trx-m-top">
                        <div class="trx-m-left">
                            <div class="trx-m-icon">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <div>
                                <code class="trx-code">{{ $item->no_transaksi }}</code>
                                <p class="trx-m-date">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $item->tanggal->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="trx-m-amount">
                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="trx-m-body">
                        <div class="trx-m-row">
                            <span class="trx-m-label">Kode</span>
                            <span class="trx-badge">{{ $item->label }}</span>
                        </div>
                        <div class="trx-m-row">
                            <span class="trx-m-label">Anggota</span>
                            <span>{{ $item->anggota ?? '—' }}</span>
                        </div>
                        <div class="trx-m-row">
                            <span class="trx-m-label">Akun</span>
                            <span>{{ $item->akun }}</span>
                        </div>
                        <div class="trx-m-row">
                            <span class="trx-m-label">Uraian</span>
                            <span>{{ $item->deskripsi }}</span>
                        </div>
                    </div>
                    <div class="trx-m-footer">
                        <a href="{{ route('bendahara.transaksi.edit', $item) }}" class="trx-m-edit">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('bendahara.transaksi.destroy', $item) }}"
                              method="POST" style="flex:1"
                              onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="trx-m-del" style="width:100%">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="trx-empty">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada transaksi</p>
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="trx-pagination">
                <span class="trx-pagination-info">
                    Menampilkan {{ $transaksi->firstItem() }}–{{ $transaksi->lastItem() }}
                    dari {{ $transaksi->total() }} data
                </span>
                <div class="trx-pagination-links">
                    {{ $transaksi->links() }}
                </div>
            </div>
        </div>

    </div>{{-- /.trx-wrapper --}}
    </div>{{-- /.col-lg-9 --}}

</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ══════════════════════════════════════════════
   TRX WRAPPER  –  selaras dengan .db-wrapper
══════════════════════════════════════════════ */
.trx-wrapper {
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

    --amber:    #d97706;
    --amber-dim:rgba(217,119,6,.12);
    --amber-bdr:rgba(217,119,6,.25);

    --teal:     #0d9488;
    --teal-dim: rgba(13,148,136,.12);
    --teal-bdr: rgba(13,148,136,.25);

    --green:    #16a34a;
    --green-dim:rgba(22,163,74,.12);
    --green-bdr:rgba(22,163,74,.25);

    --red:      #dc2626;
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

/* ── PAGE HEADER (identik db-header) ── */
.trx-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 6px rgba(139,92,246,.08);
}

.trx-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.trx-header-icon {
    width: 48px;
    height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: var(--acc);
    flex-shrink: 0;
}

.trx-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
    margin: 0;
    letter-spacing: -0.01em;
}

.trx-subtitle {
    font-size: 0.8rem;
    color: var(--muted);
    margin: 0.2rem 0 0;
}

.trx-btn-add {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--acc);
    color: #fff;
    border: none;
    padding: 0.6rem 1.25rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.875rem;
    text-decoration: none;
    transition: all .2s ease;
    box-shadow: 0 1px 4px rgba(124,58,237,.2);
}
.trx-btn-add:hover {
    background: #6d28d9;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(124,58,237,.25);
}

/* ── ALERT ── */
.trx-alert {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--acc-bdr);
    border-left: 4px solid var(--acc);
    border-radius: var(--radius-sm);
    padding: 0.875rem 1.25rem;
    gap: 1rem;
}
.trx-alert-inner {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
    color: var(--text);
}
.trx-alert-inner i { color: var(--acc); font-size: 1.1rem; }
.trx-alert-close {
    background: none;
    border: none;
    color: var(--muted);
    font-size: 1.1rem;
    cursor: pointer;
    padding: 0;
    line-height: 1;
    transition: color .15s;
}
.trx-alert-close:hover { color: var(--text); }

/* ── STATS GRID (identik db-stats-grid) ── */
.trx-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}

.trx-stat-card {
    border-radius: var(--radius);
    border: 1px solid var(--border);
    background: var(--surface);
    padding: 1.25rem 1.25rem 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    position: relative;
    overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.trx-stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}
.trx-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(139,92,246,.12);
}

/* Blue */
.trx-stat-blue { border-color: var(--blue-bdr); }
.trx-stat-blue::before { background: var(--blue); }
.trx-stat-blue .trx-stat-icon  { color: var(--blue); background: var(--blue-dim); border-color: var(--blue-bdr); }
.trx-stat-blue .trx-stat-badge { color: var(--blue); background: var(--blue-dim); border-color: var(--blue-bdr); }
.trx-stat-blue:hover { border-color: var(--blue); }

/* Green */
.trx-stat-green { border-color: var(--green-bdr); }
.trx-stat-green::before { background: var(--green); }
.trx-stat-green .trx-stat-icon  { color: var(--green); background: var(--green-dim); border-color: var(--green-bdr); }
.trx-stat-green .trx-stat-badge { color: var(--green); background: var(--green-dim); border-color: var(--green-bdr); }
.trx-stat-green:hover { border-color: var(--green); }

/* Amber */
.trx-stat-amber { border-color: var(--amber-bdr); }
.trx-stat-amber::before { background: var(--amber); }
.trx-stat-amber .trx-stat-icon  { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.trx-stat-amber .trx-stat-badge { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.trx-stat-amber:hover { border-color: var(--amber); }

/* Teal */
.trx-stat-teal { border-color: var(--teal-bdr); }
.trx-stat-teal::before { background: var(--teal); }
.trx-stat-teal .trx-stat-icon  { color: var(--teal); background: var(--teal-dim); border-color: var(--teal-bdr); }
.trx-stat-teal .trx-stat-badge { color: var(--teal); background: var(--teal-dim); border-color: var(--teal-bdr); }
.trx-stat-teal:hover { border-color: var(--teal); }

.trx-stat-body { flex: 1; min-width: 0; }

.trx-stat-label {
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--muted);
    margin: 0 0 0.3rem;
}

.trx-stat-value {
    font-size: 1.35rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
    margin: 0 0 0.5rem;
    line-height: 1.1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.trx-stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.68rem;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 20px;
    border: 1px solid;
}

.trx-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: var(--radius-sm);
    border: 1px solid;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
}

/* ── CARD SHELL (identik db-card) ── */
.trx-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}

.trx-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
    width: 100%;
    text-align: left;
    cursor: default;
}

button.trx-card-header {
    border: none;
    cursor: pointer;
    transition: background .15s;
}
button.trx-card-header:hover { background: rgba(139,92,246,.07); }

.trx-card-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: rgba(46,26,110,.9);
}
.trx-card-title i { color: var(--acc); font-size: 1rem; }

/* ── FILTER BODY ── */
.trx-filter-body {
    padding: 1.25rem;
    background: var(--surface2);
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.25rem;
}
@media (max-width: 991px) {
    .trx-filter-body { grid-template-columns: 1fr; }
}

.trx-filter-section,
.trx-export-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 1.25rem;
}

.trx-section-label {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: var(--acc);
    margin: 0 0 1rem;
}

.trx-filter-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.trx-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--muted);
    margin-bottom: 0.3rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.trx-input {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem;
    color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}
.trx-input:focus {
    border-color: var(--acc);
    box-shadow: 0 0 0 3px var(--acc-dim);
}

.trx-filter-actions {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.trx-btn-filter {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--acc);
    color: #fff;
    border: none;
    padding: 0.55rem 1.1rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.84rem;
    cursor: pointer;
    transition: all .2s;
}
.trx-btn-filter:hover { background: #6d28d9; transform: translateY(-1px); }

.trx-btn-reset {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--surface2);
    color: var(--muted);
    border: 1px solid var(--border2);
    padding: 0.55rem 1.1rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.84rem;
    text-decoration: none;
    transition: all .2s;
}
.trx-btn-reset:hover { color: var(--text); border-color: var(--acc-bdr); }

.trx-export-btns {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 0.875rem;
}

.trx-btn-excel,
.trx-btn-pdf {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.65rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.875rem;
    border: none;
    cursor: pointer;
    transition: all .2s;
}
.trx-btn-excel {
    background: rgba(22,163,74,.1);
    color: #16a34a;
    border: 1px solid rgba(22,163,74,.2);
}
.trx-btn-excel:hover { background: #16a34a; color: #fff; }

.trx-btn-pdf {
    background: var(--acc-dim);
    color: var(--acc);
    border: 1px solid var(--acc-bdr);
}
.trx-btn-pdf:hover { background: var(--acc); color: #fff; }

.trx-export-note {
    font-size: 0.7rem;
    color: var(--muted);
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin: 0;
}

/* ── SEARCH BOX ── */
.trx-search-box {
    position: relative;
}
.trx-search-box i {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 0.85rem;
}
.trx-search-box input {
    padding: 0.45rem 0.75rem 0.45rem 2.1rem;
    border: 1px solid var(--border2);
    border-radius: 20px;
    font-size: 0.8rem;
    width: 240px;
    color: var(--text);
    outline: none;
    transition: .2s;
}
.trx-search-box input:focus {
    border-color: var(--acc);
    box-shadow: 0 0 0 2px var(--acc-dim);
}

/* ── TABLE (identik db-table) ── */
.trx-table-wrap { overflow-x: auto; }

.trx-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.84rem;
}
.trx-table thead tr {
    border-bottom: 1px solid var(--border2);
}
.trx-table th {
    padding: 0.75rem 1rem;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: var(--muted);
    text-align: left;
    background: var(--surface2);
    white-space: nowrap;
}
.trx-table td {
    padding: 0.8rem 1rem;
    border-bottom: 1px solid var(--border);
    color: var(--text);
    vertical-align: middle;
}
.trx-table tbody tr:last-child td { border-bottom: none; }
.trx-table tbody tr { transition: background .15s; }
.trx-table tbody tr:hover td { background: rgba(139,92,246,.04); }

.text-right  { text-align: right !important; }
.text-center { text-align: center !important; }

.trx-amount {
    font-weight: 700;
    color: var(--acc);
    font-variant-numeric: tabular-nums;
}

.trx-row-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    background: var(--surface2);
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.72rem;
    color: var(--muted);
}

.trx-date-chip {
    background: var(--surface2);
    border: 1px solid var(--border2);
    border-radius: 6px;
    padding: 3px 8px;
    font-size: 0.76rem;
    color: var(--muted);
    white-space: nowrap;
}

.trx-code {
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: 4px;
    padding: 2px 7px;
    font-size: 0.76rem;
    font-family: 'Courier New', monospace;
    color: var(--acc);
}

.trx-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    background: var(--acc-dim);
    color: var(--acc);
    border: 1px solid var(--acc-bdr);
    letter-spacing: 0.02em;
    white-space: nowrap;
}

.trx-desc {
    max-width: 180px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* ── ACTION BUTTONS ── */
.trx-actions {
    display: flex;
    gap: 0.4rem;
}
.trx-btn-icon {
    width: 32px;
    height: 32px;
    border-radius: var(--radius-sm);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: all .2s;
    text-decoration: none;
    font-size: 0.9rem;
}
.trx-btn-edit { background: var(--acc-dim); color: var(--acc); }
.trx-btn-edit:hover { background: var(--acc); color: #fff; transform: scale(1.05); }

.trx-btn-del { background: rgba(220,38,38,.1); color: var(--red); border: 1px solid rgba(220,38,38,.2); }
.trx-btn-del:hover { background: var(--red); color: #fff; }

/* ── EMPTY STATE ── */
.trx-empty {
    text-align: center;
    padding: 3rem;
    color: var(--muted);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}
.trx-empty i { font-size: 2.5rem; opacity: .3; }
.trx-empty p { font-size: 0.875rem; margin: 0; }

/* ── PAGINATION ── */
.trx-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--border);
}
.trx-pagination-info {
    font-size: 0.75rem;
    color: var(--muted);
}
.trx-pagination-links .pagination .page-link {
    color: var(--acc);
    border-color: var(--border2);
    background: var(--surface);
    font-size: 0.82rem;
}
.trx-pagination-links .pagination .active .page-link {
    background: var(--acc);
    border-color: var(--acc);
    color: #fff;
}
.trx-pagination-links .pagination .page-link:hover {
    background: var(--surface2);
    color: #6d28d9;
}

/* ── MOBILE CARDS ── */
.trx-mobile-list {
    padding: 0.875rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.trx-m-card {
    background: var(--surface2);
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    overflow: hidden;
}
.trx-m-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.875rem;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
}
.trx-m-left {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.trx-m-icon {
    width: 40px;
    height: 40px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--acc);
    font-size: 1.1rem;
    flex-shrink: 0;
}
.trx-m-date {
    font-size: 0.7rem;
    color: var(--muted);
    margin: 0.25rem 0 0;
    display: flex;
    align-items: center;
    gap: 0.3rem;
}
.trx-m-amount {
    font-weight: 700;
    font-size: 1rem;
    color: var(--acc);
    white-space: nowrap;
}
.trx-m-body {
    padding: 0.875rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.trx-m-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    font-size: 0.83rem;
}
.trx-m-label {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--muted);
    flex-shrink: 0;
}
.trx-m-footer {
    display: flex;
    gap: 0.5rem;
    padding: 0.75rem 0.875rem;
    border-top: 1px solid var(--border);
    background: var(--surface);
}
.trx-m-edit, .trx-m-del {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    padding: 0.5rem;
    border-radius: var(--radius-sm);
    font-size: 0.78rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .2s;
    text-decoration: none;
}
.trx-m-edit { background: var(--acc-dim); color: var(--acc); border: 1px solid var(--acc-bdr); }
.trx-m-edit:hover { background: var(--acc); color: #fff; }
.trx-m-del  { background: rgba(220,38,38,.08); color: var(--red); border: 1px solid rgba(220,38,38,.18); }
.trx-m-del:hover { background: var(--red); color: #fff; }

/* ── RESPONSIVE ── */
.mobile-view  { display: none; }
.desktop-view { display: block; }

@media (max-width: 1199px) {
    .trx-stats-grid { grid-template-columns: repeat(2, 1fr); }
    .trx-filter-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 767px) {
    .trx-wrapper {
        padding: 5rem 0.75rem 2rem;
        gap: 0.875rem;
    }
    .trx-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }
    .trx-btn-add { width: 100%; justify-content: center; }
    .trx-stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
    .trx-stat-value { font-size: 1.1rem; }
    .trx-filter-grid { grid-template-columns: 1fr; }
    .trx-filter-actions { flex-direction: column; }
    .trx-btn-filter, .trx-btn-reset { justify-content: center; }
    .trx-search-box input { width: 100%; }
    .trx-card-header { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
    .desktop-view { display: none !important; }
    .mobile-view  { display: block !important; }
}

@media (max-width: 480px) {
    .trx-stats-grid { grid-template-columns: 1fr; }
}

/* ── Select2 override ── */
.select2-container .select2-selection--single {
    border-color: var(--border2) !important;
    border-radius: var(--radius-sm) !important;
    height: 38px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
    color: var(--text);
    font-size: 0.84rem;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}
.select2-container--focus .select2-selection--single {
    border-color: var(--acc) !important;
    box-shadow: 0 0 0 3px var(--acc-dim) !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Filter toggle ── */
    window.toggleFilter = function () {
        const body = document.getElementById('filterBody');
        const icon = document.getElementById('filterIcon');
        const open = body.style.display === 'none';
        body.style.display = open ? 'block' : 'none';
        icon.classList.toggle('bi-chevron-down', !open);
        icon.classList.toggle('bi-chevron-up',   open);
    };

    /* ── Live search ── */
    document.getElementById('searchInput')?.addEventListener('keyup', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#transaksiTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
        document.querySelectorAll('.trx-m-card').forEach(card => {
            card.style.display = card.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    /* ── Select2 ── */
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('.searchable').select2({ placeholder: 'Cari data...', allowClear: true, width: '100%' });
    }

    /* ── Tooltips ── */
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el);
    });

    /* ── Prevent resubmit ── */
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});

/* ── Export ── */
function exportData(type) {
    const form   = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    params.append('export', type);
    window.location.href = `{{ route('bendahara.transaksi.export') }}?${params.toString()}`;
}
</script>

@endsection
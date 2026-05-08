{{-- resources/views/bendahara/dana-shu/index.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $pengaturan  = \App\Models\Pengaturan::first();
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
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">{{ $persentase->keterangan }}</h1>
                        <p class="ck-subtitle">{{ $label }}</p>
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

            {{-- ════════════════ STATS GRID ════════════════ --}}
            <div class="ck-stats-grid">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: {{ $warnaLayout }};">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalDebet, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Debet (Masuk)</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #ef4444;">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalKredit, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Kredit (Keluar)</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Saldo Akhir</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="ck-card">
                <button type="button" class="ck-card-header ck-toggle-btn" onclick="toggleFilter()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterContent" style="display:none;">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Periode
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.dana-shu.index', $dana) }}">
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
                                <div class="ck-filter-actions">
                                    <button type="submit" class="ck-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.dana-shu.index', $dana) }}" class="ck-btn-reset">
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

            {{-- ════════════════ TABEL BUKU KAS ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Buku Kas {{ $persentase->keterangan }}
                    </span>
                    <button class="ck-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
                </div>

                <div class="ck-table-wrap">
                    <table class="ck-table">
                        <colgroup>
                            <col style="width: 5%">
                            <col style="width: 11%">
                            <col>
                            <col style="width: 16%">
                            <col style="width: 16%">
                            <col style="width: 17%">
                            <col style="width: 7%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debet</th>
                                <th class="text-end">Kredit</th>
                                <th class="text-end">Saldo</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Saldo Awal --}}
                            <tr class="ck-row-saldo-awal">
                                <td class="text-center">-</td>
                                <td class="text-center text-muted small">-</td>
                                <td class="fw-semibold">Jumlah Bulan Lalu</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end ck-amount fw-semibold">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td>
                                <td class="text-center">-</td>
                            </tr>

                            @forelse ($rows as $i => $row)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td class="text-center small">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $row->keterangan }}</td>
                                <td class="text-end">
                                    @if ($row->debet > 0)
                                        <span class="ck-amount text-success">Rp {{ number_format($row->debet, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if ($row->kredit > 0)
                                        <span class="ck-amount text-danger">Rp {{ number_format($row->kredit, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end ck-amount fw-semibold">Rp {{ number_format($row->saldo, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="ck-action-buttons">
                                        <button class="ck-btn-icon ck-btn-edit"
                                            onclick="openEdit(
                                                {{ $row->id }},
                                                '{{ $row->tanggal->format('Y-m-d') }}',
                                                @json($row->keterangan),
                                                {{ $row->debet }},
                                                {{ $row->kredit }},
                                                @json($row->catatan ?? '')
                                            )"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="ck-btn-icon ck-btn-delete"
                                            onclick="confirmDelete({{ $row->id }})"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="ck-empty-state">
                                <td colspan="7">
                                    <i class="bi bi-inbox"></i> Tidak ada data pada periode ini. Klik <strong>Tambah</strong> untuk menambahkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="ck-row-total">
                                <td colspan="3" class="fw-bold">TOTAL</td>
                                <td class="text-end ck-amount fw-bold text-success">Rp {{ number_format($totalDebet, 0, ',', '.') }}</td>
                                <td class="text-end ck-amount fw-bold text-danger">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                                <td class="text-end ck-amount fw-bold">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</td>
                                <td class="text-center">-</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>
</div>
</div>

{{-- ════════════════ MODAL TAMBAH ════════════════ --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="ck-modal-content">
            <div class="ck-modal-header">
                <div class="ck-modal-title">
                    <div class="ck-modal-icon" style="background: {{ $warnaLayout }};">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <div>
                        <h5>Tambah Transaksi</h5>
                        <p>{{ $persentase->keterangan }}</p>
                    </div>
                </div>
                <button type="button" class="ck-modal-close" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('bendahara.dana-shu.store', $dana) }}">
                @csrf
                <div class="ck-modal-body">
                    @include('bendahara.dana-shu._form')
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

{{-- ════════════════ MODAL EDIT ════════════════ --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="ck-modal-content">
            <div class="ck-modal-header">
                <div class="ck-modal-title">
                    <div class="ck-modal-icon" style="background: #f59e0b;">
                        <i class="bi bi-pencil"></i>
                    </div>
                    <div>
                        <h5>Edit Transaksi</h5>
                        <p>{{ $persentase->keterangan }}</p>
                    </div>
                </div>
                <button type="button" class="ck-modal-close" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form method="POST" id="formEdit" action="">
                @csrf @method('PUT')
                <div class="ck-modal-body">
                    @include('bendahara.dana-shu._form')
                </div>
                <div class="ck-modal-footer">
                    <button type="button" class="ck-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="ck-btn-primary" style="background: #f59e0b;">
                        <i class="bi bi-check-lg"></i> Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Form DELETE (tersembunyi) --}}
<form method="POST" id="formDelete">@csrf @method('DELETE')</form>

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
    margin-bottom: 1.25rem;
}
@media (max-width: 768px) { .ck-filter-grid { grid-template-columns: 1fr; } }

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
.ck-table thead th.text-center { text-align: center; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-row-saldo-awal td { background: #f0fdf4; color: #166534; }
.ck-row-total { background: var(--surface2); font-weight: 700; border-top: 2px solid var(--border2); }
.ck-amount { font-family: var(--mono); font-weight: 600; }
.ck-empty-state td { text-align: center; padding: 2rem; color: var(--muted); }
.ck-empty-state i { font-size: 2rem; display: block; margin-bottom: 0.5rem; }

/* ACTION BUTTONS */
.ck-action-buttons { display: flex; gap: 0.5rem; justify-content: center; }
.ck-btn-icon {
    width: 30px; height: 30px; border: none; border-radius: 6px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.8rem; cursor: pointer; transition: all 0.2s;
}
.ck-btn-edit  { background: #fef3c7; color: #92400e; }
.ck-btn-edit:hover { background: #fbbf24; color: white; transform: translateY(-1px); }
.ck-btn-delete{ background: #ffe4e6; color: #be123c; }
.ck-btn-delete:hover { background: #dc3545; color: white; transform: translateY(-1px); }

.ck-btn-primary {
    background: var(--acc); color: white; border: none;
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.5rem;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.ck-btn-primary:hover { background: #6d28d9; transform: translateY(-1px); }
.ck-btn-secondary {
    background: var(--surface2); color: var(--muted); border: 1px solid var(--border2);
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem; cursor: pointer;
}
.ck-btn-secondary:hover { background: #e9e5f5; }

/* MODAL SOLID */
.modal { background-color: transparent !important; }
.modal-backdrop { background-color: rgba(0, 0, 0, 0.6) !important; }
.modal-backdrop.show { opacity: 1 !important; }
.modal-content { background: transparent !important; border: none !important; }
.ck-modal-content {
    background: #ffffff !important;
    border-radius: var(--radius) !important;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3) !important;
}
.ck-modal-header {
    padding: 1rem 1.25rem;
    background: #f8fafc !important;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.ck-modal-title { display: flex; align-items: center; gap: 0.75rem; }
.ck-modal-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: var(--acc) !important;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.1rem;
}
.ck-modal-title h5 { margin: 0; font-size: 1rem; font-weight: 700; color: #2c3e50; }
.ck-modal-title p { margin: 0; font-size: 0.7rem; color: var(--muted); }
.ck-modal-close {
    width: 30px; height: 30px; border: none; background: rgba(139,92,246,.1);
    border-radius: 8px; cursor: pointer; color: var(--muted);
}
.ck-modal-close:hover { background: rgba(139,92,246,.2); color: var(--acc); }
.ck-modal-body { padding: 1.25rem; background: white !important; }
.ck-modal-footer {
    padding: 0.75rem 1.25rem;
    background: #f8fafc !important;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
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
function exportData(type) {
    const form   = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    params.append('export', type);
    window.location.href = '{{ route("bendahara.dana-shu.export", $dana) }}?' + params.toString();
}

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

function openEdit(id, tanggal, keterangan, debet, kredit, catatan) {
    const form = document.getElementById('formEdit');
    form.action = `/bendahara/dana-shu/{{ $dana }}/${id}`;
    form.querySelector('[name="tanggal"]').value    = tanggal;
    form.querySelector('[name="keterangan"]').value = keterangan;
    form.querySelector('[name="debet"]').value      = debet  > 0 ? debet  : '';
    form.querySelector('[name="kredit"]').value     = kredit > 0 ? kredit : '';
    form.querySelector('[name="catatan"]').value    = catatan;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

function confirmDelete(id) {
    if (!confirm('Yakin ingin menghapus data ini?')) return;
    const form = document.getElementById('formDelete');
    form.action = `/bendahara/dana-shu/{{ $dana }}/${id}`;
    form.submit();
}

if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>

@endsection
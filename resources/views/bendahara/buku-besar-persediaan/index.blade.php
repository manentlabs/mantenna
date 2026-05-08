{{-- resources/views/bendahara/buku-besar-persediaan/index.blade.php --}}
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
                        <h1 class="ck-title">Buku Persediaan Barang</h1>
                        <p class="ck-subtitle">Manajemen stok, pembelian, dan persediaan akhir</p>
                    </div>
                </div>
                <a href="{{ route('bendahara.buku-besar-persediaan.create') }}" class="ck-btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Data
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

            {{-- ════════════════ STATS GRID (6 CARDS) ════════════════ --}}
            <div class="ck-stats-grid">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalSaldoAwal ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Saldo Awal</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #06b6d4;">
                        <i class="bi bi-cart-plus"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalPembelian ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Pembelian</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Penjualan</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #7c3aed;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalSaldoAkhir ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Persediaan Akhir</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value text-success">Rp {{ number_format($totalKeuntungan ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Keuntungan</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #ef4444;">
                        <i class="bi bi-graph-down-arrow"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value text-danger">Rp {{ number_format($totalKerugian ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Kerugian / Hilang</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="ck-card">
                <button type="button" class="ck-card-header ck-toggle-btn" onclick="toggleFilter()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i> Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="{{ request()->hasAny(['tanggal_mulai','tanggal_selesai']) ? 'display:block' : 'display:none' }}">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Tanggal
                            </p>
                            <form id="filterForm" method="GET"
                                  action="{{ route('bendahara.buku-besar-persediaan.index') }}">
                                <div class="ck-filter-grid" style="grid-template-columns: 1fr 1fr;">
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Tanggal Mulai</label>
                                        <input type="date" name="tanggal_mulai" class="ck-input"
                                               value="{{ $tanggalMulai ?? request('tanggal_mulai') }}">
                                    </div>
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Tanggal Selesai</label>
                                        <input type="date" name="tanggal_selesai" class="ck-input"
                                               value="{{ $tanggalSelesai ?? request('tanggal_selesai') }}">
                                    </div>
                                </div>
                                <div class="ck-filter-actions">
                                    <button type="submit" class="ck-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.buku-besar-persediaan.index') }}" class="ck-btn-reset">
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

            {{-- ════════════════ TABEL PERSEDIAAN ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Daftar Persediaan Barang
                    </span>
                    <div class="ck-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" class="ck-input" placeholder="Cari nama / kode barang...">
                    </div>
                </div>

                {{-- DESKTOP VIEW --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table">
                        <colgroup>
                            <col style="width: 32px">
                            <col style="width: 80px">
                            <col>
                            <col style="width: 100px">
                            <col style="width: 120px">
                            <col style="width: 120px">
                            <col style="width: 120px">
                            <col style="width: 90px">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Kode / Sat.</th>
                                <th class="text-end">Saldo Awal</th>
                                <th class="text-end">Saldo Akhir</th>
                                <th class="text-end">Laba / Rugi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $i => $item)
                            <tr class="data-row" data-search="{{ strtolower($item->nama_barang . ' ' . $item->kode_barang) }}">
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td class="text-center">{{ $item->tanggal?->format('d/m/Y') ?? '-' }}</td>
                                <td><strong>{{ $item->nama_barang }}</strong></td>
                                <td class="text-center text-muted small">{{ $item->kode_barang }} · {{ $item->satuan }}</td>
                                <td class="text-end">{{ $item->saldo_awal > 0 ? 'Rp '.number_format($item->saldo_awal,0,',','.') : '-' }}</td>
                                <td class="text-end fw-semibold">{{ $item->saldo_akhir > 0 ? 'Rp '.number_format($item->saldo_akhir,0,',','.') : '-' }}</td>
                                <td class="text-end">
                                    @if($item->keuntungan > 0)
                                        <span class="ck-badge-success">+Rp {{ number_format($item->keuntungan,0,',','.') }}</span>
                                    @elseif($item->kerugian > 0)
                                        <span class="ck-badge-danger">-Rp {{ number_format($item->kerugian,0,',','.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="ck-action-buttons">
                                        <button class="ck-btn-icon ck-btn-view" title="Detail" onclick="openDetail({{ $item->id }})">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('bendahara.buku-besar-persediaan.edit', $item->id) }}" class="ck-btn-icon ck-btn-edit" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('bendahara.buku-besar-persediaan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="ck-btn-icon ck-btn-delete" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="ck-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Tidak ada data persediaan pada periode ini</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE VIEW --}}
                <div class="mobile-view">
                    @forelse($items as $item)
                    <div class="ck-mobile-card data-row" data-search="{{ strtolower($item->nama_barang . ' ' . $item->kode_barang) }}">
                        <div class="ck-mobile-card-header">
                            <div class="ck-mobile-info">
                                <div class="ck-mobile-icon">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div class="ck-mobile-details">
                                    <h6>{{ $item->nama_barang }}</h6>
                                    <p><i class="bi bi-tag"></i> {{ $item->kode_barang }} · {{ $item->satuan }} · {{ $item->tanggal?->format('d M Y') ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="ck-mobile-amount">
                                <span class="ck-mobile-label">Saldo Akhir</span>
                                <span class="ck-mobile-value">Rp {{ number_format($item->saldo_akhir ?? 0,0,',','.') }}</span>
                            </div>
                        </div>
                        <div class="ck-mobile-card-body">
                            <div class="ck-mobile-meta">
                                <div class="ck-meta-row-3">
                                    <div>
                                        <span class="ck-meta-label"><i class="bi bi-box"></i> Stok Awal</span>
                                        <div>{{ $item->stok_awal ?? 0 }} pcs</div>
                                        <small>Rp {{ number_format($item->saldo_awal ?? 0,0,',','.') }}</small>
                                    </div>
                                    <div>
                                        <span class="ck-meta-label"><i class="bi bi-cart-plus text-info"></i> Pembelian</span>
                                        <div>{{ $item->pembelian_pcs ?? 0 }} pcs</div>
                                        <small>Rp {{ number_format($item->total_pembelian ?? 0,0,',','.') }}</small>
                                    </div>
                                    <div>
                                        <span class="ck-meta-label"><i class="bi bi-arrow-up-circle text-warning"></i> Penjualan</span>
                                        <div>{{ $item->penjualan_pcs ?? 0 }} pcs</div>
                                        <small>Rp {{ number_format($item->total_penjualan ?? 0,0,',','.') }}</small>
                                    </div>
                                    <div>
                                        <span class="ck-meta-label"><i class="bi bi-layers"></i> Stok Akhir</span>
                                        <div>{{ $item->stok_akhir ?? 0 }} pcs</div>
                                        <small>HPP Rp {{ number_format($item->hpp_per_pcs ?? 0,0,',','.') }}/pcs</small>
                                    </div>
                                    @if($item->keuntungan > 0)
                                    <div>
                                        <span class="ck-meta-label text-success"><i class="bi bi-graph-up"></i> Keuntungan</span>
                                        <div class="text-success">+Rp {{ number_format($item->keuntungan,0,',','.') }}</div>
                                    </div>
                                    @elseif($item->kerugian > 0)
                                    <div>
                                        <span class="ck-meta-label text-danger"><i class="bi bi-graph-down"></i> Kerugian</span>
                                        <div class="text-danger">-Rp {{ number_format($item->kerugian,0,',','.') }}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="ck-mobile-card-footer">
                            <a href="{{ route('bendahara.buku-besar-persediaan.edit', $item) }}" class="ck-btn-edit-mobile">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('bendahara.buku-besar-persediaan.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="ck-btn-delete-mobile">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="ck-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Tidak ada data persediaan pada periode ini</p>
                    </div>
                    @endforelse
                </div>

                <div class="ck-card-footer">
                    <span>Menampilkan <strong>{{ $items->count() }}</strong> barang</span>
                    @if(isset($tanggalMulai) && isset($tanggalSelesai))
                        <span>· {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}</span>
                    @endif
                </div>
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>
</div>
</div>

{{-- ════════════════ MODAL DETAIL ════════════════ --}}
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="ck-modal-content">
            <div class="ck-modal-header">
                <div class="ck-modal-title">
                    <div class="ck-modal-icon" style="background: #7c3aed;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h5 id="dNama">-</h5>
                        <p id="dMeta">-</p>
                    </div>
                </div>
                <button type="button" class="ck-modal-close" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="ck-modal-body" style="padding:0;">
                <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:0; border-bottom:1px solid var(--border);">
                    <div class="text-center p-3 border-end">
                        <div class="small text-muted"><i class="bi bi-box"></i> Stok Awal</div>
                        <div class="fw-bold fs-5" id="dStokAwal">-</div>
                        <div class="small text-muted" id="dSaldoAwal">-</div>
                    </div>
                    <div class="text-center p-3 border-end">
                        <div class="small text-muted"><i class="bi bi-cart-plus text-info"></i> Pembelian</div>
                        <div class="fw-bold fs-5 text-info" id="dPembelianPcs">-</div>
                        <div class="small text-muted" id="dTotalPembelian">-</div>
                    </div>
                    <div class="text-center p-3 border-end">
                        <div class="small text-muted"><i class="bi bi-arrow-up-circle text-warning"></i> Penjualan</div>
                        <div class="fw-bold fs-5 text-warning" id="dPenjualanPcs">-</div>
                        <div class="small text-muted" id="dTotalPenjualan">-</div>
                    </div>
                    <div class="text-center p-3">
                        <div class="small text-muted"><i class="bi bi-layers text-primary"></i> Stok Akhir</div>
                        <div class="fw-bold fs-5 text-primary" id="dStokAkhir">-</div>
                        <div class="small text-muted" id="dSaldoAkhir">-</div>
                    </div>
                </div>
                <div style="padding:1.25rem; display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div>
                        <table style="width:100%; font-size:0.85rem;">
                            <tr><td class="text-muted">Kode Barang</td><td class="fw-semibold" id="dKode">-</td></tr>
                            <tr><td class="text-muted">Satuan</td><td class="fw-semibold" id="dSatuan">-</td></tr>
                            <tr><td class="text-muted">Tanggal</td><td class="fw-semibold" id="dTanggal">-</td></tr>
                            <tr><td class="text-muted">HPP / pcs</td><td class="fw-semibold" id="dHpp">-</td></tr>
                        </table>
                    </div>
                    <div class="text-center p-3 rounded-3" id="dLabaRugiBox" style="background:#f8fafc;">
                        <div class="small mb-1" id="dLabaRugiLabel">Laba / Rugi</div>
                        <div class="fs-3 fw-bold" id="dLabaRugiValue">-</div>
                    </div>
                </div>
            </div>
            <div class="ck-modal-footer">
                <a id="dEditBtn" href="#" class="ck-btn-primary" style="background:#f59e0b;">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <button type="button" class="ck-btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x"></i> Tutup
                </button>
            </div>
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
.ck-alert-success {
    background: #dcfce7; color: #166534; border-left: 4px solid #16a34a;
    padding: 0.75rem 1rem; border-radius: var(--radius-sm);
    display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem;
}
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #166534; }

/* STATS GRID */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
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
.ck-badge-success, .ck-badge-danger {
    display: inline-block; padding: 0.2rem 0.5rem; border-radius: 20px;
    font-size: 0.7rem; font-weight: 600;
}
.ck-badge-success { background: #dcfce7; color: #166534; }
.ck-badge-danger { background: #fee2e2; color: #991b1b; }

/* ACTION BUTTONS */
.ck-action-buttons { display: flex; gap: 0.4rem; justify-content: center; }
.ck-btn-icon {
    width: 30px; height: 30px; border: none; border-radius: 6px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.8rem; cursor: pointer; transition: all 0.2s;
}
.ck-btn-view  { background: var(--acc-dim); color: var(--acc); }
.ck-btn-view:hover { background: var(--acc); color: white; }
.ck-btn-edit  { background: #fef3c7; color: #92400e; }
.ck-btn-edit:hover { background: #fbbf24; color: white; }
.ck-btn-delete{ background: #ffe4e6; color: #be123c; }
.ck-btn-delete:hover { background: #dc3545; color: white; }
button.ck-btn-icon { width: 30px; height: 30px; }

.ck-btn-primary {
    background: var(--acc); color: white; border: none;
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.5rem;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.ck-btn-primary:hover { background: #6d28d9; transform: translateY(-1px); }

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
.ck-mobile-meta .ck-meta-row-3 {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 0.75rem;
}
.ck-meta-label { font-weight: 600; color: var(--muted); text-transform: uppercase; font-size: 0.7rem; display: block; margin-bottom: 0.2rem; }
.ck-mobile-card-footer {
    padding: 0.75rem 1rem;
    background: var(--surface2);
    display: flex;
    gap: 0.5rem;
}
.ck-btn-edit-mobile, .ck-btn-delete-mobile {
    flex: 1; padding: 0.5rem; border-radius: var(--radius-sm);
    font-size: 0.8rem; font-weight: 600;
    display: flex; align-items: center; justify-content: center; gap: 0.4rem;
    text-decoration: none; border: none; cursor: pointer;
}
.ck-btn-edit-mobile { background: #fef3c7; color: #92400e; }
.ck-btn-edit-mobile:hover { background: #fbbf24; color: white; }
.ck-btn-delete-mobile { background: #ffe4e6; color: #be123c; }
.ck-btn-delete-mobile:hover { background: #dc3545; color: white; }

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
.ck-modal-footer {
    padding: 0.75rem 1.25rem;
    background: #f8fafc !important;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
}
.ck-btn-secondary {
    background: var(--surface2); color: var(--muted);
    border: 1px solid var(--border2); padding: 0.4rem 0.8rem;
    border-radius: var(--radius-sm); font-weight: 600; font-size: 0.8rem;
    cursor: pointer;
}
.ck-btn-secondary:hover { background: #e9e5f5; }

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-stats-grid { gap: 0.75rem; }
    .ck-stat-card { padding: 0.75rem; }
    .ck-stat-icon { width: 40px; height: 40px; font-size: 1rem; }
    .ck-stat-value { font-size: 0.9rem; }
}
</style>

<script>
    // Toggle filter
    function toggleFilter() {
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

    // Export
    function exportData(type) {
        const params = new URLSearchParams(new FormData(document.getElementById('filterForm')));
        params.append('export', type);
        window.location.href = '{{ route("bendahara.buku-besar-persediaan.export") }}?' + params.toString();
    }

    // Data items from controller (harus di-set dari blade)
    const itemsData = @json($items instanceof \Illuminate\Pagination\LengthAwarePaginator ? $items->items() : $items);

    function formatRupiah(n) {
        return 'Rp ' + (Number(n || 0)).toLocaleString('id-ID');
    }

    function formatDate(str) {
        if (!str) return '-';
        let d = new Date(str);
        if (isNaN(d)) return str;
        return d.toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' });
    }

    function openDetail(id) {
        const item = itemsData.find(x => x.id == id);
        if (!item) return;

        document.getElementById('dNama').textContent = item.nama_barang || '-';
        document.getElementById('dMeta').textContent = `${item.kode_barang || '-'} · ${item.satuan || '-'}`;

        document.getElementById('dStokAwal').textContent = (item.stok_awal || 0) + ' pcs';
        document.getElementById('dSaldoAwal').textContent = formatRupiah(item.saldo_awal);
        document.getElementById('dPembelianPcs').textContent = (item.pembelian_pcs || 0) + ' pcs';
        document.getElementById('dTotalPembelian').textContent = formatRupiah(item.total_pembelian);
        document.getElementById('dPenjualanPcs').textContent = (item.penjualan_pcs || 0) + ' pcs';
        document.getElementById('dTotalPenjualan').textContent = formatRupiah(item.total_penjualan);
        document.getElementById('dStokAkhir').textContent = (item.stok_akhir || 0) + ' pcs';
        document.getElementById('dSaldoAkhir').textContent = formatRupiah(item.saldo_akhir);

        document.getElementById('dKode').textContent = item.kode_barang || '-';
        document.getElementById('dSatuan').textContent = item.satuan || '-';
        document.getElementById('dTanggal').textContent = formatDate(item.tanggal);
        document.getElementById('dHpp').textContent = formatRupiah(item.hpp_per_pcs);

        const box = document.getElementById('dLabaRugiBox');
        const label = document.getElementById('dLabaRugiLabel');
        const value = document.getElementById('dLabaRugiValue');
        if (item.keuntungan > 0) {
            box.style.background = '#dcfce7';
            label.textContent = '🟢 Keuntungan';
            value.textContent = '+' + formatRupiah(item.keuntungan);
            value.className = 'fs-3 fw-bold text-success';
        } else if (item.kerugian > 0) {
            box.style.background = '#fee2e2';
            label.textContent = '🔴 Kerugian / Hilang';
            value.textContent = '-' + formatRupiah(item.kerugian);
            value.className = 'fs-3 fw-bold text-danger';
        } else {
            box.style.background = '#f8fafc';
            label.textContent = 'Laba / Rugi';
            value.textContent = 'Impas';
            value.className = 'fs-3 fw-bold text-muted';
        }

        document.getElementById('dEditBtn').href = `{{ url('bendahara/buku-besar-persediaan') }}/${item.id}/edit`;
        const modal = new bootstrap.Modal(document.getElementById('detailModal'));
        modal.show();
    }

    // Live search
    document.getElementById('searchInput')?.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.data-row').forEach(el => {
            const searchAttr = el.getAttribute('data-search');
            el.style.display = (searchAttr && searchAttr.includes(q)) ? '' : 'none';
        });
    });

    // Prevent form resubmission
    if (window.history.replaceState) window.history.replaceState(null, null, window.location.href);
</script>
@endsection
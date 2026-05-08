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
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Persentase SHU</h1>
                        <p class="ck-subtitle">Kelola persentase untuk Sisa Hasil Usaha</p>
                    </div>
                </div>
                <a href="{{ route('bendahara.persentase-shu.create') }}" class="ck-btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Persentase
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

            {{-- ════════════════ TABEL PERSENTASE SHU ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Daftar Persentase
                    </span>
                    <div class="ck-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" class="ck-input" placeholder="Cari keterangan...">
                    </div>
                </div>

                {{-- DESKTOP VIEW --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table" id="persentaseTable">
                        <colgroup>
                            <col style="width: 50px">
                            <col>
                            <col style="width: 150px">
                            <col style="width: 150px">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Keterangan</th>
                                <th class="text-end">Persentase</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                            <tr class="data-row" data-search="{{ strtolower($item->keterangan) }}">
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><strong>{{ $item->keterangan }}</strong></td>
                                <td class="text-end ck-amount">{{ number_format($item->persentase, 2) }}%</td>
                                <td class="text-center">
                                    <div class="ck-action-buttons">
                                        <a href="{{ route('bendahara.persentase-shu.edit', $item->id) }}" class="ck-btn-icon ck-btn-edit" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('bendahara.persentase-shu.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus persentase ini?')" style="display:inline;">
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
                                <td colspan="4">
                                    <i class="bi bi-inbox"></i> Belum ada data Persentase SHU.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE VIEW --}}
                <div class="mobile-view">
                    @forelse($items as $item)
                    <div class="ck-mobile-card data-row" data-search="{{ strtolower($item->keterangan) }}">
                        <div class="ck-mobile-card-header">
                            <div class="ck-mobile-info">
                                <div class="ck-mobile-icon">
                                    <i class="bi bi-percent"></i>
                                </div>
                                <div class="ck-mobile-details">
                                    <h6>{{ $item->keterangan }}</h6>
                                    <p>Persentase: {{ number_format($item->persentase, 2) }}%</p>
                                </div>
                            </div>
                        </div>
                        <div class="ck-mobile-card-footer">
                            <a href="{{ route('bendahara.persentase-shu.edit', $item->id) }}" class="ck-btn-edit-mobile">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('bendahara.persentase-shu.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus persentase ini?')" style="flex:1;">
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
                        <p>Belum ada data Persentase SHU.</p>
                        <a href="{{ route('bendahara.persentase-shu.create') }}" class="ck-btn-primary">Tambah Persentase</a>
                    </div>
                    @endforelse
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

/* ALERT */
.ck-alert-success {
    background: #dcfce7; color: #166534; border-left: 4px solid #16a34a;
    padding: 0.75rem 1rem; border-radius: var(--radius-sm);
    display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem;
}
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; }

/* CARD */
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
.ck-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.ck-card-title i { color: var(--acc); font-size: 1rem; }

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
.ck-table thead th.text-center { text-align: center; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-amount { font-family: var(--mono); font-weight: 600; }

/* ACTION BUTTONS */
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

.ck-btn-primary {
    background: var(--acc); color: white; border: none;
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.5rem;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.ck-btn-primary:hover { background: #6d28d9; transform: translateY(-1px); }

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
    border-bottom: 1px solid var(--border);
}
.ck-mobile-info { display: flex; gap: 0.75rem; align-items: center; }
.ck-mobile-icon {
    width: 48px; height: 48px;
    background: var(--acc);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}
.ck-mobile-details h6 { margin: 0; font-size: 0.9rem; font-weight: 700; color: var(--text); }
.ck-mobile-details p { margin: 0.25rem 0 0; font-size: 0.75rem; color: var(--muted); }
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

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
}
</style>

<script>
// Search functionality
document.getElementById('searchInput')?.addEventListener('input', function () {
    const searchValue = this.value.toLowerCase().trim();
    // Desktop
    document.querySelectorAll('#persentaseTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchValue) ? '' : 'none';
    });
    // Mobile
    document.querySelectorAll('.ck-mobile-card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(searchValue) ? '' : 'none';
    });
});

// Prevent form resubmission
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>
@endsection
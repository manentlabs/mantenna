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
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Bagan Akun</h1>
                        <p class="ck-subtitle">Kelola struktur akun keuangan koperasi</p>
                    </div>
                </div>
                <a href="{{ route('bendahara.bagan-akun.create') }}" class="ck-btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Akun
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

            {{-- ════════════════ STATS GRID ════════════════ --}}
            <div class="ck-stats-grid">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-list-ol"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $totalParent }}</div>
                        <div class="ck-stat-label">Akun Induk</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-diagram-2"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $totalChildren }}</div>
                        <div class="ck-stat-label">Sub Akun</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #0ea5e9;">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $totalAkun }}</div>
                        <div class="ck-stat-label">Total Akun</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL BAGAN AKUN ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Daftar Akun
                    </span>
                    <div class="ck-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" class="ck-input" placeholder="Cari kode / nama akun...">
                    </div>
                </div>

                {{-- DESKTOP VIEW (Tabel dengan indentasi) --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table" id="akunTable">
                        <colgroup>
                            <col style="width: 60px">
                            <col style="width: 140px">
                            <col>
                            <col style="width: 140px">
                            <col style="width: 120px">
                            <col style="width: 150px">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Kode</th>
                                <th>Nama Akun</th>
                                <th>Tipe</th>
                                <th>Level</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($akuns as $index => $akun)
                                @include('bendahara.bagan-akun.partials.row', ['akun' => $akun, 'level' => 0, 'counter' => $index + 1])
                            @empty
                            <tr class="ck-empty-state">
                                <td colspan="6">
                                    <i class="bi bi-inbox"></i> Belum ada data akun
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE VIEW (Card dengan toggle children) --}}
                <div class="mobile-view">
                    @forelse($akuns as $akun)
                        @include('bendahara.bagan-akun.partials.row-mobile', ['akun' => $akun, 'level' => 0])
                    @empty
                    <div class="ck-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Belum ada data akun</p>
                        <a href="{{ route('bendahara.bagan-akun.create') }}" class="ck-btn-primary">Tambah Akun</a>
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
.ck-table thead th.text-center { text-align: center; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-empty-state td { text-align: center; padding: 2rem; color: var(--muted); }
.ck-empty-state i { font-size: 2rem; display: block; margin-bottom: 0.5rem; }

/* Indentasi level akun di tabel desktop */
.ck-indent-1 { padding-left: 2rem !important; }
.ck-indent-2 { padding-left: 3rem !important; }
.ck-indent-3 { padding-left: 4rem !important; }
.ck-indent-4 { padding-left: 5rem !important; }

/* Badge Umum */
.ck-badge {
    background: var(--surface2);
    color: var(--text);
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}
.ck-badge-induk {
    background: #e0e7ff;
    color: #3730a3;
}
.ck-badge-sub {
    background: #f1f5f9;
    color: #475569;
}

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

/* MOBILE VIEW CARD */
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
    width: 40px; height: 40px;
    background: var(--acc-dim);
    border-radius: 10px;
    display: flex;
    align-items: center; justify-content: center;
    color: var(--acc);
    font-size: 1.2rem;
}
.ck-mobile-details h6 { margin: 0 0 0.25rem; font-size: 0.9rem; font-weight: 700; color: var(--text); }
.ck-mobile-details p { margin: 0; font-size: 0.75rem; color: var(--muted); }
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

/* Sub-children untuk mobile */
.ck-sub-children {
    padding-left: 1rem;
    border-left: 3px solid var(--border);
    margin: 0.5rem 0 0;
    display: none;
}
.ck-toggle-children {
    background: none; border: none; color: var(--acc);
    cursor: pointer; display: inline-flex; align-items: center; gap: 0.2rem;
    font-size: 1.2rem;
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
document.addEventListener('DOMContentLoaded', function () {

    // ── Toggle expand/collapse sub-akun ──────────────────────────
    document.querySelectorAll('.toggle-children').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var parentId = this.dataset.id;
            var icon     = this.querySelector('i');
            var children = document.querySelectorAll(
                '#akunTable tbody tr[data-parent="' + parentId + '"]'
            );
            var isCollapsed = Array.from(children).every(function (r) {
                return r.style.display === 'none';
            });

            children.forEach(function (row) {
                row.style.display = isCollapsed ? '' : 'none';

                // Kalau collapse → sembunyikan & reset semua nested di bawahnya
                if (!isCollapsed) {
                    collapseNested(row.dataset.id);
                }
            });

            icon.classList.toggle('bi-caret-right-fill', !isCollapsed);
            icon.classList.toggle('bi-caret-down-fill',   isCollapsed);
        });
    });

    // Sembunyikan semua turunan secara rekursif
    function collapseNested(parentId) {
        document.querySelectorAll(
            '#akunTable tbody tr[data-parent="' + parentId + '"]'
        ).forEach(function (row) {
            row.style.display = 'none';
            var nestedIcon = row.querySelector('.toggle-children i');
            if (nestedIcon) {
                nestedIcon.classList.remove('bi-caret-down-fill');
                nestedIcon.classList.add('bi-caret-right-fill');
            }
            collapseNested(row.dataset.id); // rekursif
        });
    }

    // ── Search real-time ─────────────────────────────────────────
    document.getElementById('searchInput')?.addEventListener('input', function () {
        var val = this.value.toLowerCase().trim();

        if (val === '') {
            // Reset: tampilkan hanya level 0, sembunyikan sub-akun
            document.querySelectorAll('#akunTable tbody tr').forEach(function (row) {
                row.style.display = row.classList.contains('level-0') ? '' : 'none';
            });
            // Reset semua icon toggle
            document.querySelectorAll('.toggle-children i').forEach(function (icon) {
                icon.classList.remove('bi-caret-down-fill');
                icon.classList.add('bi-caret-right-fill');
            });
            return;
        }

        // Saat search: tampilkan semua yang cocok (termasuk sub-akun)
        document.querySelectorAll('#akunTable tbody tr').forEach(function (row) {
            var match = row.textContent.toLowerCase().includes(val);
            row.style.display = match ? '' : 'none';
        });
    });

});
</script>
</div>
</div>
</div>
@endsection
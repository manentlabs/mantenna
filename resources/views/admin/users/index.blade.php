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
        @include('layouts.menu-admin')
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
                        <h1 class="ck-title">Manajemen User</h1>
                        <p class="ck-subtitle">Kelola data user dan hak akses sistem</p>
                    </div>
                </div>
                <a href="{{ route('admin.users.create') }}" class="ck-btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah User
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
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $users->total() }}</div>
                        <div class="ck-stat-label">Total User</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $users->where('is_active', true)->count() }}</div>
                        <div class="ck-stat-label">User Aktif</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">{{ $users->where('role.name', 'Admin')->count() }}</div>
                        <div class="ck-stat-label">Administrator</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TABEL USER ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Daftar User
                    </span>
                    <div class="ck-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" class="ck-input" placeholder="Cari di tabel...">
                    </div>
                </div>

                {{-- DESKTOP VIEW --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table" id="userTable">
                        <colgroup>
                            <col style="width: 60px">
                            <col>
                            <col>
                            <col style="width: 120px">
                            <col style="width: 100px">
                            <col style="width: 100px">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr class="data-row" data-search="{{ strtolower($user->name . ' ' . $user->email . ' ' . ($user->role->name ?? '')) }}">
                                <td class="text-center">{{ $users->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="ck-user-info">
                                        <div class="ck-user-avatar-sm">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="ck-badge-role">
                                        <i class="bi bi-shield-check"></i> {{ $user->role->name ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->is_active)
                                        <span class="ck-badge-active"><i class="bi bi-check-circle"></i> Aktif</span>
                                    @else
                                        <span class="ck-badge-inactive"><i class="bi bi-x-circle"></i> Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="ck-action-buttons">
                                        <button type="button" class="ck-btn-icon ck-btn-view btn-detail-user"
                                                data-bs-toggle="modal" data-bs-target="#modalDetailUser"
                                                data-info="{{ json_encode($user) }}" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="ck-btn-icon ck-btn-edit" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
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
                                <td colspan="6">
                                    <i class="bi bi-inbox"></i> Tidak ada data user yang ditemukan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE VIEW --}}
                <div class="mobile-view">
                    @forelse($users as $user)
                    <div class="ck-mobile-card data-row" data-search="{{ strtolower($user->name . ' ' . $user->email . ' ' . ($user->role->name ?? '')) }}">
                        <div class="ck-mobile-card-header">
                            <div class="ck-mobile-info">
                                <div class="ck-mobile-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                <div class="ck-mobile-details">
                                    <h6>{{ $user->name }}</h6>
                                    <p>{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="ck-mobile-status">
                                @if($user->is_active)
                                    <span class="ck-badge-active"><i class="bi bi-check-circle"></i> Aktif</span>
                                @else
                                    <span class="ck-badge-inactive"><i class="bi bi-x-circle"></i> Nonaktif</span>
                                @endif
                            </div>
                        </div>
                        <div class="ck-mobile-card-body">
                            <div class="ck-mobile-meta">
                                <div><span class="ck-meta-label">Role</span><span>{{ $user->role->name ?? '-' }}</span></div>
                            </div>
                        </div>
                        <div class="ck-mobile-card-footer">
                            <button type="button" class="ck-btn-view-mobile btn-detail-user"
                                    data-bs-toggle="modal" data-bs-target="#modalDetailUser"
                                    data-info="{{ json_encode($user) }}">
                                <i class="bi bi-eye"></i> Lihat
                            </button>
                            <a href="{{ route('admin.users.edit', $user) }}" class="ck-btn-edit-mobile">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="ck-btn-delete-mobile">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="ck-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Tidak ada data user yang ditemukan</p>
                        <a href="{{ route('admin.users.create') }}" class="ck-btn-primary">Tambah User</a>
                    </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator && $users->hasPages())
                <div class="ck-card-footer">
                    <span>Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} data</span>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
                @endif
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>
</div>
</div>

{{-- ═══ MODAL DETAIL USER ═══ --}}
<div class="modal fade" id="modalDetailUser" tabindex="-1" aria-labelledby="modalDetailUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content ck-modal-content">
            <div class="modal-header ck-modal-header">
                <div class="ck-modal-title">
                    <div class="ck-modal-icon">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div>
                        <h5 id="modalDetailUserLabel">Profil Detail User</h5>
                        <p>Informasi lengkap data user</p>
                    </div>
                </div>
                <button type="button" class="ck-modal-close" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body ck-modal-body">
                <div class="ck-detail-section">
                    <h6 class="ck-detail-section-title">
                        <i class="bi bi-person-lines-fill"></i> Identitas
                    </h6>
                    <div class="ck-detail-grid">
                        <div class="ck-detail-item">
                            <div class="ck-detail-icon"><i class="bi bi-person"></i></div>
                            <div>
                                <span class="ck-detail-label">Nama Lengkap</span>
                                <div class="ck-detail-value fw-bold" id="det-name">-</div>
                            </div>
                        </div>
                        <div class="ck-detail-item">
                            <div class="ck-detail-icon"><i class="bi bi-envelope"></i></div>
                            <div>
                                <span class="ck-detail-label">Email</span>
                                <div class="ck-detail-value" id="det-email">-</div>
                            </div>
                        </div>
                        <div class="ck-detail-item">
                            <div class="ck-detail-icon"><i class="bi bi-shield-check"></i></div>
                            <div>
                                <span class="ck-detail-label">Role</span>
                                <div class="ck-detail-value" id="det-role">-</div>
                            </div>
                        </div>
                        <div class="ck-detail-item">
                            <div class="ck-detail-icon"><i class="bi bi-calendar-plus"></i></div>
                            <div>
                                <span class="ck-detail-label">Tanggal Dibuat</span>
                                <div class="ck-detail-value" id="det-created">-</div>
                            </div>
                        </div>
                        <div class="ck-detail-item">
                            <div class="ck-detail-icon"><i class="bi bi-info-circle"></i></div>
                            <div>
                                <span class="ck-detail-label">Status</span>
                                <div id="det-status-container"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer ck-modal-footer">
                <button type="button" class="ck-btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* ═══════════════════════════════════════════════════════════════
   CK-WRAPPER – gaya identik dengan halaman catatan keuangan
═══════════════════════════════════════════════════════════════ */
:root {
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
}

.ck-wrapper {
    font-family: 'Segoe UI', system-ui, sans-serif;
    color: var(--text);
    background: var(--bg);
    min-height: 100vh;
    padding: 1.5rem 1rem 3rem 0;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

/* ── MODAL ── */
.modal-backdrop { background: rgba(0,0,0,.55) !important; }
.modal-backdrop.show { opacity: 1 !important; }

.ck-modal-content {
    border: none !important;
    border-radius: var(--radius) !important;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.28);
}

.ck-modal-header {
    padding: 1.1rem 1.4rem !important;
    background: var(--surface2) !important;
    border-bottom: 1px solid var(--border2) !important;
    align-items: center;
}
.ck-modal-title {
    display: flex;
    align-items: center;
    gap: .875rem;
}
.ck-modal-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    background: var(--acc);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.ck-modal-title h5 {
    font-size: .95rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
    margin: 0;
}
.ck-modal-title p {
    font-size: .72rem;
    color: var(--muted);
    margin: .15rem 0 0;
}
.ck-modal-close {
    width: 32px; height: 32px;
    border: none;
    background: var(--acc-dim);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    color: var(--muted);
    font-size: 1rem;
    transition: .2s;
    margin-left: auto;
    flex-shrink: 0;
}
.ck-modal-close:hover { background: var(--acc-bdr); color: var(--acc); }

.ck-modal-body {
    padding: 1.4rem !important;
    background: var(--surface) !important;
}
.ck-modal-footer {
    padding: .875rem 1.4rem !important;
    background: var(--surface2) !important;
    border-top: 1px solid var(--border2) !important;
    justify-content: flex-end;
    gap: .75rem;
}

.ck-detail-section { display: flex; flex-direction: column; gap: 1rem; }
.ck-detail-section-title {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-size: .8rem;
    font-weight: 700;
    color: var(--acc);
    text-transform: uppercase;
    letter-spacing: .06em;
    margin: 0;
    padding-left: .6rem;
    border-left: 3px solid var(--acc);
}
.ck-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: .875rem;
}
.ck-detail-item {
    display: flex;
    align-items: flex-start;
    gap: .75rem;
    padding: .875rem 1rem;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    transition: border-color .2s;
}
.ck-detail-item:hover { border-color: var(--acc-bdr); }
.ck-detail-icon {
    width: 34px; height: 34px;
    background: var(--acc-dim);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: var(--acc);
    font-size: .9rem;
    flex-shrink: 0;
}
.ck-detail-label {
    display: block;
    font-size: .68rem;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .05em;
    margin-bottom: .25rem;
}
.ck-detail-value {
    font-size: .88rem;
    color: var(--text);
    font-weight: 500;
    line-height: 1.4;
}
@media (max-width: 767px) {
    .ck-detail-grid { grid-template-columns: 1fr; }
    .ck-modal-body { padding: 1rem !important; }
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
    grid-template-columns: repeat(3, 1fr);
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
.ck-table thead th.text-center { text-align: center; }
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-user-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.ck-user-avatar-sm {
    width: 32px;
    height: 32px;
    background: var(--acc);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.7rem;
}
.ck-badge-role {
    background: #e0f2fe; color: #0369a1;
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}
.ck-badge-active {
    background: #dcfce7; color: #166534;
    padding: 0.2rem 0.5rem; border-radius: 20px; font-size: 0.7rem;
    font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;
}
.ck-badge-inactive {
    background: #f1f3f5; color: #6c757d;
    padding: 0.2rem 0.5rem; border-radius: 20px; font-size: 0.7rem;
    font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;
}

/* ACTION BUTTONS */
.ck-action-buttons { display: flex; gap: 0.5rem; justify-content: center; }
.ck-btn-icon {
    width: 30px; height: 30px; border: none; border-radius: 6px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.8rem; cursor: pointer; transition: all 0.2s;
}
.ck-btn-view   { background: var(--acc-dim); color: var(--acc); }
.ck-btn-view:hover { background: var(--acc); color: white; }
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
.ck-btn-secondary {
    background: var(--surface2);
    color: var(--muted);
    border: 1px solid var(--border2);
    padding: 0.6rem 1.2rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.84rem;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}
.ck-btn-secondary:hover {
    background: #e9e5f5;
    color: var(--text);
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
.ck-mobile-avatar {
    width: 48px; height: 48px;
    background: var(--acc);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.2rem; font-weight: 700;
}
.ck-mobile-details h6 { margin: 0 0 0.25rem; font-size: 0.9rem; font-weight: 700; color: var(--text); }
.ck-mobile-details p { margin: 0; font-size: 0.75rem; color: var(--muted); }
.ck-mobile-status { text-align: right; }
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
.ck-btn-view-mobile, .ck-btn-edit-mobile, .ck-btn-delete-mobile {
    flex: 1; padding: 0.4rem; border-radius: var(--radius-sm);
    font-size: 0.75rem; font-weight: 600;
    display: flex; align-items: center; justify-content: center; gap: 0.3rem;
    text-decoration: none; border: none; cursor: pointer;
}
.ck-btn-view-mobile { background: var(--acc-dim); color: var(--acc); }
.ck-btn-view-mobile:hover { background: var(--acc); color: white; }
.ck-btn-edit-mobile { background: #fef3c7; color: #92400e; }
.ck-btn-edit-mobile:hover { background: #fbbf24; color: white; }
.ck-btn-delete-mobile { background: #ffe4e6; color: #be123c; }
.ck-btn-delete-mobile:hover { background: #dc3545; color: white; }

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

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
}
</style>

<script>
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

// Modal Detail User Handler
document.querySelectorAll('.btn-detail-user').forEach(button => {
    button.addEventListener('click', function() {
        const data = JSON.parse(this.getAttribute('data-info'));
        document.getElementById('det-name').innerText = data.name || '-';
        document.getElementById('det-email').innerText = data.email || '-';
        document.getElementById('det-role').innerText = data.role?.name || '-';
        document.getElementById('det-created').innerText = data.created_at ? new Date(data.created_at).toLocaleDateString('id-ID') : '-';
        const statusContainer = document.getElementById('det-status-container');
        if (data.is_active) {
            statusContainer.innerHTML = `<span class="ck-badge-active"><i class="bi bi-check-circle"></i> AKTIF</span>`;
        } else {
            statusContainer.innerHTML = `<span class="ck-badge-inactive"><i class="bi bi-x-circle"></i> NONAKTIF</span>`;
        }
    });
});
</script>
@endsection
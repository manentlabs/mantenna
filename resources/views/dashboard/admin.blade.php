@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

@extends('layouts.app')
@section('content')

<style>
/* ═══════════════════════════════════════════════════
   GLOBAL BACKGROUND
═══════════════════════════════════════════════════ */
body,
.container-fluid,
main,
[role="main"],
.content-wrapper,
#content,
#main-content {
    background: #ede9fe !important;
}
.container-fluid { padding: 0 !important; }
.row            { margin: 0 !important; }
.col-lg-3,
.col-md-4       { padding: 0 !important; }
.col-lg-9,
.col-md-8       { padding: 0 !important; }

/* ═══════════════════════════════════════════════════
   CSS VARIABLES
═══════════════════════════════════════════════════ */
.dbw {
    --acc:        #7c3aed;
    --acc-lt:     #8b5cf6;
    --acc-dim:    rgba(139,92,246,.13);
    --acc-bdr:    rgba(139,92,246,.28);

    --blue:       #4f46e5;
    --blue-dim:   rgba(79,70,229,.12);
    --blue-bdr:   rgba(79,70,229,.28);

    --amber:      #b45309;
    --amber-dim:  rgba(180,83,9,.12);
    --amber-bdr:  rgba(180,83,9,.28);

    --teal:       #0f766e;
    --teal-dim:   rgba(15,118,110,.12);
    --teal-bdr:   rgba(15,118,110,.28);

    --bg:         #ede9fe;
    --surface:    #ffffff;
    --surface2:   #f5f3ff;
    --border:     rgba(139,92,246,.14);
    --border2:    rgba(139,92,246,.24);

    --text:       #1e1b4b;
    --text2:      #4c1d95;
    --muted:      rgba(100,80,160,.55);
    --muted2:     rgba(100,80,160,.30);

    --radius:     14px;
    --radius-sm:  9px;
    --shadow:     0 1px 6px rgba(109,40,217,.07);
    --shadow-md:  0 4px 16px rgba(109,40,217,.10);

    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    color: var(--text);
    background: var(--bg);
    min-height: 100vh;
    padding: 1.5rem 1.25rem 3rem 0;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

/* ═══════════════════════════════════════════════════
   PAGE HEADER
═══════════════════════════════════════════════════ */
.dbw-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--shadow);
}
.dbw-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.dbw-header-icon {
    width: 50px;
    height: 50px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    color: var(--acc);
    flex-shrink: 0;
}
.dbw-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--text);
    margin: 0;
    letter-spacing: -.01em;
}
.dbw-subtitle {
    font-size: 0.79rem;
    color: var(--muted);
    margin: .18rem 0 0;
}
.dbw-date-badge {
    display: flex;
    align-items: center;
    gap: .5rem;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: .5rem .9rem;
    font-size: .8rem;
    color: var(--muted);
    white-space: nowrap;
}
.dbw-date-badge i { color: var(--acc); }

/* ═══════════════════════════════════════════════════
   STATS GRID
═══════════════════════════════════════════════════ */
.dbw-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}

.dbw-stat {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.2rem 1.25rem 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .875rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: transform .2s, box-shadow .2s;
}
.dbw-stat::before {
    content: '';
    position: absolute;
    inset: 0 0 auto 0;
    height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}
.dbw-stat:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

/* colour variants */
.dbw-stat-purple { border-color: var(--acc-bdr); }
.dbw-stat-purple::before  { background: var(--acc); }
.dbw-stat-purple .dbw-stat-ico   { color: var(--acc); background: var(--acc-dim); border-color: var(--acc-bdr); }
.dbw-stat-purple .dbw-stat-chip  { color: var(--acc); background: var(--acc-dim); border-color: var(--acc-bdr); }

.dbw-stat-blue { border-color: var(--blue-bdr); }
.dbw-stat-blue::before    { background: var(--blue); }
.dbw-stat-blue .dbw-stat-ico     { color: var(--blue); background: var(--blue-dim); border-color: var(--blue-bdr); }
.dbw-stat-blue .dbw-stat-chip    { color: var(--blue); background: var(--blue-dim); border-color: var(--blue-bdr); }

.dbw-stat-amber { border-color: var(--amber-bdr); }
.dbw-stat-amber::before   { background: var(--amber); }
.dbw-stat-amber .dbw-stat-ico    { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.dbw-stat-amber .dbw-stat-chip   { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }

.dbw-stat-teal { border-color: var(--teal-bdr); }
.dbw-stat-teal::before    { background: var(--teal); }
.dbw-stat-teal .dbw-stat-ico     { color: var(--teal); background: var(--teal-dim); border-color: var(--teal-bdr); }
.dbw-stat-teal .dbw-stat-chip    { color: var(--teal); background: var(--teal-dim); border-color: var(--teal-bdr); }

.dbw-stat-body { flex: 1; min-width: 0; }
.dbw-stat-lbl {
    font-size: .7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: var(--muted);
    margin: 0 0 .3rem;
}
.dbw-stat-val {
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--text);
    margin: 0 0 .45rem;
    line-height: 1.1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dbw-stat-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: .67rem;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 20px;
    border: 1px solid;
}
.dbw-stat-ico {
    width: 50px;
    height: 50px;
    border-radius: var(--radius-sm);
    border: 1px solid;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

/* ═══════════════════════════════════════════════════
   CARD
═══════════════════════════════════════════════════ */
.dbw-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
}
.dbw-card-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: .9rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
}
.dbw-card-title {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-size: .875rem;
    font-weight: 600;
    color: var(--text);
}
.dbw-card-title i { color: var(--acc); font-size: 1rem; }
.dbw-card-bd { padding: 1.25rem; }

.dbw-view-all {
    display: flex;
    align-items: center;
    gap: .35rem;
    font-size: .78rem;
    font-weight: 600;
    color: var(--acc);
    text-decoration: none;
    transition: gap .15s;
}
.dbw-view-all:hover { gap: .6rem; color: var(--acc-lt); }

/* ═══════════════════════════════════════════════════
   CHARTS LAYOUT
═══════════════════════════════════════════════════ */
.dbw-charts-row {
    display: grid;
    grid-template-columns: 1fr 310px;
    gap: 1rem;
}
.dbw-donut-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .875rem;
}
.dbw-donut-wrap canvas {
    max-height: 185px;
    max-width:  185px;
}
.dbw-legend { width: 100%; display: flex; flex-direction: column; gap: 6px; }
.dbw-legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: .78rem;
    color: var(--muted);
}
.dbw-legend-dot   { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
.dbw-legend-label { flex: 1; }
.dbw-legend-val   { font-weight: 600; color: var(--text); }

/* ═══════════════════════════════════════════════════
   TABLE  (desktop only)
═══════════════════════════════════════════════════ */
.dbw-table-wrap { overflow-x: auto; }
.dbw-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .84rem;
}
.dbw-table thead tr { border-bottom: 1px solid var(--border2); }
.dbw-table th {
    padding: .7rem 1.25rem;
    font-size: .69rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: var(--muted);
    text-align: left;
    background: var(--surface2);
    white-space: nowrap;
}
.dbw-table td {
    padding: .8rem 1.25rem;
    border-bottom: 1px solid var(--border);
    color: var(--text);
    vertical-align: middle;
}
.dbw-table tbody tr:last-child td { border-bottom: none; }
.dbw-table tbody tr { transition: background .15s; }
.dbw-table tbody tr:hover td { background: rgba(139,92,246,.04); }

/* badges & code */
.dbw-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .69rem;
    font-weight: 600;
    background: var(--acc-dim);
    color: var(--acc);
    border: 1px solid var(--acc-bdr);
}
.dbw-code {
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: 4px;
    padding: 2px 7px;
    font-size: .75rem;
    font-family: 'Courier New', monospace;
    color: var(--acc);
}
.dbw-empty {
    text-align: center;
    padding: 2.5rem;
    color: var(--muted);
    font-size: .875rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .5rem;
}
.dbw-empty i { font-size: 2rem; opacity: .3; }
.fw-medium { font-weight: 500; }

/* ═══════════════════════════════════════════════════
   MOBILE CARDS  — hidden by default, shown ≤767px
═══════════════════════════════════════════════════ */
.dbw-mobile-list {
    display: none; /* ← KEY FIX: hidden on desktop */
    padding: .875rem;
    flex-direction: column;
    gap: .75rem;
}
.dbw-trx-card {
    background: var(--surface2);
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: .875rem;
    display: flex;
    flex-direction: column;
    gap: .65rem;
}
.dbw-trx-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
}
.dbw-trx-body {
    display: flex;
    flex-direction: column;
    gap: .4rem;
    font-size: .83rem;
    color: var(--text);
}
.dbw-trx-lbl {
    font-size: .69rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--muted);
    display: block;
    margin-bottom: 2px;
}
.dbw-date-chip {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: 6px;
    padding: 3px 8px;
    font-size: .75rem;
    color: var(--muted);
}

/* ═══════════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════════ */
@media (max-width: 1199px) {
    .dbw-stats      { grid-template-columns: repeat(2, 1fr); }
    .dbw-charts-row { grid-template-columns: 1fr; }
}

@media (max-width: 767px) {
    .dbw {
        padding: 5rem .75rem 2.5rem;
        gap: .875rem;
    }
    .dbw-header {
        flex-direction: column;
        align-items: flex-start;
        gap: .75rem;
    }
    .dbw-date-badge { align-self: flex-start; }
    .dbw-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: .75rem;
    }
    .dbw-stat-val { font-size: 1.15rem; }

    /* hide desktop table, show mobile cards */
    .dbw-table-wrap  { display: none; }
    .dbw-mobile-list { display: flex; }  /* ← show on mobile */
}

@media print {
    .dbw { background: #fff; color: #000; padding: 1rem; }
}
</style>

<div class="container-fluid">
    <div class="row">

        {{-- ── Sidebar ── --}}
        <div class="col-lg-3 col-md-4 mb-4">
            @include('layouts.menu-admin')
        </div>

        {{-- ── Main ── --}}
        <div class="col-lg-9 col-md-8">
            <div class="dbw">

                {{-- ══ HEADER ══ --}}
                <div class="dbw-header">
                    <div class="dbw-header-left">
                        <div class="dbw-header-icon">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <div>
                            <h1 class="dbw-title">Dashboard Admin</h1>
                            <p class="dbw-subtitle">Ringkasan data anggota, user, dan konfigurasi sistem</p>
                        </div>
                    </div>
                    <div class="dbw-date-badge">
                        <i class="bi bi-calendar3"></i>
                        <span id="dbwCurrentDate"></span>
                    </div>
                </div>

                {{-- ══ STATS GRID ══ --}}
                <div class="dbw-stats">

                    <div class="dbw-stat dbw-stat-purple">
                        <div class="dbw-stat-body">
                            <p class="dbw-stat-lbl">Total Anggota</p>
                            <h2 class="dbw-stat-val">{{ number_format($totalAnggota ?? 0) }}</h2>
                            <span class="dbw-stat-chip"><i class="bi bi-people-fill"></i> Terdaftar</span>
                        </div>
                        <div class="dbw-stat-ico"><i class="bi bi-people-fill"></i></div>
                    </div>

                    <div class="dbw-stat dbw-stat-blue">
                        <div class="dbw-stat-body">
                            <p class="dbw-stat-lbl">Total User</p>
                            <h2 class="dbw-stat-val">{{ number_format($totalUser ?? 0) }}</h2>
                            <span class="dbw-stat-chip"><i class="bi bi-person-check-fill"></i> Sistem</span>
                        </div>
                        <div class="dbw-stat-ico"><i class="bi bi-person-check-fill"></i></div>
                    </div>

                    <div class="dbw-stat dbw-stat-amber">
                        <div class="dbw-stat-body">
                            <p class="dbw-stat-lbl">Total Akun (COA)</p>
                            <h2 class="dbw-stat-val">{{ number_format($totalAkun ?? 0) }}</h2>
                            <span class="dbw-stat-chip"><i class="bi bi-wallet2"></i> Bagan Akun</span>
                        </div>
                        <div class="dbw-stat-ico"><i class="bi bi-wallet2"></i></div>
                    </div>

                    <div class="dbw-stat dbw-stat-teal">
                        <div class="dbw-stat-body">
                            <p class="dbw-stat-lbl">Total Sub-Akun</p>
                            <h2 class="dbw-stat-val">{{ number_format($totalSubAkun ?? 0) }}</h2>
                            <span class="dbw-stat-chip"><i class="bi bi-diagram-3-fill"></i> Detail</span>
                        </div>
                        <div class="dbw-stat-ico"><i class="bi bi-diagram-3-fill"></i></div>
                    </div>

                </div>

                {{-- ══ CHARTS ROW 1 ══ --}}
                <div class="dbw-charts-row">

                    <div class="dbw-card">
                        <div class="dbw-card-hd">
                            <span class="dbw-card-title">
                                <i class="bi bi-bar-chart-steps"></i> Anggota per Kecamatan
                            </span>
                        </div>
                        <div class="dbw-card-bd">
                            <canvas id="dbwAnggotaChart" height="110"></canvas>
                        </div>
                    </div>

                    <div class="dbw-card">
                        <div class="dbw-card-hd">
                            <span class="dbw-card-title">
                                <i class="bi bi-pie-chart"></i> Distribusi Tipe Akun
                            </span>
                        </div>
                        <div class="dbw-card-bd dbw-donut-wrap">
                            <canvas id="dbwAkunChart"></canvas>
                            <div id="dbwAkunLegend" class="dbw-legend"></div>
                        </div>
                    </div>

                </div>

                {{-- ══ CHARTS ROW 2 ══ --}}
                <div class="dbw-charts-row">

                    <div class="dbw-card">
                        <div class="dbw-card-hd">
                            <span class="dbw-card-title">
                                <i class="bi bi-graph-up"></i> Pertumbuhan Anggota (6 Bulan Terakhir)
                            </span>
                        </div>
                        <div class="dbw-card-bd">
                            <canvas id="dbwGrowthChart" height="110"></canvas>
                        </div>
                    </div>

                    <div class="dbw-card">
                        <div class="dbw-card-hd">
                            <span class="dbw-card-title">
                                <i class="bi bi-person-badge"></i> User Berdasarkan Role
                            </span>
                        </div>
                        <div class="dbw-card-bd">
                            <canvas id="dbwRoleChart" height="200"></canvas>
                        </div>
                    </div>

                </div>

                {{-- ══ TABEL ANGGOTA TERBARU ══ --}}
                <div class="dbw-card">
                    <div class="dbw-card-hd">
                        <span class="dbw-card-title">
                            <i class="bi bi-person-plus-fill"></i> Anggota Terbaru
                        </span>
                        <a href="{{ route('admin.anggota.index') }}" class="dbw-view-all">
                            Lihat semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    {{-- Desktop table --}}
                    <div class="dbw-table-wrap">
                        <table class="dbw-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Anggota</th>
                                    <th>Kecamatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestAnggota as $i => $anggota)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-medium">{{ $anggota->nama }}</td>
                                    <td>
                                        <span class="dbw-badge">
                                            <i class="bi bi-geo-alt"></i> {{ $anggota->kecamatan }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="dbw-empty">
                                            <i class="bi bi-inbox"></i> Belum ada data anggota
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile cards --}}
                    <div class="dbw-mobile-list">
                        @forelse($latestAnggota as $anggota)
                        <div class="dbw-trx-card">
                            <div class="dbw-trx-top">
                                <span class="dbw-date-chip"><i class="bi bi-person-fill"></i> Anggota</span>
                                <span class="dbw-badge">{{ $anggota->kecamatan }}</span>
                            </div>
                            <div class="dbw-trx-body">
                                <span class="dbw-trx-lbl">Nama</span>
                                <span>{{ $anggota->nama }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="dbw-empty"><i class="bi bi-inbox"></i> Tidak ada anggota</div>
                        @endforelse
                    </div>
                </div>

                {{-- ══ TABEL USER TERBARU ══ --}}
                <div class="dbw-card">
                    <div class="dbw-card-hd">
                        <span class="dbw-card-title">
                            <i class="bi bi-person-check-fill"></i> User Terbaru
                        </span>
                        <a href="{{ route('admin.users.index') }}" class="dbw-view-all">
                            Lihat semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    {{-- Desktop table --}}
                    <div class="dbw-table-wrap">
                        <table class="dbw-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestUser as $i => $user)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-medium">{{ $user->name }}</td>
                                    <td><code class="dbw-code">{{ $user->email }}</code></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="dbw-empty">
                                            <i class="bi bi-inbox"></i> Belum ada data user
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile cards --}}
                    <div class="dbw-mobile-list">
                        @forelse($latestUser as $user)
                        <div class="dbw-trx-card">
                            <div class="dbw-trx-top">
                                <span class="dbw-date-chip"><i class="bi bi-envelope"></i> User</span>
                            </div>
                            <div class="dbw-trx-body">
                                <span class="dbw-trx-lbl">Nama</span>
                                <span>{{ $user->name }}</span>
                                <span class="dbw-trx-lbl" style="margin-top:.35rem">Email</span>
                                <code class="dbw-code">{{ $user->email }}</code>
                            </div>
                        </div>
                        @empty
                        <div class="dbw-empty"><i class="bi bi-inbox"></i> Tidak ada user</div>
                        @endforelse
                    </div>
                </div>

            </div>{{-- /.dbw --}}
        </div>{{-- /.col-lg-9 --}}
    </div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Tanggal ── */
    const d = new Date();
    document.getElementById('dbwCurrentDate').textContent =
        d.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });

    const PALETTE = ['#a78bfa','#60a5fa','#fbbf24','#34d399','#f87171','#fb923c','#818cf8'];

    /* ── 1. Bar: Anggota per Kecamatan ── */
    new Chart(document.getElementById('dbwAnggotaChart'), {
        type: 'bar',
        data: {
            labels:   {!! json_encode($anggotaPerKecamatan->keys()) !!},
            datasets: [{
                label: 'Jumlah Anggota',
                data:  {!! json_encode($anggotaPerKecamatan->values()) !!},
                backgroundColor: 'rgba(139,92,246,.25)',
                borderColor:     '#7c3aed',
                borderWidth: 1.5,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    /* ── 2. Doughnut: Tipe Akun ── */
    const akunLabels = {!! json_encode($akunPerTipe->keys()) !!};
    const akunValues = {!! json_encode($akunPerTipe->values()) !!};
    const total      = akunValues.reduce((a, b) => a + b, 0);

    new Chart(document.getElementById('dbwAkunChart'), {
        type: 'doughnut',
        data: {
            labels: akunLabels,
            datasets: [{
                data: akunValues,
                backgroundColor: PALETTE.slice(0, akunLabels.length),
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '68%',
            plugins: { legend: { display: false } }
        }
    });

    /* Custom legend */
    const legend = document.getElementById('dbwAkunLegend');
    akunLabels.forEach((lbl, i) => {
        const pct = total > 0 ? ((akunValues[i] / total) * 100).toFixed(1) : 0;
        legend.insertAdjacentHTML('beforeend', `
            <div class="dbw-legend-item">
                <span class="dbw-legend-dot" style="background:${PALETTE[i]}"></span>
                <span class="dbw-legend-label">${lbl}</span>
                <span class="dbw-legend-val">${pct}%</span>
            </div>`);
    });

    /* ── 3. Line: Pertumbuhan Anggota ── */
    new Chart(document.getElementById('dbwGrowthChart'), {
        type: 'line',
        data: {
            labels:   {!! json_encode($anggotaPerBulan->keys()) !!},
            datasets: [{
                label: 'Anggota Baru',
                data:  {!! json_encode($anggotaPerBulan->values()) !!},
                borderColor:     '#7c3aed',
                backgroundColor: 'rgba(124,58,237,.1)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#7c3aed',
                pointBorderColor:    '#fff',
                pointBorderWidth:    2,
                pointRadius:         4,
                pointHoverRadius:    6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    /* ── 4. Horizontal Bar: User per Role ── */
    new Chart(document.getElementById('dbwRoleChart'), {
        type: 'bar',
        data: {
            labels:   {!! json_encode($userPerRole->keys()) !!},
            datasets: [{
                label: 'Jumlah User',
                data:  {!! json_encode($userPerRole->values()) !!},
                backgroundColor: PALETTE.slice(0, 4),
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' } },
                y: { grid: { display: false } }
            }
        }
    });

});
</script>

@endsection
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
        @include('layouts.menu-anggota')
    </div>

    {{-- Main Content --}}
    <div class="col-lg-9 col-md-8">
        <div class="ck-wrapper">

            {{-- ════════════════ PAGE HEADER ════════════════ --}}
            <div class="ck-header">
                <div class="ck-header-left">
                    <div class="ck-header-icon">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Dashboard</h1>
                        <p class="ck-subtitle">Selamat datang, {{ $anggota->nama }}</p>
                    </div>
                </div>
            </div>

            {{-- ════════════════ STATS GRID (6 cards) ════════════════ --}}
            <div class="ck-stats-grid ck-stats-grid-6">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Simpanan</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalTabungan, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Tabungan</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #ef4444;">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Piutang</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Pendapatan</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #8b5cf6;">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($nominalBulanIni, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Transaksi Bulan Ini</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #6b7280;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($nominalHariIni, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Transaksi Hari Ini</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ GRAFIK GRID (2 cards) ════════════════ --}}
            <div class="ck-grafik-grid">
                <div class="ck-card">
                    <div class="ck-card-header">
                        <span class="ck-card-title">
                            <i class="bi bi-bar-chart-line"></i> Transaksi 12 Bulan Terakhir
                        </span>
                    </div>
                    <div class="ck-card-body">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <div class="ck-card">
                    <div class="ck-card-header">
                        <span class="ck-card-title">
                            <i class="bi bi-graph-up"></i> Tren Nominal
                        </span>
                    </div>
                    <div class="ck-card-body">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- ════════════════ TRANSAKSI TERAKHIR ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-clock-history"></i> Transaksi Terakhir
                    </span>
                    <a href="{{ route('anggota.transaksi.index') }}" class="ck-link-btn">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                {{-- DESKTOP TABLE --}}
                <div class="ck-table-wrap desktop-view">
                    <table class="ck-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerakhir as $t)
                            <tr>
                                <td><span class="ck-date">{{ \Carbon\Carbon::parse($t->tanggal)->translatedFormat('d M Y') }}</span></td>
                                <td>{{ $t->akun ?? $t->label ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr class="ck-empty-state">
                                <td colspan="3">
                                    <i class="bi bi-inbox"></i> Belum ada transaksi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE CARD VIEW --}}
                <div class="mobile-view">
                    @forelse($transaksiTerakhir as $t)
                    <div class="ck-mobile-card">
                        <div class="ck-mobile-card-header">
                            <div class="ck-mobile-info">
                                <div class="ck-mobile-icon bg-primary">
                                    <i class="bi bi-arrow-left-right"></i>
                                </div>
                                <div class="ck-mobile-details">
                                    <h6>{{ $t->akun ?? $t->label ?? '-' }}</h6>
                                    <p>{{ \Carbon\Carbon::parse($t->tanggal)->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="ck-mobile-amount">
                                Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="ck-empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>Belum ada transaksi</p>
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
   CK-WRAPPER – gaya identik dengan tema ungu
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

/* STATS GRID - 6 kolom pada desktop */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}
.ck-stats-grid-6 {
    grid-template-columns: repeat(6, 1fr);
}
@media (max-width: 1200px) {
    .ck-stats-grid-6 {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 768px) {
    .ck-stats-grid, .ck-stats-grid-6 {
        grid-template-columns: 1fr;
    }
}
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
.ck-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(139,92,246,.1);
}
.ck-stat-icon {
    width: 48px; height: 48px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; color: white; flex-shrink: 0;
}
.ck-stat-value { font-size: 1rem; font-weight: 700; color: rgba(46,26,110,.95); line-height: 1.2; word-break: break-word; }
.ck-stat-label { font-size: 0.7rem; color: var(--muted); margin-top: 0.2rem; }

/* GRAFIK GRID */
.ck-grafik-grid {
    display: grid;
    grid-template-columns: 7fr 5fr;
    gap: 1rem;
}
@media (max-width: 991px) {
    .ck-grafik-grid {
        grid-template-columns: 1fr;
    }
}

/* CARD */
.ck-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.ck-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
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
.ck-card-body {
    padding: 1.25rem;
}
.ck-link-btn {
    font-size: 0.75rem;
    color: var(--acc);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    transition: color 0.2s;
}
.ck-link-btn:hover {
    color: #6d28d9;
    text-decoration: underline;
}

/* TABLE */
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
}
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-date {
    font-size: 0.8rem;
}
.ck-empty-state {
    text-align: center; padding: 2rem; color: var(--muted);
}
.ck-empty-state i { font-size: 3rem; margin-bottom: 0.5rem; display: block; }

/* MOBILE CARD */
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
    align-items: center;
    gap: 0.75rem;
    border-bottom: 1px solid var(--border);
}
.ck-mobile-info { display: flex; gap: 0.75rem; flex: 1; align-items: center; }
.ck-mobile-icon {
    width: 40px; height: 40px;
    background: var(--acc);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1rem;
    flex-shrink: 0;
}
.ck-mobile-details h6 { margin: 0; font-size: 0.85rem; font-weight: 700; color: var(--text); }
.ck-mobile-details p { margin: 0.25rem 0 0; font-size: 0.7rem; color: var(--muted); }
.ck-mobile-amount {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--acc);
    white-space: nowrap;
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-card-body { padding: 1rem; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($grafikLabels);
    const data   = @json($grafikData);

    const formatRupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID');

    // Warna ungu untuk grafik
    const primaryColor = '#7c3aed';
    const primaryLight = 'rgba(124, 58, 237, 0.2)';

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Nominal',
                data,
                backgroundColor: primaryLight,
                borderColor: primaryColor,
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: { y: { ticks: { callback: formatRupiah } } }
        }
    });

    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Tren',
                data,
                borderColor: primaryColor,
                backgroundColor: primaryLight,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: primaryColor,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: { y: { ticks: { callback: formatRupiah } } }
        }
    });
</script>
@endsection
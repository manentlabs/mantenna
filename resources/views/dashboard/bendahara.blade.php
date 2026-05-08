@extends('layouts.app')
@section('content')

<style>
/* Hilangkan background putih dari Bootstrap & layout utama */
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

/* Hapus padding/margin Bootstrap yang bisa muncul sebagai celah putih */
.container-fluid { padding: 0 !important; }
.row { margin: 0 !important; }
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
<div class="db-wrapper">

    {{-- ════════════════ PAGE HEADER ════════════════ --}}
    <div class="db-header">
        <div class="db-header-left">
            <div class="db-header-icon">
                <i class="bi bi-speedometer2"></i>
            </div>
            <div>
                <h1 class="db-title">Dashboard Bendahara</h1>
                <p class="db-subtitle">Ringkasan aktivitas transaksi koperasi</p>
            </div>
        </div>
        <div class="db-header-right">
            <div class="db-date-badge">
                <i class="bi bi-calendar3"></i>
                <span id="currentDate"></span>
            </div>
        </div>
    </div>

    {{-- ════════════════ STATS CARDS ════════════════ --}}
    <div class="db-stats-grid">

        <div class="db-stat-card db-stat-blue">
            <div class="db-stat-body">
                <p class="db-stat-label">Total Transaksi</p>
                <h2 class="db-stat-value">{{ number_format($totalTransaksi ?? 0) }}</h2>
                <span class="db-stat-badge">
                    <i class="bi bi-receipt"></i> Semua periode
                </span>
            </div>
            <div class="db-stat-icon">
                <i class="bi bi-receipt-cutoff"></i>
            </div>
        </div>

        <div class="db-stat-card db-stat-green">
            <div class="db-stat-body">
                <p class="db-stat-label">Total Pemasukan</p>
                <h2 class="db-stat-value">Rp {{ number_format($totalPemasukan ?? 0) }}</h2>
                <span class="db-stat-badge">
                    <i class="bi bi-arrow-down-circle"></i> Kas masuk
                </span>
            </div>
            <div class="db-stat-icon">
                <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
        </div>

        <div class="db-stat-card db-stat-amber">
            <div class="db-stat-body">
                <p class="db-stat-label">Total Pengeluaran</p>
                <h2 class="db-stat-value">Rp {{ number_format($totalPengeluaran ?? 0) }}</h2>
                <span class="db-stat-badge">
                    <i class="bi bi-arrow-up-circle"></i> Kas keluar
                </span>
            </div>
            <div class="db-stat-icon">
                <i class="bi bi-arrow-up-circle-fill"></i>
            </div>
        </div>

        <div class="db-stat-card db-stat-teal">
            <div class="db-stat-body">
                <p class="db-stat-label">Saldo Berjalan</p>
                <h2 class="db-stat-value">Rp {{ number_format($saldo ?? 0) }}</h2>
                <span class="db-stat-badge">
                    <i class="bi bi-wallet2"></i> Posisi saat ini
                </span>
            </div>
            <div class="db-stat-icon">
                <i class="bi bi-wallet-fill"></i>
            </div>
        </div>

    </div>

    {{-- ════════════════ CHARTS ROW ════════════════ --}}
    <div class="db-charts-row">

        <div class="db-card db-chart-main">
            <div class="db-card-header">
                <span class="db-card-title">
                    <i class="bi bi-bar-chart-line"></i>
                    Grafik Transaksi 6 Bulan Terakhir
                </span>
            </div>
            <div class="db-card-body">
                <canvas id="chartTransaksi" height="100"></canvas>
            </div>
        </div>

        <div class="db-card db-chart-side">
            <div class="db-card-header">
                <span class="db-card-title">
                    <i class="bi bi-pie-chart"></i>
                    Jenis Transaksi
                </span>
            </div>
            <div class="db-card-body db-donut-wrap">
                <canvas id="chartJenis"></canvas>
                <div id="chartJenisLegend" class="db-legend"></div>
            </div>
        </div>

    </div>

    {{-- ════════════════ TRANSAKSI TERBARU ════════════════ --}}
    <div class="db-card">
        <div class="db-card-header">
            <span class="db-card-title">
                <i class="bi bi-clock-history"></i>
                Transaksi Terbaru
            </span>
            <a href="{{ route('bendahara.transaksi.index') }}" class="db-view-all">
                Lihat semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        {{-- Desktop Table --}}
        <div class="db-table-wrap desktop-view">
            <table class="db-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No Transaksi</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestTransaksi as $trx)
                    <tr>
                        <td>
                            <span class="db-date-chip">
                                {{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}
                            </span>
                        </td>
                        <td>
                            <code class="db-code">{{ $trx->no_transaksi }}</code>
                        </td>
                        <td>{{ $trx->anggota ?? '—' }}</td>
                        <td>
                            <span class="db-badge">{{ $trx->label }}</span>
                        </td>
                        <td class="text-right db-amount">
                            Rp {{ number_format($trx->jumlah) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="db-empty">
                            <i class="bi bi-inbox"></i>
                            Tidak ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="mobile-view db-mobile-list">
            @forelse($latestTransaksi as $trx)
            <div class="db-trx-card">
                <div class="db-trx-top">
                    <span class="db-date-chip">
                        {{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}
                    </span>
                    <span class="db-badge">{{ $trx->label }}</span>
                </div>
                <div class="db-trx-mid">
                    <div>
                        <span class="db-trx-label">No Transaksi</span>
                        <code class="db-code">{{ $trx->no_transaksi }}</code>
                    </div>
                    <div>
                        <span class="db-trx-label">Anggota</span>
                        <span>{{ $trx->anggota ?? '—' }}</span>
                    </div>
                </div>
                <div class="db-trx-amount">Rp {{ number_format($trx->jumlah) }}</div>
            </div>
            @empty
            <div class="db-empty">
                <i class="bi bi-inbox"></i> Tidak ada transaksi
            </div>
            @endforelse
        </div>

    </div>

</div>

<style>
/* ── RESET & SCOPE ── */

.db-wrapper {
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

/* ── PAGE HEADER ── */
.db-header {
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

.db-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.db-header-icon {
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

.db-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
    margin: 0;
    letter-spacing: -0.01em;
}

.db-subtitle {
    font-size: 0.8rem;
    color: var(--muted);
    margin: 0.2rem 0 0;
}

.db-date-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.875rem;
    font-size: 0.8rem;
    color: var(--muted);
    white-space: nowrap;
}

.db-date-badge i { color: var(--acc); }

/* ── STATS GRID ── */
.db-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}

.db-stat-card {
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

.db-stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}

.db-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(139,92,246,.12);
}

/* Purple */
.db-stat-purple { border-color: var(--acc-bdr); }
.db-stat-purple::before { background: var(--acc); }
.db-stat-purple .db-stat-icon { color: var(--acc); background: var(--acc-dim); border-color: var(--acc-bdr); }
.db-stat-purple .db-stat-badge { color: var(--acc); background: var(--acc-dim); border-color: var(--acc-bdr); }
.db-stat-purple:hover { border-color: var(--acc); }

/* Blue / Indigo */
.db-stat-blue { border-color: var(--blue-bdr); }
.db-stat-blue::before { background: var(--blue); }
.db-stat-blue .db-stat-icon { color: var(--blue); background: var(--blue-dim); border-color: var(--blue-bdr); }
.db-stat-blue .db-stat-badge { color: var(--blue); background: var(--blue-dim); border-color: var(--blue-bdr); }
.db-stat-blue:hover { border-color: var(--blue); }

/* Amber */
.db-stat-amber { border-color: var(--amber-bdr); }
.db-stat-amber::before { background: var(--amber); }
.db-stat-amber .db-stat-icon { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.db-stat-amber .db-stat-badge { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.db-stat-amber:hover { border-color: var(--amber); }

/* Teal */
.db-stat-teal { border-color: var(--teal-bdr); }
.db-stat-teal::before { background: var(--teal); }
.db-stat-teal .db-stat-icon { color: var(--teal); background: var(--teal-dim); border-color: var(--teal-bdr); }
.db-stat-teal .db-stat-badge { color: var(--teal); background: var(--teal-dim); border-color: var(--teal-bdr); }
.db-stat-teal:hover { border-color: var(--teal); }

.db-stat-body { flex: 1; min-width: 0; }

.db-stat-label {
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--muted);
    margin: 0 0 0.3rem;
}

.db-stat-value {
    font-size: 1.4rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
    margin: 0 0 0.5rem;
    line-height: 1.1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.db-stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.68rem;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 20px;
    border: 1px solid;
}

.db-stat-icon {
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

/* ── CARDS ── */
.db-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}

.db-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
}

.db-card-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: rgba(46,26,110,.9);
}

.db-card-title i {
    color: var(--acc);
    font-size: 1rem;
}

.db-card-body {
    padding: 1.25rem;
}

.db-view-all {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--acc);
    text-decoration: none;
    transition: gap .15s;
}

.db-view-all:hover { gap: .6rem; color: var(--acc); }

/* ── CHARTS LAYOUT ── */
.db-charts-row {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 1rem;
}

.db-donut-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}

.db-donut-wrap canvas {
    max-height: 190px;
    max-width: 190px;
}

.db-legend {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.db-legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.78rem;
    color: var(--muted);
}

.db-legend-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
}

.db-legend-label { flex: 1; }

.db-legend-val {
    font-weight: 600;
    color: var(--text);
}

/* ── TABLE ── */
.db-table-wrap { overflow-x: auto; }

.db-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.84rem;
}

.db-table thead tr {
    border-bottom: 1px solid var(--border2);
}

.db-table th {
    padding: 0.75rem 1.25rem;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: var(--muted);
    text-align: left;
    background: var(--surface2);
}

.db-table td {
    padding: 0.8rem 1.25rem;
    border-bottom: 1px solid var(--border);
    color: var(--text);
    vertical-align: middle;
}

.db-table tbody tr:last-child td { border-bottom: none; }

.db-table tbody tr {
    transition: background .15s;
}

.db-table tbody tr:hover td {
    background: rgba(139,92,246,.04);
}

.text-right { text-align: right !important; }

.db-amount {
    font-weight: 700;
    color: var(--acc);
    font-variant-numeric: tabular-nums;
}

.db-date-chip {
    background: var(--surface2);
    border: 1px solid var(--border2);
    border-radius: 6px;
    padding: 3px 8px;
    font-size: 0.76rem;
    color: var(--muted);
    white-space: nowrap;
}

.db-code {
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: 4px;
    padding: 2px 7px;
    font-size: 0.76rem;
    font-family: 'Courier New', monospace;
    color: var(--acc);
}

.db-badge {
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
}

.db-empty {
    text-align: center;
    padding: 2.5rem;
    color: var(--muted);
    font-size: 0.875rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.db-empty i { font-size: 2rem; opacity: .35; }

/* ── MOBILE CARDS ── */
.db-mobile-list {
    padding: 0.875rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.db-trx-card {
    background: var(--surface2);
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.875rem;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}

.db-trx-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.db-trx-mid {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    font-size: 0.83rem;
    color: var(--text);
}

.db-trx-label {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--muted);
    display: block;
    margin-bottom: 2px;
}

.db-trx-amount {
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--acc);
    border-top: 1px solid var(--border);
    padding-top: 0.5rem;
}

/* ── RESPONSIVE ── */
.mobile-view { display: none; }

@media (max-width: 1199px) {
    .db-stats-grid { grid-template-columns: repeat(2, 1fr); }
    .db-charts-row { grid-template-columns: 1fr; }
}

@media (max-width: 767px) {
    .db-wrapper {
        padding: 5rem 0.75rem 2rem;
        gap: 0.875rem;
    }
    .db-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }
    .db-date-badge { align-self: flex-start; }
    .db-stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
    .db-stat-value { font-size: 1.15rem; }
    .desktop-view { display: none; }
    .mobile-view { display: block; }
}

@media print {
    .db-wrapper { background: white; color: #000; padding: 1rem; }
}
</style>

{{-- ════════════════════════════════
     SCRIPTS
════════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Date display ── */
    const d = new Date();
    document.getElementById('currentDate').textContent =
        d.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });

    const transaksiData = @json($transaksiPerBulan);
    const jenisData     = @json($jenisTransaksi);

    const accColor  = '#22c55e';
    const blueColor = '#60a5fa';
    const gridColor = 'rgba(255,255,255,0.08)';
    const textColor = 'rgba(255,255,255,0.50)';

    /* ── Line Chart ── */
    new Chart(document.getElementById('chartTransaksi'), {
        type: 'line',
        data: {
            labels: Object.keys(transaksiData),
            datasets: [{
                label: 'Total Transaksi',
                data: Object.values(transaksiData),
                borderColor: accColor,
                backgroundColor: 'rgba(34,197,94,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: accColor,
                pointBorderColor: '#1e3d5c',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e3d5c',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    titleColor: '#fff',
                    bodyColor: 'rgba(255,255,255,0.7)',
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                x: {
                    grid: { color: gridColor },
                    ticks: { color: textColor, font: { size: 11 } }
                },
                y: {
                    grid: { color: gridColor },
                    ticks: { color: textColor, font: { size: 11 } },
                    beginAtZero: true
                }
            }
        }
    });

    /* ── Doughnut Chart ── */
	const donutColors = ['#86efac','#93c5fd','#fcd34d','#5eead4','#d8b4fe','#fca5a5','#fdba74'];
    const jenisLabels = Object.keys(jenisData);
    const jenisValues = Object.values(jenisData);
    const total       = jenisValues.reduce((a, b) => a + b, 0);

    new Chart(document.getElementById('chartJenis'), {
        type: 'doughnut',
        data: {
            labels: jenisLabels,
            datasets: [{
                data: jenisValues,
                backgroundColor: donutColors.slice(0, jenisLabels.length),
                borderColor: '#1e3d5c',
                borderWidth: 1,
                hoverBorderWidth: 4
            }]
        },
        options: {
            responsive: true,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e3d5c',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 0.3,
                    titleColor: '#fff',
                    bodyColor: 'rgba(255,255,255,0.7)',
                    padding: 12,
                    cornerRadius: 8
                }
            }
        }
    });

    /* ── Custom Legend ── */
    const legendEl = document.getElementById('chartJenisLegend');
    jenisLabels.forEach((label, i) => {
        const pct = total > 0 ? ((jenisValues[i] / total) * 100).toFixed(1) : 0;
        legendEl.innerHTML += `
            <div class="db-legend-item">
                <span class="db-legend-dot" style="background:${donutColors[i]}"></span>
                <span class="db-legend-label">${label}</span>
                <span class="db-legend-val">${pct}%</span>
            </div>`;
    });

});
</script>

</div>{{-- /.db-wrapper --}}
</div>{{-- /.col-lg-9 --}}
</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

@endsection
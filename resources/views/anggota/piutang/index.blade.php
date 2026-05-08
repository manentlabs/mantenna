@extends('layouts.app')
@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
    $warnaUtama = $pengaturan->warna_layout ?? '#7c3aed';

    // Mapping icon & warna per key jenis piutang
    $icons  = ['pinjaman'=>'cash-coin', 'jasa'=>'percent', 'simpanan'=>'piggy-bank-fill', 'lainnya'=>'archive'];
    $colors = [
        'pinjaman' => '#3b82f6', // biru
        'jasa'     => '#f59e0b', // kuning
        'simpanan' => '#10b981', // hijau
        'lainnya'  => '#6b7280', // abu
    ];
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
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Manajemen Piutang</h1>
                        <p class="ck-subtitle">Pencatatan piutang anggota koperasi</p>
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

            {{-- ════════════════ STATS GRID (dinamis) ════════════════ --}}
            <div class="ck-stats-grid ck-stats-grid-auto">
                @foreach($jenisPiutang as $kolom)
                @php
                    $key   = str_replace('piutang_', '', $kolom);
                    $label = ucwords(str_replace('_', ' ', $key));
                    $val   = $saldo[$kolom] ?? 0;
                    $icon  = $icons[$key]  ?? 'receipt';
                    $bg    = $colors[$key] ?? '#6b7280';
                @endphp
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: {{ $bg }};">
                        <i class="bi bi-{{ $icon }}"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($val, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Piutang {{ $label }}</div>
                    </div>
                </div>
                @endforeach

                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #3b82f6;">
                        <i class="bi bi-archive"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalSaldoAwal ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Saldo Awal</div>
                    </div>
                </div>

                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #ef4444;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($totalPiutang ?? 0, 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Total Piutang</div>
                    </div>
                </div>
            </div>

            {{-- Jika nantinya ingin menambahkan filter & riwayat, bisa ditambahkan di sini --}}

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
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}
@media (min-width: 768px) {
    .ck-stats-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (min-width: 1200px) {
    .ck-stats-grid-auto {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-stats-grid { grid-template-columns: 1fr; }
}
</style>
@endsection
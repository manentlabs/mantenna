{{-- resources/views/anggota/kontribusi/index.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $pengaturan  = \App\Models\Pengaturan::first();
    $warnaUtama = $pengaturan->warna_layout ?? '#7c3aed';

    $kontribusiMenus = [
        ['label' => 'Jasa Simpanan Sukarela',              'slug' => 'jasa-simpanan-sukarela'],
        ['label' => 'Kontribusi Jasa Pinjaman',            'slug' => 'kontribusi-jasa-pinjaman'],
        ['label' => 'Kontribusi Anggota Unit Perdagangan', 'slug' => 'kontribusi-anggota-unit-perdagangan'],
        ['label' => 'Pembayaran SHU Anggota',              'slug' => 'pembayaran-shu-anggota'],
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
        <div class="col-lg-3 col-md-4 mb-4">
            @include('layouts.menu-anggota')
        </div>

        <div class="col-lg-9 col-md-8">
            <div class="ck-wrapper">

                {{-- ════════════════ PAGE HEADER ════════════════ --}}
                <div class="ck-header">
                    <div class="ck-header-left">
                        <div class="ck-header-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <h1 class="ck-title">Kontribusi Saya</h1>
                            <p class="ck-subtitle">{{ $anggota->nama }}</p>
                        </div>
                    </div>
                </div>

                {{-- Warning akun tidak ditemukan --}}
                @if($akunTidakDitemukan)
                <div class="ck-alert-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Akun kontribusi untuk <strong>{{ $label }}</strong> belum tersedia di database.
                </div>
                @endif

                {{-- ════════════════ RINGKASAN SEMUA JENIS ════════════════ --}}
                <div class="ck-stats-grid">
                    @foreach ($ringkasan as $s => $item)
                    <a href="{{ route('anggota.kontribusi.index', ['jenis' => $s]) }}"
                       class="ck-stat-card {{ $slug === $s ? 'ck-stat-card--active' : '' }}"
                       style="{{ $slug === $s ? 'border: 2px solid ' . $warnaUtama . ';' : '' }}">
                        <div class="ck-stat-icon" style="background: {{ $slug === $s ? $warnaUtama : '#e2e8f0' }}">
                            <i class="bi bi-cash-coin" style="color: {{ $slug === $s ? 'white' : '#64748b' }}"></i>
                        </div>
                        <div class="ck-stat-details">
                            <div class="ck-stat-value">Rp {{ number_format($item['total'], 0, ',', '.') }}</div>
                            <div class="ck-stat-label">{{ $item['label'] }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>

                {{-- ════════════════ TOTAL KESELURUHAN ════════════════ --}}
                <div class="ck-total-card">
                    <div class="ck-total-left">
                        <i class="bi bi-wallet2"></i>
                        <span>Total Semua Kontribusi</span>
                    </div>
                    <div class="ck-total-right">
                        Rp {{ number_format($totalSemua, 0, ',', '.') }}
                    </div>
                </div>

                {{-- ════════════════ TABEL RIWAYAT JENIS AKTIF ════════════════ --}}
                <div class="ck-card">
                    <div class="ck-card-header" style="justify-content: space-between;">
                        <span class="ck-card-title">
                            <i class="bi bi-table"></i> Riwayat {{ $label }}
                        </span>
                        <span class="ck-badge-total">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="ck-table-wrap">
                        <table class="ck-table">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="13%">Tanggal</th>
                                    <th>Keterangan</th>
                                    <th width="14%" class="text-center">No. Transaksi</th>
                                    <th width="18%" class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transaksi as $i => $trx)
                                <tr class="data-row">
                                    <td class="text-center">
                                        <span class="ck-row-number">{{ $i + 1 }}</span>
                                    </td>
                                    <td class="text-center small">
                                        {{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}
                                    </td>
                                    <td>{{ $trx->keterangan ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="ck-badge-trx">{{ $trx->no_transaksi ?? '-' }}</span>
                                    </td>
                                    <td class="text-end fw-semibold text-success">
                                        Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr class="ck-empty-state">
                                    <td colspan="5">
                                        <i class="bi bi-inbox"></i> Belum ada transaksi untuk {{ $label }}.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($transaksi->count() > 0)
                            <tfoot>
                                <tr class="ck-total-row">
                                    <td colspan="4" class="fw-bold">TOTAL</td>
                                    <td class="text-end fw-bold">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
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

/* ALERT WARNING */
.ck-alert-warning {
    background: #fef3c7; color: #92400e; border-left: 4px solid #f59e0b;
    padding: 0.75rem 1rem; border-radius: var(--radius-sm);
    display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem;
}

/* STATS GRID – ringkasan kontribusi */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}
@media (min-width: 992px) {
    .ck-stats-grid {
        grid-template-columns: repeat(4, 1fr);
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
    transition: all 0.2s ease;
    text-decoration: none;
    border: 2px solid transparent;
}
.ck-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(139,92,246,.1);
    text-decoration: none;
}
.ck-stat-card--active {
    border-color: var(--acc) !important;
}
.ck-stat-icon {
    width: 44px; height: 44px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; flex-shrink: 0;
}
.ck-stat-details {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.ck-stat-value {
    font-size: 0.9rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
    line-height: 1.2;
}
.ck-stat-label {
    font-size: 0.7rem;
    color: var(--muted);
    margin-top: 0.2rem;
    white-space: normal;
    line-height: 1.3;
}

/* TOTAL CARD */
.ck-total-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: box-shadow 0.2s;
}
.ck-total-left {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    color: var(--text);
    font-size: 1rem;
}
.ck-total-left i {
    font-size: 1.25rem;
    color: var(--acc);
}
.ck-total-right {
    font-size: 1.25rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
}

/* CARD & TABEL */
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
.ck-badge-total {
    background: #dcfce7; color: #166534;
    font-size: 0.75rem; padding: 0.3rem 0.75rem;
    border-radius: 20px; font-weight: 700;
}
.ck-badge-trx {
    background: #f1f5f9; color: #64748b;
    font-size: 0.7rem; padding: 0.2rem 0.6rem;
    border-radius: 6px; font-weight: 600;
}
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
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-table tbody tr:hover {
    background: var(--surface2);
}
.ck-row-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px; height: 28px;
    background: var(--surface2);
    border-radius: 6px;
    font-weight: 600;
    color: var(--muted);
    font-size: 0.75rem;
}
.ck-empty-state {
    text-align: center; padding: 2rem; color: var(--muted);
}
.ck-empty-state i { font-size: 2.5rem; margin-bottom: 0.5rem; display: block; }

tfoot .ck-total-row td {
    background: var(--surface2);
    border-top: 2px solid var(--border2);
    font-weight: 700;
    padding: 0.6rem 0.75rem;
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-stats-grid { grid-template-columns: repeat(2, 1fr); }
    .ck-total-card { flex-direction: column; gap: 0.75rem; text-align: center; }
}
@media (max-width: 575px) {
    .ck-stats-grid { grid-template-columns: 1fr; }
}
</style>

@endsection
@extends('layouts.app')
@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
    $tRencana   = $data['tahunRencanaBefore'];
    $tRealisasi = $data['tahunRealisasi'];
    $tNext      = $data['tahunRencanaNext'];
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
                        <i class="bi bi-bar-chart-line-fill"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Rencana & Realisasi Anggaran</h1>
                        <p class="ck-subtitle">
                            Rencana {{ $tRencana }} &nbsp;|&nbsp; Realisasi {{ $tRealisasi }} &nbsp;|&nbsp; Rencana {{ $tNext }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Alert --}}
            @if(session('success'))
            <div class="ck-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            @if(session('error'))
            <div class="ck-alert-error">
                <i class="bi bi-x-circle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- ════════════════ STATS GRID ════════════════ --}}
            <div class="ck-stats-grid">
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #7c3aed;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($data['pendapatan']['totalRencanaBefore'], 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Rencana Pendapatan {{ $tRencana }}</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #10b981;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value">Rp {{ number_format($data['pendapatan']['totalRealisasi'], 0, ',', '.') }}</div>
                        <div class="ck-stat-label">Realisasi Pendapatan {{ $tRealisasi }}</div>
                    </div>
                </div>
                <div class="ck-stat-card">
                    <div class="ck-stat-icon" style="background: #f59e0b;">
                        <i class="bi bi-calculator"></i>
                    </div>
                    <div>
                        <div class="ck-stat-value {{ $data['shuRealisasi'] < 0 ? 'text-danger' : '' }}">
                            Rp {{ number_format($data['shuRealisasi'], 0, ',', '.') }}
                        </div>
                        <div class="ck-stat-label">SHU Realisasi {{ $tRealisasi }}</div>
                    </div>
                </div>
            </div>

            {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
            <div class="ck-card">
                <button type="button" class="ck-card-header ck-toggle-btn" onclick="toggleFilterExport()">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders"></i>
                        Filter & Export Data
                    </span>
                    <i class="bi bi-chevron-down" id="filterToggleIcon"></i>
                </button>

                <div id="filterExportContent" style="display: none;">
                    <div class="ck-filter-body">
                        {{-- Filter --}}
                        <div class="ck-filter-section">
                            <p class="ck-section-label">
                                <i class="bi bi-funnel-fill"></i> Filter Data
                            </p>
                            <form id="filterForm" method="GET" action="{{ route('bendahara.rencana-anggaran.index') }}">
                                <div class="ck-filter-grid" style="grid-template-columns: 1fr;">
                                    <div class="ck-filter-item">
                                        <label class="ck-label">Tahun Realisasi</label>
                                        <select name="tahun" class="ck-select" onchange="this.form.submit()">
                                            @foreach($daftarTahun as $t)
                                                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="ck-filter-actions">
                                    <button type="submit" class="ck-btn-filter">
                                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('bendahara.rencana-anggaran.index') }}" class="ck-btn-reset">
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

            {{-- ════════════════ TABEL LAPORAN ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="justify-content: space-between;">
                    <span class="ck-card-title">
                        <i class="bi bi-table"></i> Pendapatan dan Beban Operasional
                    </span>
                    <button class="ck-btn-primary" data-bs-toggle="modal" data-bs-target="#modalInput">
                        <i class="bi bi-pencil-square"></i> Input Rencana
                    </button>
                </div>
                <div class="ck-table-wrap">
                    <table class="ck-table">
                        <colgroup>
                            <col style="width: 3%">
                            <col style="width: 3%">
                            <col style="width: 25%">
                            <col style="width: 3%">
                            <col style="width: 14%">
                            <col style="width: 3%">
                            <col style="width: 14%">
                            <col style="width: 3%">
                            <col style="width: 14%">
                            <col style="width: 10%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th></th><th>NO</th><th>Keterangan</th><th></th>
                                <th class="text-end">Rencana {{ $tRencana }}</th><th></th>
                                <th class="text-end">Realisasi {{ $tRealisasi }}</th><th></th>
                                <th class="text-end">Rencana {{ $tNext }}</th>
                                <th class="text-center">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- A. PENDAPATAN --}}
                            <tr class="ck-section-row">
                                <td class="ck-section-letter">A.</td>
                                <td colspan="9" class="ck-section-title">PENDAPATAN</td>
                            </tr>
                            @foreach($data['pendapatan']['items'] as $i => $item)
                            <tr>
                                <td></td>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td class="ck-rp-symbol">Rp</td>
                                <td class="text-end">{{ $item['rencanaBefore'] > 0 ? number_format($item['rencanaBefore'], 0, ',', '.') : '-' }}</td>
                                <td class="ck-rp-symbol">Rp</td>
                                <td class="text-end">{{ $item['realisasi'] > 0 ? number_format($item['realisasi'], 0, ',', '.') : '-' }}</td>
                                <td class="ck-rp-symbol">Rp</td>
                                <td class="text-end">{{ $item['rencanaNext'] > 0 ? number_format($item['rencanaNext'], 0, ',', '.') : '-' }}</td>
                                <td class="text-center {{ $item['persentase'] < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($item['persentase'], 2, ',', '.') }}%
                                </td>
                            </tr>
                            @endforeach
                            <tr class="ck-subtotal-row">
                                <td colspan="3" class="text-end fw-bold">Jumlah</td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['pendapatan']['totalRencanaBefore'], 0, ',', '.') }}</td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['pendapatan']['totalRealisasi'], 0, ',', '.') }}</td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['pendapatan']['totalRencanaNext'], 0, ',', '.') }}</td>
                                <td class="text-center fw-bold {{ ($data['pendapatan']['totalRencanaNext'] - $data['pendapatan']['totalRealisasi']) < 0 ? 'text-danger' : 'text-success' }}">
                                    @php
                                        $pctP = $data['pendapatan']['totalRealisasi'] != 0
                                            ? round((($data['pendapatan']['totalRencanaNext'] - $data['pendapatan']['totalRealisasi']) / abs($data['pendapatan']['totalRealisasi'])) * 100, 2)
                                            : 0;
                                    @endphp
                                    {{ number_format($pctP, 2, ',', '.') }}%
                                </td>
                            </tr>

                            <tr class="ck-spacer-row"><td colspan="10"></td></tr>

                            {{-- B. BIAYA --}}
                            <tr class="ck-section-row">
                                <td class="ck-section-letter">B.</td>
                                <td colspan="9" class="ck-section-title">BIAYA</td>
                            </tr>
                            @foreach($data['beban']['items'] as $i => $item)
                            <tr>
                                <td></td>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td class="ck-rp-symbol">Rp</td>
                                <td class="text-end">{{ $item['rencanaBefore'] > 0 ? number_format($item['rencanaBefore'], 0, ',', '.') : '-' }}</td>
                                <td class="ck-rp-symbol">Rp</td>
                                <td class="text-end">{{ $item['realisasi'] > 0 ? number_format($item['realisasi'], 0, ',', '.') : '-' }}</td>
                                <td class="ck-rp-symbol">Rp</td>
                                <td class="text-end">{{ $item['rencanaNext'] > 0 ? number_format($item['rencanaNext'], 0, ',', '.') : '-' }}</td>
                                <td class="text-center {{ $item['persentase'] < 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($item['persentase'], 2, ',', '.') }}%
                                </td>
                            </tr>
                            @endforeach
                            <tr class="ck-subtotal-row">
                                <td colspan="3" class="text-end fw-bold">Jumlah</td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['beban']['totalRencanaBefore'], 0, ',', '.') }}</td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['beban']['totalRealisasi'], 0, ',', '.') }}</td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold">{{ number_format($data['beban']['totalRencanaNext'], 0, ',', '.') }}</td>
                                <td class="text-center fw-bold {{ ($data['beban']['totalRencanaNext'] - $data['beban']['totalRealisasi']) > 0 ? 'text-danger' : 'text-success' }}">
                                    @php
                                        $pctB = $data['beban']['totalRealisasi'] != 0
                                            ? round((($data['beban']['totalRencanaNext'] - $data['beban']['totalRealisasi']) / abs($data['beban']['totalRealisasi'])) * 100, 2)
                                            : 0;
                                    @endphp
                                    {{ number_format($pctB, 2, ',', '.') }}%
                                </td>
                            </tr>

                            <tr class="ck-spacer-row"><td colspan="10"></td></tr>

                            {{-- C. SHU --}}
                            <tr class="ck-shu-row">
                                <td class="ck-section-letter fw-bold">C.</td>
                                <td colspan="2" class="fw-bold">SISA HASIL USAHA (SHU)</td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold {{ $data['shuRencanaBefore'] < 0 ? 'text-danger' : '' }}">
                                    {{ number_format($data['shuRencanaBefore'], 0, ',', '.') }}
                                </td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold {{ $data['shuRealisasi'] < 0 ? 'text-danger' : '' }}">
                                    {{ number_format($data['shuRealisasi'], 0, ',', '.') }}
                                </td>
                                <td class="ck-rp-symbol fw-bold">Rp</td>
                                <td class="text-end fw-bold {{ $data['shuRencanaNext'] < 0 ? 'text-danger' : '' }}">
                                    {{ number_format($data['shuRencanaNext'], 0, ',', '.') }}
                                </td>
                                <td class="text-center fw-bold {{ $data['shuPersentase'] < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($data['shuPersentase'], 2, ',', '.') }}%
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>{{-- /.col-lg-9 --}}
</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

{{-- MODAL INPUT RENCANA ANGGARAN --}}
<div class="modal fade" id="modalInput" tabindex="-1" aria-labelledby="modalInputLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content ck-modal-content">

            {{-- Header (di luar form, langsung child of modal-content) --}}
            <div class="modal-header ck-modal-header">
                <div class="ck-modal-title">
                    <div class="ck-modal-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h5 id="modalInputLabel">Input Rencana Anggaran</h5>
                        <p id="subtitleTahun">Tahun {{ $tNext }}</p>
                    </div>
                </div>
                <button type="button" class="ck-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- Body (langsung child of modal-content) --}}
            <div class="modal-body ck-modal-body">
                <form id="formRencana" method="POST" action="{{ route('bendahara.rencana-anggaran.store') }}">
                    @csrf
                    <input type="hidden" name="tahun" id="inputTahunRencana" value="{{ $tNext }}">

                    {{-- Navigator Tahun --}}
                    <div class="mb-4">
                        <label class="ck-label mb-2">Input untuk Tahun</label>
                        <div class="ck-tahun-nav">
                            <button type="button" class="ck-nav-btn" onclick="changeTahunInput(-1)" aria-label="Tahun sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <span class="ck-tahun-display" id="tahunDisplay">{{ $tNext }}</span>
                            <button type="button" class="ck-nav-btn" onclick="changeTahunInput(1)" aria-label="Tahun berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    {{-- A. PENDAPATAN --}}
                    <div class="ck-input-section mb-4">
                        <h6 class="ck-input-section-title">
                            <span class="ck-dot ck-dot-green"></span> A. Pendapatan
                        </h6>
                        <div class="ck-input-grid mt-3">
                            @foreach($akunPendapatan as $akun)
                            @php
                                $keyNext   = $akun->id . '_' . $tNext;
                                $keyBefore = $akun->id . '_' . $tRencana;
                                $valNext   = $rencanaExisting[$keyNext]->jumlah   ?? '';
                                $valBefore = $rencanaExisting[$keyBefore]->jumlah ?? '';
                            @endphp
                            <div class="ck-input-item">
                                <label class="ck-label" for="akun_p_{{ $akun->id }}">{{ $akun->nama_akun }}</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon">Rp</span>
                                    <input id="akun_p_{{ $akun->id }}"
                                           type="text"
                                           name="rencana[{{ $akun->id }}]"
                                           class="ck-input rencana-input"
                                           placeholder="0"
                                           autocomplete="off"
                                           data-val-next="{{ $valNext }}"
                                           data-val-before="{{ $valBefore }}"
                                           value="{{ $valNext ? number_format((float)$valNext, 2, ',', '.') : '' }}"
                                           oninput="formatRupiah(this)"
                                           onblur="formatRupiahBlur(this)">
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- B. BIAYA --}}
                    <div class="ck-input-section">
                        <h6 class="ck-input-section-title">
                            <span class="ck-dot ck-dot-red"></span> B. Biaya
                        </h6>
                        <div class="ck-input-grid mt-3">
                            @foreach($akunBeban as $akun)
                            @php
                                $keyNext   = $akun->id . '_' . $tNext;
                                $keyBefore = $akun->id . '_' . $tRencana;
                                $valNext   = $rencanaExisting[$keyNext]->jumlah   ?? '';
                                $valBefore = $rencanaExisting[$keyBefore]->jumlah ?? '';
                            @endphp
                            <div class="ck-input-item">
                                <label class="ck-label" for="akun_b_{{ $akun->id }}">{{ $akun->nama_akun }}</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon">Rp</span>
                                    <input id="akun_b_{{ $akun->id }}"
                                           type="text"
                                           name="rencana[{{ $akun->id }}]"
                                           class="ck-input rencana-input"
                                           placeholder="0"
                                           autocomplete="off"
                                           data-val-next="{{ $valNext }}"
                                           data-val-before="{{ $valBefore }}"
                                           value="{{ $valNext ? number_format((float)$valNext, 2, ',', '.') : '' }}"
                                           oninput="formatRupiah(this)"
                                           onblur="formatRupiahBlur(this)">
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                </form>
            </div>{{-- /.modal-body --}}

            {{-- Footer (di luar form, langsung child of modal-content, pakai button[form=...]) --}}
            <div class="modal-footer ck-modal-footer">
                <button type="button" class="ck-btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formRencana" class="ck-btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan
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
    --mono:     'Courier New', monospace;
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
.ck-alert-success, .ck-alert-error {
    padding: 0.75rem 1rem;
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
}
.ck-alert-success { background: #dcfce7; color: #166534; border-left: 4px solid #16a34a; }
.ck-alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; }

/* STATS GRID */
.ck-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}
.ck-stat-card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border2);
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ck-stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(139,92,246,.1); }
.ck-stat-icon {
    width: 56px; height: 56px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; color: white; flex-shrink: 0;
}
.ck-stat-value { font-size: 1.1rem; font-weight: 700; color: rgba(46,26,110,.95); line-height: 1.3; }
.ck-stat-label { font-size: 0.75rem; color: var(--muted); margin-top: 0.25rem; }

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
.ck-select {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s;
}
.ck-select:focus { border-color: var(--acc); outline: none; }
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
.ck-table tbody td {
    padding: 0.6rem 0.75rem;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.ck-rp-symbol { color: var(--muted); font-size: 0.7rem; text-align: center; white-space: nowrap; }
.ck-section-row td { background: #eef2ff; padding: 0.5rem 0.75rem; }
.ck-section-letter { font-weight: 700; color: var(--acc); font-size: 0.9rem; }
.ck-section-title { font-weight: 700; color: var(--text); }
.ck-subtotal-row td { background: var(--surface2); border-top: 1.5px solid var(--border2); }
.ck-shu-row td { background: #fef9c3; border-top: 2px solid #fbbf24; }
.ck-spacer-row td { height: 10px; border: none; background: transparent; }

/* BUTTON PRIMARY */
.ck-btn-primary {
    background: var(--acc); color: white; border: none;
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 0.5rem;
    cursor: pointer; transition: all 0.2s;
}
.ck-btn-primary:hover { background: #6d28d9; transform: translateY(-1px); }
.ck-btn-secondary {
    background: var(--surface2); color: var(--muted); border: 1px solid var(--border2);
    padding: 0.5rem 1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.8rem; cursor: pointer;
}
.ck-btn-secondary:hover { background: #e9e5f5; }

/* ── MODAL ─────────────────────────────────────────── */
.modal-backdrop { background: rgba(0,0,0,.55) !important; }
.modal-backdrop.show { opacity: 1 !important; }

/* Biarkan Bootstrap yang pegang tinggi & scroll lewat modal-dialog-scrollable */
.ck-modal-content {
    border: none !important;
    border-radius: var(--radius) !important;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
}

/* Header */
.ck-modal-header {
    padding: 1.1rem 1.4rem !important;
    background: var(--surface2) !important;
    border-bottom: 1px solid var(--border2) !important;
    align-items: center;
}
.ck-modal-title {
    display: flex;
    align-items: center;
    gap: .9rem;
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
    width: 30px; height: 30px;
    border: none;
    background: var(--acc-dim);
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    color: var(--muted);
    font-size: 1rem;
    transition: .2s;
    flex-shrink: 0;
    margin-left: auto;
}
.ck-modal-close:hover { background: var(--acc-bdr); color: var(--acc); }

/* Body — scroll dihandle Bootstrap, kita cukup set padding & gap */
.ck-modal-body {
    padding: 1.4rem !important;
    display: flex;
    flex-direction: column;
    gap: 0;
    background: var(--surface);
}

/* Footer */
.ck-modal-footer {
    padding: .9rem 1.4rem !important;
    background: var(--surface2) !important;
    border-top: 1px solid var(--border2) !important;
    justify-content: flex-end;
    gap: .75rem;
}

/* Section title */
.ck-input-section-title {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-size: .85rem;
    font-weight: 700;
    color: var(--text);
    margin: 0;
    padding-bottom: .5rem;
    border-bottom: 1px solid var(--border);
}
.ck-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; display: inline-block; }
.ck-dot-green { background: #10b981; }
.ck-dot-red   { background: #ef4444; }

/* Input grid */
.ck-input-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .875rem;
}
.ck-input-item { display: flex; flex-direction: column; gap: .35rem; }
.ck-input-group {
    display: flex;
    align-items: center;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    overflow: hidden;
    background: #fff;
    transition: border-color .2s, box-shadow .2s;
}
.ck-input-group:focus-within {
    border-color: var(--acc);
    box-shadow: 0 0 0 3px var(--acc-dim);
}
.ck-input-addon {
    padding: 0 .65rem;
    background: var(--surface2);
    color: var(--muted);
    font-size: .75rem;
    line-height: 2.3rem;
    border-right: 1px solid var(--border2);
    flex-shrink: 0;
}
.ck-input-group .ck-input {
    border: none;
    flex: 1;
    min-width: 0;
    background: #fff;
    padding: .48rem .65rem;
    font-size: .83rem;
    color: var(--text);
    outline: none;
}
.ck-input-group .ck-input::placeholder { color: #ccc; }

/* Tahun navigator */
.ck-tahun-nav {
    display: inline-flex;
    align-items: center;
    gap: .875rem;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: .3rem .875rem;
    background: var(--surface);
}
.ck-tahun-display {
    font-size: .95rem;
    font-weight: 700;
    color: var(--acc);
    min-width: 52px;
    text-align: center;
}
.ck-nav-btn {
    width: 28px; height: 28px;
    border: none;
    background: var(--acc-dim);
    color: var(--acc);
    border-radius: 6px;
    cursor: pointer;
    display: inline-flex; align-items: center; justify-content: center;
    transition: .2s;
}
.ck-nav-btn:hover { background: var(--acc); color: #fff; }

/* Responsive */
@media (max-width: 767px) {
    .ck-input-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .ck-input-grid { grid-template-columns: 1fr; }
    .ck-modal-body { padding: 1rem !important; }
}

</style>

<script>
function toggleFilterExport() {
    const content = document.getElementById('filterExportContent');
    const icon = document.getElementById('filterToggleIcon');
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

function exportData(type) {
    const form = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    params.append('export', type);
    window.location.href = '{{ route("bendahara.rencana-anggaran.export") }}?' + params.toString();
}

function formatRupiah(el) {
    let raw = el.value.replace(/\./g, '').replace(',', '.');
    raw = raw.replace(/[^\d.]/g, '');
    const parts = raw.split('.');
    let intPart = parts[0] || '';
    let decPart = parts[1] !== undefined ? parts[1].substring(0, 2) : null;
    intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    el.value = decPart !== null ? intPart + ',' + decPart : intPart;
    el.dataset.rawValue = (parts[0] || '0') + (decPart !== null ? '.' + decPart : '');
}
function formatRupiahBlur(el) {
    let raw = el.value.replace(/\./g, '').replace(',', '.');
    raw = raw.replace(/[^\d.]/g, '');
    if (!raw || raw === '0') { el.value = ''; el.dataset.rawValue = ''; return; }
    const num = parseFloat(raw);
    if (isNaN(num)) { el.value = ''; return; }
    const parts = num.toFixed(2).split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    el.value = parts[0] + ',' + parts[1];
    el.dataset.rawValue = num.toFixed(2);
}

document.getElementById('formRencana').addEventListener('submit', function () {
    document.querySelectorAll('.rencana-input').forEach(el => {
        const raw = el.dataset.rawValue || el.value.replace(/\./g, '').replace(',', '.');
        el.value = raw || '';
    });
});

function changeTahunInput(delta) {
    const inp = document.getElementById('inputTahunRencana');
    const display = document.getElementById('tahunDisplay');
    const subtitle = document.getElementById('subtitleTahun');
    const tNext = {{ $tNext }};
    const tBefore = {{ $tRencana }};
    let tahun = parseInt(inp.value) + delta;
    if (tahun < tBefore) tahun = tBefore;
    if (tahun > tNext) tahun = tNext;
    inp.value = tahun;
    display.textContent = tahun;
    subtitle.textContent = 'Tahun ' + tahun;
    document.querySelectorAll('.rencana-input').forEach(el => {
        const raw = tahun === tNext ? (el.dataset.valNext || '') : (el.dataset.valBefore || '');
        if (raw) {
            const n = parseFloat(raw);
            if (!isNaN(n)) {
                const p = n.toFixed(2).split('.');
                p[0] = p[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                el.value = p[0] + ',' + p[1];
                el.dataset.rawValue = n.toFixed(2);
            } else { el.value = ''; el.dataset.rawValue = ''; }
        } else { el.value = ''; el.dataset.rawValue = ''; }
    });
}

document.getElementById('modalInput').addEventListener('shown.bs.modal', function () {
    document.querySelectorAll('.rencana-input').forEach(el => {
        if (el.value) formatRupiahBlur(el);
    });
});

if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>
@endsection
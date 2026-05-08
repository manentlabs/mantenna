@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp
@extends('layouts.app')
@section('content')
@php
    $buildFlatRows = function (array $grups, bool $abs = false): array {
        $flat = [];
        foreach ($grups as $kode => $group) {
            $rows = [];
            $no   = 1;
            foreach ($group['rows'] as $row) {
                if (!empty($row['is_parent'])) {
                    $rows[] = [
                        'type'  => 'parent',
                        'nama'  => $row['nama_akun'],
                        'kode'  => $row['kode_akun'],
                        'depth' => $row['depth'] ?? 0,
                    ];
                } else {
                    $valBerjalan   = $row['total']     ?? 0;
                    $valSebelumnya = $row['total_awal'] ?? 0;
                    if ($valBerjalan == 0 && $valSebelumnya == 0) continue;
                    $rows[] = [
                        'type'       => 'row',
                        'no'         => $no++,
                        'nama'       => $row['nama_akun'],
                        'kode'       => $row['kode_akun'],
                        'depth'      => $row['depth'] ?? 0,
                        'berjalan'   => $abs ? abs($valBerjalan)   : $valBerjalan,
                        'sebelumnya' => $abs ? abs($valSebelumnya) : $valSebelumnya,
                    ];
                }
            }
            $cleaned = [];
            foreach ($rows as $i => $r) {
                if ($r['type'] === 'parent') {
                    $hasChild = false;
                    for ($j = $i + 1; $j < count($rows); $j++) {
                        if ($rows[$j]['type'] === 'row' && ($rows[$j]['depth'] ?? 0) > ($r['depth'] ?? 0)) { $hasChild = true; break; }
                        if ($rows[$j]['type'] === 'parent' && ($rows[$j]['depth'] ?? 0) <= ($r['depth'] ?? 0)) break;
                    }
                    if (!$hasChild) continue;
                }
                $cleaned[] = $r;
            }
            if (empty($cleaned) && ($group['total'] ?? 0) == 0 && ($group['total_awal'] ?? 0) == 0) continue;
            $flat[] = ['type' => 'group', 'label' => $group['label']];
            $flat   = array_merge($flat, $cleaned);
            $flat[] = [
                'type'       => 'subtotal',
                'label'      => $group['jumlah'],
                'berjalan'   => $abs ? abs($group['total'] ?? 0)      : ($group['total'] ?? 0),
                'sebelumnya' => $abs ? abs($group['total_awal'] ?? 0) : ($group['total_awal'] ?? 0),
            ];
        }
        return $flat;
    };

    $dataAktiva = $buildFlatRows($berjalan['aset'], false);
    $dataPasiva = $buildFlatRows($berjalan['kewajiban'], true);
    $dataPasiva = array_merge($dataPasiva, $buildFlatRows($berjalan['grupModal'], true));
    $dataPasiva[] = [
        'type'       => 'row',
        'no'         => '',
        'nama'       => 'SHU',
        'kode'       => 'SHU',
        'depth'      => 0,
        'berjalan'   => $berjalan['shu'],
        'sebelumnya' => $berjalan['shuAwal'],
    ];
    $dataPasiva[] = [
        'type'       => 'subtotal',
        'label'      => 'Total Kekayaan Bersih',
        'berjalan'   => $berjalan['totalEkuitas'],
        'sebelumnya' => $berjalan['totalEkuitasAwal'],
    ];
    $maxRows  = max(count($dataAktiva), count($dataPasiva));
    $fmt      = fn($val) => $val < 0
        ? ['text' => '(' . number_format(abs($val), 0, ',', '.') . ')', 'minus' => true]
        : ['text' => number_format($val, 0, ',', '.'), 'minus' => false];
    $isBalance = round($berjalan['totalAset'], 2) == round($berjalan['totalKewajibanModal'], 2);
@endphp

{{-- ── GLOBAL RESET (sama dengan halaman transaksi) ── --}}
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
    <div class="nc-wrapper">

        {{-- ════════════════ PAGE HEADER ════════════════ --}}
        <div class="nc-header">
            <div class="nc-header-left">
                <div class="nc-header-icon">
                    <i class="bi bi-journal-richtext"></i>
                </div>
                <div>
                    <h1 class="nc-title">Neraca</h1>
                    <p class="nc-subtitle">Per {{ $labelBerjalan }}</p>
                </div>
            </div>
        </div>

        {{-- ════════════════ STATS CARDS ════════════════ --}}
        <div class="nc-stats-grid">

            <div class="nc-stat-card nc-stat-blue">
                <div class="nc-stat-body">
                    <p class="nc-stat-label">Total Aktiva</p>
                    <h2 class="nc-stat-value">Rp {{ number_format($berjalan['totalAset'], 0, ',', '.') }}</h2>
                    <span class="nc-stat-badge">
                        <i class="bi bi-building"></i> Aset
                    </span>
                </div>
                <div class="nc-stat-icon">
                    <i class="bi bi-building"></i>
                </div>
            </div>

            <div class="nc-stat-card nc-stat-red">
                <div class="nc-stat-body">
                    <p class="nc-stat-label">Total Kewajiban</p>
                    <h2 class="nc-stat-value">Rp {{ number_format(abs($berjalan['totalKewajiban']), 0, ',', '.') }}</h2>
                    <span class="nc-stat-badge">
                        <i class="bi bi-arrow-down-circle"></i> Liabilitas
                    </span>
                </div>
                <div class="nc-stat-icon">
                    <i class="bi bi-arrow-down-circle"></i>
                </div>
            </div>

            <div class="nc-stat-card nc-stat-green">
                <div class="nc-stat-body">
                    <p class="nc-stat-label">Total Ekuitas</p>
                    <h2 class="nc-stat-value">Rp {{ number_format($berjalan['totalEkuitas'], 0, ',', '.') }}</h2>
                    <span class="nc-stat-badge">
                        <i class="bi bi-piggy-bank"></i> Modal
                    </span>
                </div>
                <div class="nc-stat-icon">
                    <i class="bi bi-piggy-bank"></i>
                </div>
            </div>

            <div class="nc-stat-card {{ $isBalance ? 'nc-stat-teal' : 'nc-stat-amber' }}">
                <div class="nc-stat-body">
                    <p class="nc-stat-label">Status Neraca</p>
                    <h2 class="nc-stat-value">{{ $isBalance ? 'Balance' : 'Tidak Balance' }}</h2>
                    <span class="nc-stat-badge">
                        <i class="bi bi-{{ $isBalance ? 'check2-circle' : 'exclamation-triangle' }}"></i>
                        {{ $isBalance ? 'Seimbang' : 'Periksa data' }}
                    </span>
                </div>
                <div class="nc-stat-icon">
                    <i class="bi bi-{{ $isBalance ? 'check2-circle' : 'exclamation-triangle' }}"></i>
                </div>
            </div>

        </div>

        {{-- ════════════════ FILTER & EXPORT ════════════════ --}}
        <div class="nc-card">
            <button type="button" class="nc-card-header nc-toggle-btn" onclick="toggleFilter()">
                <span class="nc-card-title">
                    <i class="bi bi-sliders"></i>
                    Filter & Export Data
                </span>
                <i class="bi bi-chevron-down" id="filterIcon"></i>
            </button>

            <div id="filterBody" style="display:none;">
                <div class="nc-filter-body">

                    {{-- Filter --}}
                    <div class="nc-filter-section">
                        <p class="nc-section-label">
                            <i class="bi bi-funnel-fill"></i> Filter Periode
                        </p>
                        <form id="filterForm" method="GET" action="{{ route('bendahara.neraca.index') }}">
                            <div class="nc-filter-grid">
                                <div class="nc-filter-item">
                                    <label class="nc-label">Dari Tanggal</label>
                                    <input type="date" name="dari" class="nc-input" value="{{ $dari }}">
                                </div>
                                <div class="nc-filter-item">
                                    <label class="nc-label">Sampai Tanggal</label>
                                    <input type="date" name="sampai" class="nc-input" value="{{ $sampai }}">
                                </div>
                            </div>
                            <div class="nc-filter-actions">
                                <button type="submit" class="nc-btn-filter">
                                    <i class="bi bi-funnel-fill"></i> Terapkan Filter
                                </button>
                                <a href="{{ route('bendahara.neraca.index') }}" class="nc-btn-reset">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>

                    {{-- Export --}}
                    <div class="nc-export-section">
                        <p class="nc-section-label">
                            <i class="bi bi-download"></i> Export Data
                        </p>
                        <div class="nc-export-btns">
                            <button onclick="exportData('excel')" class="nc-btn-excel">
                                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                            </button>
                            <button onclick="exportData('pdf')" class="nc-btn-pdf">
                                <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                            </button>
                        </div>
                        <p class="nc-export-note">
                            <i class="bi bi-info-circle"></i>
                            Export akan menggunakan filter aktif
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- ════════════════ NERACA KOMPARATIF ════════════════ --}}
        <div class="nc-card">
            <div class="nc-card-header">
                <span class="nc-card-title">
                    <i class="bi bi-layout-split"></i>
                    Neraca Komparatif
                </span>
            </div>

            {{-- ── DESKTOP ── --}}
            <div class="nc-desktop-view">
                <div class="nc-table-wrap">
                    <table class="nc-table">
                        <colgroup>
                            <col class="c-no">
                            <col class="c-uraian">
                            <col class="c-nominal">
                            <col class="c-nominal">
                            <col class="c-divider">
                            <col class="c-no">
                            <col class="c-uraian">
                            <col class="c-nominal">
                            <col class="c-nominal">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>AKTIVA / URAIAN</th>
                                <th class="text-center">{{ $labelBerjalan }}</th>
                                <th class="text-center">{{ $labelSebelumnya }}</th>
                                <th class="c-divider-th"></th>
                                <th class="text-center">No</th>
                                <th>PASIVA / URAIAN</th>
                                <th class="text-center">{{ $labelBerjalan }}</th>
                                <th class="text-center">{{ $labelSebelumnya }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 0; $i < $maxRows; $i++)
                                @php
                                    $a     = $dataAktiva[$i] ?? null;
                                    $p     = $dataPasiva[$i] ?? null;
                                    $aType = $a['type'] ?? null;
                                    $pType = $p['type'] ?? null;

                                    if     ($aType === 'group'    || $pType === 'group')    $rowClass = 'nc-row-group';
                                    elseif ($aType === 'subtotal' || $pType === 'subtotal') $rowClass = 'nc-row-subtotal';
                                    elseif ($aType === 'parent'   || $pType === 'parent')   $rowClass = 'nc-row-parent';
                                    else                                                     $rowClass = 'nc-row-data';

                                    $isSHU_p = ($pType === 'row' && ($p['kode'] ?? '') === 'SHU');
                                @endphp
                                <tr class="{{ $rowClass }}{{ $isSHU_p ? ' nc-row-shu' : '' }}">

                                    {{-- AKTIVA --}}
                                    <td class="text-center">
                                        @if ($aType === 'row' && ($a['no'] ?? '') !== '')
                                            <span class="nc-row-no">{{ $a['no'] }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($aType === 'group')
                                            <strong class="nc-group-label">{{ $a['label'] }}</strong>
                                        @elseif ($aType === 'parent')
                                            <span class="nc-indent depth-{{ $a['depth'] ?? 0 }} nc-text-parent">
                                                <i class="bi bi-chevron-right nc-chevron"></i>{{ $a['nama'] }}
                                            </span>
                                        @elseif ($aType === 'row')
                                            <span class="nc-indent depth-{{ $a['depth'] ?? 0 }}">{{ $a['nama'] }}</span>
                                        @elseif ($aType === 'subtotal')
                                            <strong class="nc-indent nc-subtotal-label">{{ $a['label'] }}</strong>
                                        @endif
                                    </td>
                                    @if ($aType === 'row' || $aType === 'subtotal')
                                        @php $v1 = $fmt($a['berjalan'] ?? 0); $v2 = $fmt($a['sebelumnya'] ?? 0); @endphp
                                        <td class="text-end nc-amount{{ $v1['minus'] ? ' nc-minus' : '' }}">{{ $v1['text'] }}</td>
                                        <td class="text-end nc-amount nc-prev{{ $v2['minus'] ? ' nc-minus' : '' }}">{{ $v2['text'] }}</td>
                                    @else
                                        <td></td><td></td>
                                    @endif

                                    <td class="nc-divider-col"></td>

                                    {{-- PASIVA --}}
                                    <td class="text-center">
                                        @if ($pType === 'row' && ($p['no'] ?? '') !== '')
                                            <span class="nc-row-no">{{ $p['no'] }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($pType === 'group')
                                            <strong class="nc-group-label">{{ $p['label'] }}</strong>
                                        @elseif ($pType === 'parent')
                                            <span class="nc-indent depth-{{ $p['depth'] ?? 0 }} nc-text-parent">
                                                <i class="bi bi-chevron-right nc-chevron"></i>{{ $p['nama'] }}
                                            </span>
                                        @elseif ($pType === 'row')
                                            <span class="nc-indent depth-{{ $p['depth'] ?? 0 }}{{ $isSHU_p ? ' nc-shu-label' : '' }}">{{ $p['nama'] }}</span>
                                        @elseif ($pType === 'subtotal')
                                            <strong class="nc-indent nc-subtotal-label">{{ $p['label'] }}</strong>
                                        @endif
                                    </td>
                                    @if ($pType === 'row' || $pType === 'subtotal')
                                        @php $v1 = $fmt($p['berjalan'] ?? 0); $v2 = $fmt($p['sebelumnya'] ?? 0); @endphp
                                        <td class="text-end nc-amount{{ $v1['minus'] ? ' nc-minus' : '' }}">{{ $v1['text'] }}</td>
                                        <td class="text-end nc-amount nc-prev{{ $v2['minus'] ? ' nc-minus' : '' }}">{{ $v2['text'] }}</td>
                                    @else
                                        <td></td><td></td>
                                    @endif
                                </tr>
                            @endfor

                            {{-- TOTAL ROW --}}
                            <tr class="nc-row-total">
                                <td colspan="2" class="text-center">TOTAL AKTIVA</td>
                                <td class="text-end">{{ number_format($berjalan['totalAset'], 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($berjalan['totalAsetAwal'], 0, ',', '.') }}</td>
                                <td class="nc-divider-col"></td>
                                <td colspan="2" class="text-center">TOTAL PASIVA</td>
                                <td class="text-end">{{ number_format($berjalan['totalKewajibanModal'], 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($berjalan['totalKewajibanModalAwal'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ── MOBILE ── --}}
            <div class="nc-mobile-view">

                {{-- AKTIVA --}}
                <div class="nc-mob-section">
                    <div class="nc-mob-section-header">
                        <i class="bi bi-wallet2"></i>
                        <span>Aktiva</span>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="nc-mob-table">
                            <colgroup><col class="nm-no"><col class="nm-desc"><col class="nm-val"><col class="nm-val2"></colgroup>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th class="nm-desc-th">Uraian</th>
                                    <th>{{ $labelBerjalan }}</th>
                                    <th>{{ $labelSebelumnya }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataAktiva as $row)
                                    @php $v1 = $fmt($row['berjalan'] ?? 0); $v2 = $fmt($row['sebelumnya'] ?? 0); @endphp
                                    @if ($row['type'] === 'group')
                                        <tr class="nm-row-group"><td></td><td colspan="3"><strong class="nc-group-label">{{ $row['label'] }}</strong></td></tr>
                                    @elseif ($row['type'] === 'parent')
                                        <tr class="nm-row-parent"><td></td><td colspan="3"><span class="nc-indent depth-{{ $row['depth'] ?? 0 }} nc-text-parent"><i class="bi bi-chevron-right nc-chevron"></i>{{ $row['nama'] }}</span></td></tr>
                                    @elseif ($row['type'] === 'row')
                                        <tr class="nm-row-data">
                                            <td class="nm-no-td">{{ $row['no'] }}</td>
                                            <td><span class="nc-indent depth-{{ $row['depth'] ?? 0 }}">{{ $row['nama'] }}</span></td>
                                            <td class="nm-val-td{{ $v1['minus'] ? ' nc-minus' : '' }}">{{ $v1['text'] }}</td>
                                            <td class="nm-val-td nc-prev{{ $v2['minus'] ? ' nc-minus' : '' }}">{{ $v2['text'] }}</td>
                                        </tr>
                                    @elseif ($row['type'] === 'subtotal')
                                        <tr class="nm-row-subtotal">
                                            <td></td>
                                            <td><strong class="nc-subtotal-label">{{ $row['label'] }}</strong></td>
                                            <td class="nm-val-td nc-amount">{{ number_format($row['berjalan'] ?? 0, 0, ',', '.') }}</td>
                                            <td class="nm-val-td nc-amount nc-prev">{{ number_format($row['sebelumnya'] ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                                <tr class="nm-row-total">
                                    <td colspan="2" class="text-center fw-bold">TOTAL AKTIVA</td>
                                    <td class="nm-val-td">{{ number_format($berjalan['totalAset'], 0, ',', '.') }}</td>
                                    <td class="nm-val-td">{{ number_format($berjalan['totalAsetAwal'], 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PASIVA --}}
                <div class="nc-mob-section">
                    <div class="nc-mob-section-header">
                        <i class="bi bi-bank"></i>
                        <span>Pasiva</span>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="nc-mob-table">
                            <colgroup><col class="nm-no"><col class="nm-desc"><col class="nm-val"><col class="nm-val2"></colgroup>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th class="nm-desc-th">Uraian</th>
                                    <th>{{ $labelBerjalan }}</th>
                                    <th>{{ $labelSebelumnya }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataPasiva as $row)
                                    @php
                                        $v1    = $fmt($row['berjalan'] ?? 0);
                                        $v2    = $fmt($row['sebelumnya'] ?? 0);
                                        $isSHU = ($row['type'] === 'row' && ($row['kode'] ?? '') === 'SHU');
                                    @endphp
                                    @if ($row['type'] === 'group')
                                        <tr class="nm-row-group"><td></td><td colspan="3"><strong class="nc-group-label">{{ $row['label'] }}</strong></td></tr>
                                    @elseif ($row['type'] === 'parent')
                                        <tr class="nm-row-parent"><td></td><td colspan="3"><span class="nc-indent depth-{{ $row['depth'] ?? 0 }} nc-text-parent"><i class="bi bi-chevron-right nc-chevron"></i>{{ $row['nama'] }}</span></td></tr>
                                    @elseif ($row['type'] === 'row')
                                        <tr class="nm-row-data{{ $isSHU ? ' nc-row-shu' : '' }}">
                                            <td class="nm-no-td">{{ $row['no'] }}</td>
                                            <td><span class="nc-indent depth-{{ $row['depth'] ?? 0 }}{{ $isSHU ? ' nc-shu-label' : '' }}">{{ $row['nama'] }}</span></td>
                                            <td class="nm-val-td{{ $v1['minus'] ? ' nc-minus' : '' }}">{{ $v1['text'] }}</td>
                                            <td class="nm-val-td nc-prev{{ $v2['minus'] ? ' nc-minus' : '' }}">{{ $v2['text'] }}</td>
                                        </tr>
                                    @elseif ($row['type'] === 'subtotal')
                                        <tr class="nm-row-subtotal">
                                            <td></td>
                                            <td><strong class="nc-subtotal-label">{{ $row['label'] }}</strong></td>
                                            <td class="nm-val-td nc-amount">{{ number_format($row['berjalan'] ?? 0, 0, ',', '.') }}</td>
                                            <td class="nm-val-td nc-amount nc-prev">{{ number_format($row['sebelumnya'] ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                                <tr class="nm-row-total">
                                    <td colspan="2" class="text-center fw-bold">TOTAL PASIVA</td>
                                    <td class="nm-val-td">{{ number_format($berjalan['totalKewajibanModal'], 0, ',', '.') }}</td>
                                    <td class="nm-val-td">{{ number_format($berjalan['totalKewajibanModalAwal'], 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>{{-- /.nc-mobile-view --}}
        </div>{{-- /.nc-card --}}

    </div>{{-- /.nc-wrapper --}}
    </div>{{-- /.col-lg-9 --}}

</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ══════════════════════════════════════════════
   NC-WRAPPER  –  selaras dengan .trx-wrapper
══════════════════════════════════════════════ */
.nc-wrapper {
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

    --green:    #16a34a;
    --green-dim:rgba(22,163,74,.12);
    --green-bdr:rgba(22,163,74,.25);

    --red:      #dc2626;
    --red-dim:  rgba(220,38,38,.12);
    --red-bdr:  rgba(220,38,38,.25);

    --bg-group:   rgba(139,92,246,.06);
    --bg-parent:  rgba(139,92,246,.03);
    --bg-sub:     rgba(139,92,246,.09);
    --bg-shu:     rgba(217,119,6,.07);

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

/* ── PAGE HEADER ── */
.nc-header {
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
.nc-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.nc-header-icon {
    width: 48px; height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: var(--acc); flex-shrink: 0;
}
.nc-title {
    font-size: 1.15rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0; letter-spacing: -0.01em;
}
.nc-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

/* ── STATS GRID ── */
.nc-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}
.nc-stat-card {
    border-radius: var(--radius);
    border: 1px solid var(--border);
    background: var(--surface);
    padding: 1.25rem 1.25rem 1rem;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1rem; position: relative; overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.nc-stat-card::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}
.nc-stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(139,92,246,.12); }

.nc-stat-blue  { border-color: var(--blue-bdr); }
.nc-stat-blue::before { background: var(--blue); }
.nc-stat-blue .nc-stat-icon  { color: var(--blue);  background: var(--blue-dim);  border-color: var(--blue-bdr); }
.nc-stat-blue .nc-stat-badge { color: var(--blue);  background: var(--blue-dim);  border-color: var(--blue-bdr); }
.nc-stat-blue:hover { border-color: var(--blue); }

.nc-stat-red   { border-color: var(--red-bdr); }
.nc-stat-red::before { background: var(--red); }
.nc-stat-red .nc-stat-icon  { color: var(--red);   background: var(--red-dim);   border-color: var(--red-bdr); }
.nc-stat-red .nc-stat-badge { color: var(--red);   background: var(--red-dim);   border-color: var(--red-bdr); }
.nc-stat-red:hover { border-color: var(--red); }

.nc-stat-green { border-color: var(--green-bdr); }
.nc-stat-green::before { background: var(--green); }
.nc-stat-green .nc-stat-icon  { color: var(--green); background: var(--green-dim); border-color: var(--green-bdr); }
.nc-stat-green .nc-stat-badge { color: var(--green); background: var(--green-dim); border-color: var(--green-bdr); }
.nc-stat-green:hover { border-color: var(--green); }

.nc-stat-teal  { border-color: var(--teal-bdr); }
.nc-stat-teal::before { background: var(--teal); }
.nc-stat-teal .nc-stat-icon  { color: var(--teal);  background: var(--teal-dim);  border-color: var(--teal-bdr); }
.nc-stat-teal .nc-stat-badge { color: var(--teal);  background: var(--teal-dim);  border-color: var(--teal-bdr); }
.nc-stat-teal:hover { border-color: var(--teal); }

.nc-stat-amber { border-color: var(--amber-bdr); }
.nc-stat-amber::before { background: var(--amber); }
.nc-stat-amber .nc-stat-icon  { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.nc-stat-amber .nc-stat-badge { color: var(--amber); background: var(--amber-dim); border-color: var(--amber-bdr); }
.nc-stat-amber:hover { border-color: var(--amber); }

.nc-stat-body  { flex: 1; min-width: 0; }
.nc-stat-label {
    font-size: 0.72rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: 0.06em;
    color: var(--muted); margin: 0 0 0.3rem;
}
.nc-stat-value {
    font-size: 1.15rem; font-weight: 700;
    color: rgba(46,26,110,.95); margin: 0 0 0.5rem;
    line-height: 1.1; white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis;
}
.nc-stat-badge {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 0.68rem; font-weight: 600;
    padding: 3px 8px; border-radius: 20px; border: 1px solid;
}
.nc-stat-icon {
    width: 50px; height: 50px;
    border-radius: var(--radius-sm); border: 1px solid;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; flex-shrink: 0;
}

/* ── CARD SHELL ── */
.nc-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.nc-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
    width: 100%; text-align: left; cursor: default;
}
button.nc-card-header { border: none; cursor: pointer; transition: background .15s; }
button.nc-card-header:hover { background: rgba(139,92,246,.07); }
.nc-card-title {
    display: flex; align-items: center; gap: 0.5rem;
    font-size: 0.875rem; font-weight: 600;
    color: rgba(46,26,110,.9);
}
.nc-card-title i { color: var(--acc); font-size: 1rem; }

/* ── FILTER BODY ── */
.nc-filter-body {
    padding: 1.25rem; background: var(--surface2);
    display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem;
}
@media (max-width: 991px) { .nc-filter-body { grid-template-columns: 1fr; } }

.nc-filter-section, .nc-export-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 1.25rem;
}
.nc-section-label {
    display: flex; align-items: center; gap: 0.4rem;
    font-size: 0.72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.07em;
    color: var(--acc); margin: 0 0 1rem;
}
.nc-filter-grid {
    display: grid; grid-template-columns: repeat(2, 1fr);
    gap: 1rem; margin-bottom: 1.25rem;
}
.nc-label {
    display: block; font-size: 0.72rem; font-weight: 600;
    color: var(--muted); margin-bottom: 0.3rem;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.nc-input {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s; outline: none;
}
.nc-input:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
.nc-filter-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
.nc-btn-filter {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--acc); color: #fff; border: none;
    padding: 0.55rem 1.1rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.84rem; cursor: pointer; transition: all .2s;
}
.nc-btn-filter:hover { background: #6d28d9; transform: translateY(-1px); }
.nc-btn-reset {
    display: inline-flex; align-items: center; gap: 0.4rem;
    background: var(--surface2); color: var(--muted);
    border: 1px solid var(--border2); padding: 0.55rem 1.1rem;
    border-radius: var(--radius-sm); font-weight: 600;
    font-size: 0.84rem; text-decoration: none; transition: all .2s;
}
.nc-btn-reset:hover { color: var(--text); border-color: var(--acc-bdr); }
.nc-export-btns { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 0.875rem; }
.nc-btn-excel, .nc-btn-pdf {
    display: flex; align-items: center; justify-content: center;
    gap: 0.5rem; padding: 0.65rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.875rem; border: none;
    cursor: pointer; transition: all .2s;
}
.nc-btn-excel { background: rgba(22,163,74,.1); color: #16a34a; border: 1px solid rgba(22,163,74,.2); }
.nc-btn-excel:hover { background: #16a34a; color: #fff; }
.nc-btn-pdf { background: var(--acc-dim); color: var(--acc); border: 1px solid var(--acc-bdr); }
.nc-btn-pdf:hover { background: var(--acc); color: #fff; }
.nc-export-note { font-size: 0.7rem; color: var(--muted); display: flex; align-items: center; gap: 0.35rem; margin: 0; }

/* ── NERACA TABLE ── */
.nc-table-wrap { overflow-x: auto; }
.nc-table {
    width: 100%; border-collapse: collapse;
    font-size: 0.83rem; color: var(--text); table-layout: fixed;
}
.nc-table col.c-no      { width: 4%; }
.nc-table col.c-uraian  { width: 21%; }
.nc-table col.c-nominal { width: 12%; }
.nc-table col.c-divider { width: 2%; }

.nc-table thead tr { background: var(--acc); }
.nc-table thead th {
    padding: 0.65rem 0.75rem;
    font-size: 0.7rem; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase;
    color: #fff; border: 1px solid rgba(255,255,255,.15);
    white-space: normal;
}
.nc-table thead th.text-center { text-align: center; }
.nc-table thead th.c-divider-th { padding: 0; }

.nc-table tbody td {
    padding: 0.45rem 0.75rem;
    border-right: 1px solid var(--border);
    border-bottom: 1px solid rgba(139,92,246,.07);
    vertical-align: middle; line-height: 1.45;
}
.nc-table tbody td.text-end   { text-align: right; white-space: nowrap; font-family: var(--mono); }
.nc-table tbody td.text-center { text-align: center; }

/* Row types */
.nc-table .nc-row-group td    { background: var(--bg-group); }
.nc-group-label {
    font-size: 0.72rem; font-weight: 700;
    letter-spacing: 0.5px; color: rgba(46,26,110,.9);
    text-transform: uppercase;
}
.nc-table .nc-row-parent td   { background: var(--bg-parent); }
.nc-text-parent { font-weight: 600; color: rgba(46,26,110,.75); font-size: 0.82rem; }
.nc-chevron     { font-size: 0.62rem; margin-right: 0.25rem; opacity: 0.5; }
.nc-table .nc-row-subtotal td {
    border-top: 1px solid var(--border2);
    background: var(--bg-sub); font-weight: 600;
}
.nc-subtotal-label { color: rgba(46,26,110,.85); }
.nc-table .nc-row-data:hover td { background: rgba(139,92,246,.04); }
.nc-row-no { color: var(--muted); font-size: 0.72rem; }
.nc-table .nc-row-shu td { background: var(--bg-shu); font-weight: 700; }
.nc-shu-label { font-weight: 700; color: #92400e !important; }

.nc-table .nc-row-total td {
    background: var(--acc); color: #fff; font-weight: 700;
    font-size: 0.85rem; border-top: 2px solid rgba(46,26,110,.4);
    padding: 0.7rem 0.75rem;
}
.nc-table .nc-row-total .text-end { font-family: var(--mono); font-size: 0.875rem; }

/* Divider column */
.nc-divider-col {
    background: var(--surface2) !important;
    border-left: 1px solid var(--border2) !important;
    border-right: 1px solid var(--border2) !important;
    padding: 0 !important; width: 8px;
}
.nc-row-total .nc-divider-col { background: var(--acc) !important; border-color: rgba(46,26,110,.4) !important; }

/* Depth indents */
.nc-indent          { display: inline-block; color: var(--text); }
.nc-indent.depth-0  { padding-left: 0.3rem; }
.nc-indent.depth-1  { padding-left: 1.1rem; }
.nc-indent.depth-2  { padding-left: 2.0rem; }
.nc-indent.depth-3  { padding-left: 2.9rem; }
.nc-indent.depth-4  { padding-left: 3.8rem; }
.nc-indent.depth-5  { padding-left: 4.7rem; }

/* Amount styles */
.nc-amount { font-family: var(--mono); font-weight: 600; color: var(--acc); }
.nc-prev   { color: var(--muted) !important; }
.nc-minus  { color: var(--red) !important; }

/* ── MOBILE VIEW ── */
.nc-desktop-view { display: block; }
.nc-mobile-view  { display: none; }

.nc-mob-section { border-bottom: 1px solid var(--border); }
.nc-mob-section:last-child { border-bottom: none; }
.nc-mob-section-header {
    display: flex; align-items: center; gap: 0.5rem;
    padding: 0.6rem 1rem;
    background: var(--surface2);
    border-bottom: 2px solid var(--acc);
    color: var(--acc); font-size: 0.72rem; font-weight: 700;
    letter-spacing: 0.06em; text-transform: uppercase;
}
.nc-mob-table {
    width: 100%; border-collapse: collapse;
    font-size: 0.8rem; table-layout: fixed;
}
.nc-mob-table col.nm-no   { width: 7%; }
.nc-mob-table col.nm-desc { width: auto; }
.nc-mob-table col.nm-val  { width: 30%; }
.nc-mob-table col.nm-val2 { width: 30%; }
.nc-mob-table thead th {
    padding: 0.5rem 0.6rem;
    font-size: 0.68rem; font-weight: 700;
    text-transform: uppercase; background: var(--acc);
    color: #fff; border: 1px solid rgba(255,255,255,.15);
    text-align: center; white-space: normal;
}
.nc-mob-table thead th.nm-desc-th { text-align: left; }
.nc-mob-table tbody td {
    padding: 0.38rem 0.55rem;
    border-bottom: 1px solid rgba(139,92,246,.07);
    border-right: 1px solid var(--border);
    vertical-align: middle;
}
.nm-no-td  { text-align: center; color: var(--muted); font-size: 0.72rem; }
.nm-val-td { text-align: right; white-space: nowrap; font-family: var(--mono); font-size: 0.75rem; }
.nm-row-group td  { background: var(--bg-group); }
.nm-row-parent td { background: var(--bg-parent); }
.nm-row-subtotal td { background: var(--bg-sub); border-top: 1px solid var(--border2); font-weight: 600; }
.nm-row-total td {
    background: var(--acc); color: #fff;
    font-weight: 700; font-size: 0.8rem;
    border-top: 2px solid rgba(46,26,110,.4);
    padding: 0.6rem 0.55rem;
}
.nm-row-total .nm-val-td { font-family: var(--mono); color: #fff; }
.nm-desc-th { text-align: left !important; }

/* ── RESPONSIVE ── */
@media (max-width: 1199px) {
    .nc-stats-grid { grid-template-columns: repeat(2, 1fr); }
    .nc-filter-grid { grid-template-columns: 1fr; }
}
@media (max-width: 767px) {
    .nc-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .nc-stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
    .nc-stat-value { font-size: 0.95rem; }
    .nc-filter-body { grid-template-columns: 1fr; }
    .nc-filter-actions { flex-direction: column; }
    .nc-btn-filter, .nc-btn-reset { justify-content: center; }
    .nc-desktop-view { display: none !important; }
    .nc-mobile-view  { display: block !important; }
}
@media (max-width: 480px) {
    .nc-stats-grid { grid-template-columns: 1fr; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    window.toggleFilter = function () {
        const body = document.getElementById('filterBody');
        const icon = document.getElementById('filterIcon');
        const open = body.style.display === 'none';
        body.style.display = open ? 'block' : 'none';
        icon.classList.toggle('bi-chevron-down', !open);
        icon.classList.toggle('bi-chevron-up',   open);
    };
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});

function exportData(type) {
    const params = new URLSearchParams(new FormData(document.getElementById('filterForm')));
    params.append('export', type);
    if (type === 'pdf') {
        params.append('nomor',   '---');
        params.append('tanggal', new Date().toISOString().slice(0, 10));
    }
    window.location.href = `{{ route('bendahara.neraca.export') }}?${params.toString()}`;
}
</script>

@endsection
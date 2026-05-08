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
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Edit Saldo Awal</h1>
                        <p class="ck-subtitle">Mengubah saldo awal dan pajak akun</p>
                    </div>
                </div>
            </div>

            {{-- ════════════════ INFO AKUN CARD ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header" style="background: var(--acc); color: white;">
                    <span class="ck-card-title" style="color: white;">
                        <i class="bi bi-info-circle-fill"></i> Informasi Akun
                    </span>
                </div>
                <div class="ck-info-grid">
                    <div class="ck-info-item">
                        <span class="ck-info-label"><i class="bi bi-tag"></i> Kode Akun</span>
                        <span class="ck-info-value"><span class="ck-badge-kode">{{ $akun->kode_akun }}</span></span>
                    </div>
                    <div class="ck-info-item">
                        <span class="ck-info-label"><i class="bi bi-card-text"></i> Nama Akun</span>
                        <span class="ck-info-value fw-semibold">{{ $akun->nama_akun }}</span>
                    </div>
                    <div class="ck-info-item">
                        <span class="ck-info-label"><i class="bi bi-bookmark"></i> Tipe Akun</span>
                        <span class="ck-info-value">
                            @php $tipe = strtolower($akun->tipe_akun); @endphp
                            <span class="ck-badge
                                @if($tipe === 'aset') ck-badge-primary
                                @elseif($tipe === 'kewajiban') ck-badge-danger
                                @elseif($tipe === 'modal' || $tipe === 'ekuitas') ck-badge-success
                                @elseif($tipe === 'pendapatan') ck-badge-info
                                @else ck-badge-warning
                                @endif">
                                {{ ucfirst($akun->tipe_akun) }}
                            </span>
                        </span>
                    </div>
                    <div class="ck-info-item">
                        <span class="ck-info-label"><i class="bi bi-cash-stack"></i> Saldo Awal Saat Ini</span>
                        <span class="ck-info-value fw-bold {{ ($akun->saldo_awal ?? 0) < 0 ? 'text-danger' : 'text-success' }}">
                            {{ ($akun->saldo_awal ?? 0) < 0 ? '-' : '' }}Rp {{ number_format(abs($akun->saldo_awal ?? 0), 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="ck-info-item">
                        <span class="ck-info-label"><i class="bi bi-receipt"></i> Pajak Saat Ini</span>
                        <span class="ck-info-value">{{ number_format($akun->pajak ?? 0, 2, ',', '.') }}%</span>
                    </div>
                    @if(!empty($akun->keterangan))
                    <div class="ck-info-item ck-info-item-full">
                        <span class="ck-info-label"><i class="bi bi-chat-left-text"></i> Keterangan</span>
                        <span class="ck-info-value">{{ $akun->keterangan }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Error --}}
            @if ($errors->any())
            <div class="ck-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terjadi Kesalahan!</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- ════════════════ FORM CARD ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header">
                    <span class="ck-card-title">
                        <i class="bi bi-cash-coin"></i> Saldo Awal & Pajak
                    </span>
                </div>
                <div class="ck-form-container">
                    <form method="POST" action="{{ route('bendahara.akun-awal.update', $akun->id) }}" id="saldoForm">
                        @csrf
                        @method('PUT')

                        <div class="ck-form-grid">
                            <!-- Saldo Awal -->
                            <div class="ck-form-group">
                                <label for="saldo_awal_display" class="ck-label required">Saldo Awal</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-currency-exchange"></i></span>
                                    <span class="ck-input-addon">Rp</span>
                                    <input type="text" id="saldo_awal_display" class="ck-input"
                                           placeholder="0  (awali - untuk negatif)" autocomplete="off">
                                    <input type="hidden" name="saldo_awal" id="saldo_awal"
                                           value="{{ old('saldo_awal', $akun->saldo_awal) }}">
                                </div>
                                @error('saldo_awal')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                                <small class="ck-hint">Awali dengan <code>-</code> untuk nilai negatif</small>
                            </div>

                            <!-- Pajak -->
                            <div class="ck-form-group">
                                <label for="pajak" class="ck-label">Pajak</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-receipt"></i></span>
                                    <input type="number" name="pajak" id="pajak" class="ck-input"
                                           placeholder="0" value="{{ old('pajak', $akun->pajak) }}"
                                           min="0" max="100" step="0.01" autocomplete="off">
                                    <span class="ck-input-addon">%</span>
                                </div>
                                @error('pajak')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                                <small class="ck-hint">Persentase pajak (0–100). Kosongkan jika tidak ada</small>
                            </div>

                            <!-- Preview -->
                            <div class="ck-form-group full-width">
                                <div class="ck-preview">
                                    <i class="bi bi-eye"></i>
                                    <span>Preview: Saldo Awal</span>
                                    <span class="ck-preview-badge" id="preview-saldo-val">
                                        {{ ($akun->saldo_awal ?? 0) < 0 ? '-' : '' }}Rp {{ number_format(abs($akun->saldo_awal ?? 0), 0, ',', '.') }}
                                    </span>
                                    <span>| Pajak</span>
                                    <span class="ck-preview-badge" id="preview-pajak-val">
                                        {{ $akun->pajak ?? 0 }}%
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="ck-form-actions">
                            <a href="{{ route('bendahara.akun-awal.index') }}" class="ck-btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="ck-btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle"></i> Simpan
                            </button>
                        </div>
                    </form>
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
.ck-alert-error {
    padding: 0.75rem 1rem;
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
    border-left: 4px solid #ef4444;
    background: #fee2e2;
    color: #991b1b;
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

/* INFO GRID (dalam card) */
.ck-info-grid {
    padding: 1.25rem;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}
.ck-info-item-full { grid-column: 1 / -1; }
.ck-info-item { display: flex; flex-direction: column; gap: 0.25rem; }
.ck-info-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 0.3rem;
}
.ck-info-value { font-size: 0.9rem; color: var(--text); }
.ck-badge-kode {
    background: var(--surface2);
    padding: 0.2rem 0.4rem;
    border-radius: 6px;
    font-size: 0.8rem;
}
.ck-badge {
    padding: 0.2rem 0.5rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}
.ck-badge-primary { background: #e0e7ff; color: #3730a3; }
.ck-badge-danger  { background: #fee2e2; color: #991b1b; }
.ck-badge-success { background: #dcfce7; color: #166534; }
.ck-badge-info    { background: #e0f2fe; color: #075985; }
.ck-badge-warning { background: #fef9c3; color: #713f12; }
.text-success { color: #16a34a !important; }
.text-danger { color: #dc2626 !important; }

/* FORM CONTAINER */
.ck-form-container {
    padding: 1.5rem;
}
.ck-form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.25rem;
}
@media (max-width: 768px) {
    .ck-form-grid { grid-template-columns: 1fr; }
}
.ck-form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.ck-form-group.full-width { grid-column: 1 / -1; }

.ck-label {
    display: block; font-size: 0.72rem; font-weight: 600;
    color: var(--muted); margin-bottom: 0.2rem;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.ck-label.required::after {
    content: "*";
    color: #dc2626;
    margin-left: 0.25rem;
}

/* INPUT GROUP */
.ck-input-group {
    display: flex;
    align-items: stretch;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    overflow: hidden;
    transition: border-color .2s, box-shadow .2s;
}
.ck-input-group:focus-within {
    border-color: var(--acc);
    box-shadow: 0 0 0 3px var(--acc-dim);
}
.ck-input-addon {
    background: var(--surface2);
    padding: 0 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--acc);
    border-right: 1px solid var(--border2);
    font-size: 1rem;
}
.ck-input {
    width: 100%;
    border: none;
    padding: 0.6rem 0.75rem;
    font-size: 0.84rem;
    color: var(--text);
    background: var(--surface);
    outline: none;
}
.ck-input.is-invalid {
    outline: 2px solid #dc2626;
    outline-offset: -1px;
}
.ck-error-feedback {
    color: #dc2626;
    font-size: 0.7rem;
    margin-top: 0.2rem;
}
.ck-hint {
    font-size: 0.7rem;
    color: var(--muted);
    margin-top: 0.2rem;
}

/* PREVIEW */
.ck-preview {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 0.6rem 0.75rem;
    font-size: 0.84rem;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.ck-preview-badge {
    background: var(--surface);
    padding: 0.2rem 0.5rem;
    border-radius: 20px;
    font-weight: 600;
    color: var(--acc);
}

/* FORM ACTIONS */
.ck-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border);
}
.ck-btn-primary,
.ck-btn-secondary {
    padding: 0.6rem 1.2rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    font-size: 0.84rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
    border: none;
    text-decoration: none;
}
.ck-btn-primary {
    background: var(--acc);
    color: white;
}
.ck-btn-primary:hover {
    background: #6d28d9;
    transform: translateY(-1px);
}
.ck-btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}
.ck-btn-secondary {
    background: var(--surface2);
    color: var(--muted);
    border: 1px solid var(--border2);
}
.ck-btn-secondary:hover {
    background: #e9e5f5;
    color: var(--text);
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-form-container { padding: 1rem; }
    .ck-form-actions { justify-content: stretch; }
    .ck-btn-primary, .ck-btn-secondary { flex: 1; justify-content: center; }
    .ck-info-grid { grid-template-columns: 1fr; }
}
</style>

<script>
/**
 * Format angka ke Rupiah dengan titik ribuan, support negatif
 */
function formatRupiah(raw) {
    if (raw === '' || raw === null || raw === undefined) return '';
    const isNeg = raw.toString().startsWith('-');
    let parts = raw.toString().replace('-', '').split('.');
    let intPart = parts[0].replace(/\D/g, '');
    let decPart = parts[1] !== undefined ? parts[1] : null;
    intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const formatted = decPart !== null ? intPart + ',' + decPart : intPart;
    return (isNeg && intPart !== '' ? '-' : '') + formatted;
}

function parseRupiah(display) {
    return display.replace(/\./g, '').replace(',', '.');
}

function initFormatter(displayId, hiddenId, previewId) {
    const displayEl = document.getElementById(displayId);
    const hiddenEl = document.getElementById(hiddenId);
    const previewEl = document.getElementById(previewId);
    if (!displayEl || !hiddenEl) return;

    if (hiddenEl.value !== '') {
        displayEl.value = formatRupiah(hiddenEl.value);
    }

    displayEl.addEventListener('keydown', function (e) {
        const allowed = ['Backspace','Delete','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Tab','Home','End'];
        const isDigit = /^\d$/.test(e.key);
        const isComma = e.key === ',';
        const isMinus = e.key === '-';
        const hasComa = this.value.includes(',');
        const hasMinus = this.value.startsWith('-');

        if (!isDigit && !isComma && !isMinus && !allowed.includes(e.key)) {
            e.preventDefault();
        }
        if (isComma && hasComa) e.preventDefault();
        if (isMinus && (hasMinus || this.selectionStart !== 0)) e.preventDefault();
    });

    displayEl.addEventListener('input', function () {
        const cursorPos = this.selectionStart;
        const oldLen = this.value.length;

        const isNeg = this.value.startsWith('-');
        let raw = this.value.replace(/^-/, '').replace(/[^\d,]/g, '');
        let [intRaw, decRaw] = raw.split(',');
        intRaw = intRaw || '';

        let intFormatted = intRaw.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        let newVal = decRaw !== undefined ? intFormatted + ',' + decRaw : intFormatted;
        newVal = (isNeg ? '-' : '') + newVal;

        this.value = newVal;

        const diff = newVal.length - oldLen;
        const newPos = Math.max(0, cursorPos + diff);
        this.setSelectionRange(newPos, newPos);

        const numericVal = parseRupiah(newVal);
        hiddenEl.value = (numericVal !== '' && numericVal !== '-') ? numericVal : '';

        if (previewEl) {
            const num = parseFloat(numericVal);
            if (isNaN(num)) {
                previewEl.textContent = 'Rp 0';
                previewEl.className = 'ck-preview-badge';
            } else {
                const abs = Math.abs(num).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
                previewEl.textContent = (num < 0 ? '-' : '') + 'Rp ' + abs;
                previewEl.className = 'ck-preview-badge';
            }
        }
    });
}

initFormatter('saldo_awal_display', 'saldo_awal', 'preview-saldo-val');

const pajakEl = document.getElementById('pajak');
const previewPajak = document.getElementById('preview-pajak-val');
if (pajakEl && previewPajak) {
    pajakEl.addEventListener('input', function () {
        const val = parseFloat(this.value);
        previewPajak.textContent = (isNaN(val) ? '0' : val) + '%';
    });
}

document.getElementById('saldoForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
});
</script>
@endsection
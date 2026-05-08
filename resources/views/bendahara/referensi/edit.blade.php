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
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Edit Kode Referensi</h1>
                        <p class="ck-subtitle">Perbarui data kode referensi transaksi</p>
                    </div>
                </div>
            </div>

            {{-- Flash error --}}
            @if ($errors->any())
            <div class="ck-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terjadi Kesalahan</strong>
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
                        <i class="bi bi-info-circle"></i> Informasi Referensi
                    </span>
                </div>
                <div class="ck-form-container">
                    <form method="POST" action="{{ route('bendahara.referensi.update', $referensi->id) }}" id="referensiForm">
                        @csrf
                        @method('PUT')

                        {{-- FORM GRID --}}
                        <div class="ck-form-grid">
                            <!-- Kode -->
                            <div class="ck-form-group">
                                <label for="kode" class="ck-label required">Kode</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="kode" id="kode"
                                           class="ck-input @error('kode') is-invalid @enderror"
                                           placeholder="Contoh: 1a"
                                           value="{{ old('kode', $referensi->kode) }}" required>
                                </div>
                                @error('kode')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Uraian Transaksi -->
                            <div class="ck-form-group full-width">
                                <label for="uraian_transaksi" class="ck-label required">Uraian Transaksi</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-card-text"></i></span>
                                    <input type="text" name="uraian_transaksi" id="uraian_transaksi"
                                           class="ck-input @error('uraian_transaksi') is-invalid @enderror"
                                           placeholder="Contoh: Menerima simpanan, kas"
                                           value="{{ old('uraian_transaksi', $referensi->uraian_transaksi) }}" required>
                                </div>
                                @error('uraian_transaksi')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Akun Debet -->
                            <div class="ck-form-group">
                                <label for="select_akun_debet" class="ck-label">Akun Debet</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-arrow-down-circle"></i></span>
                                    <select name="akun_debet_id" id="select_akun_debet"
                                            class="ck-input select2-akun @error('akun_debet_id') is-invalid @enderror">
                                        <option value="">— Pilih Akun Debet —</option>
                                        @foreach ($akun as $a)
                                            <option value="{{ $a->id }}"
                                                    data-nama="{{ $a->nama_akun }}"
                                                    {{ old('akun_debet_id', $referensi->akun_debet_id) == $a->id ? 'selected' : '' }}>
                                                {{ $a->kode_akun }} - {{ $a->nama_akun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="akun_debet" id="akun_debet"
                                       value="{{ old('akun_debet', $referensi->akun_debet) }}">
                                @error('akun_debet_id')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                                <small class="ck-hint">
                                    <i class="bi bi-info-circle"></i> Akun yang di-debet saat transaksi ini terjadi
                                </small>
                            </div>

                            <!-- Akun Kredit -->
                            <div class="ck-form-group">
                                <label for="select_akun_kredit" class="ck-label">Akun Kredit</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-arrow-up-circle"></i></span>
                                    <select name="akun_kredit_id" id="select_akun_kredit"
                                            class="ck-input select2-akun @error('akun_kredit_id') is-invalid @enderror">
                                        <option value="">— Pilih Akun Kredit —</option>
                                        @foreach ($akun as $a)
                                            <option value="{{ $a->id }}"
                                                    data-nama="{{ $a->nama_akun }}"
                                                    {{ old('akun_kredit_id', $referensi->akun_kredit_id) == $a->id ? 'selected' : '' }}>
                                                {{ $a->kode_akun }} - {{ $a->nama_akun }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="akun_kredit" id="akun_kredit"
                                       value="{{ old('akun_kredit', $referensi->akun_kredit) }}">
                                @error('akun_kredit_id')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                                <small class="ck-hint">
                                    <i class="bi bi-info-circle"></i> Akun yang di-kredit saat transaksi ini terjadi
                                </small>
                            </div>

                            <!-- Preview Label -->
                            <div class="ck-form-group full-width">
                                <label class="ck-label">Preview Label</label>
                                <div class="ck-label-preview" id="labelPreview">
                                    <i class="bi bi-tag"></i>
                                    <span id="labelText">{{ $referensi->label }}</span>
                                </div>
                                <small class="ck-hint">
                                    <i class="bi bi-info-circle"></i> Label dibentuk otomatis dari kode dan uraian transaksi
                                </small>
                            </div>
                        </div>

                        {{-- FORM ACTIONS --}}
                        <div class="ck-form-actions">
                            <a href="{{ route('bendahara.referensi.index') }}" class="ck-btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="ck-btn-primary" id="submitBtn">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>{{-- /.ck-wrapper --}}
    </div>
</div>
</div>

{{-- Select2 CSS & JS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
.ck-form-group { display: flex; flex-direction: column; gap: 0.4rem; position: relative; }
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

/* LABEL PREVIEW */
.ck-label-preview {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.6rem 0.75rem;
    background: var(--surface2);
    border: 1px dashed var(--border2);
    border-radius: var(--radius-sm);
    font-size: 0.84rem;
    transition: all 0.2s ease;
}
.ck-label-preview.has-value {
    background: var(--acc-dim);
    border: 1px solid var(--acc);
    border-style: solid;
    color: var(--acc);
    font-weight: 600;
}
.ck-label-preview i { color: var(--acc); }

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

/* ========================================
   SELECT2 — CUSTOM CK THEME (PURPLE)
======================================== */
.select2-container { width: 100% !important; }

.select2-container--default .select2-selection--single {
    height: auto;
    padding: 0.6rem 2.5rem 0.6rem 0.75rem;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm) !important;
    background: var(--surface);
    font-size: 0.84rem;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.select2-container--default.select2-container--open .select2-selection--single,
.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: var(--acc);
    box-shadow: 0 0 0 3px var(--acc-dim);
    background: var(--surface);
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--text);
    line-height: 1.4;
    padding: 0;
}

.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: var(--muted);
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100%;
    top: 0;
    right: 0.75rem;
}

.select2-container--default .select2-selection--single .select2-selection__clear {
    color: var(--muted);
    font-size: 1rem;
    margin-right: 1.25rem;
}
.select2-container--default .select2-selection--single .select2-selection__clear:hover {
    color: #dc2626;
}

.select2-dropdown {
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm) !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.1);
    overflow: hidden;
    margin-top: 4px;
}

.select2-container--default .select2-search--dropdown {
    padding: 0.5rem;
}

.select2-container--default .select2-search--dropdown .select2-search__field {
    padding: 0.5rem 0.75rem;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    font-size: 0.84rem;
    width: 100%;
}
.select2-container--default .select2-search--dropdown .select2-search__field:focus {
    border-color: var(--acc);
    outline: none;
    box-shadow: 0 0 0 3px var(--acc-dim);
}

.select2-results__option {
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem;
    color: var(--text);
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: var(--acc);
    color: white;
}
.select2-container--default .select2-results__option[aria-selected=true] {
    background: var(--acc-dim);
    color: var(--acc);
    font-weight: 600;
}

.opt-kode {
    font-weight: 700;
    color: var(--acc);
    margin-right: 0.375rem;
}
.opt-nama { color: var(--text); }
.select2-container--default .select2-results__option--highlighted[aria-selected] .opt-kode,
.select2-container--default .select2-results__option--highlighted[aria-selected] .opt-nama {
    color: white;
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
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    // Format option di Select2
    function formatAkunOption(option) {
        if (!option.id) return $('<span class="text-muted">' + option.text + '</span>');
        var dash = option.text.indexOf(' - ');
        var kode = dash !== -1 ? option.text.substring(0, dash) : option.text;
        var nama = dash !== -1 ? option.text.substring(dash + 3) : '';
        return $(
            '<span>' +
                '<span class="opt-kode">' + kode + '</span>' +
                '<span class="opt-nama">' + nama + '</span>' +
            '</span>'
        );
    }

    // Inisialisasi Select2
    $('.select2-akun').each(function () {
        var $sel = $(this);
        var hiddenId = $sel.attr('id') === 'select_akun_debet' ? 'akun_debet' : 'akun_kredit';

        $sel.select2({
            placeholder: '— Ketik kode atau nama akun —',
            allowClear: true,
            width: '100%',
            templateResult: formatAkunOption,
            templateSelection: formatAkunOption,
            language: {
                noResults: function () { return 'Akun tidak ditemukan'; },
                searching: function () { return 'Mencari...'; },
            }
        });

        // Sync hidden input saat dipilih
        $sel.on('select2:select', function (e) {
            var nama = e.params.data.element ? (e.params.data.element.dataset.nama || '') : '';
            $('#' + hiddenId).val(nama);
        });

        $sel.on('select2:clear', function () {
            $('#' + hiddenId).val('');
        });

        var selectedOpt = $sel.find('option:selected')[0];
        if ($sel.val() && selectedOpt) {
            $('#' + hiddenId).val(selectedOpt.dataset.nama || '');
        }
    });

    // Preview Label otomatis
    function updateLabelPreview() {
        var kode = $('#kode').val().trim();
        var uraian = $('#uraian_transaksi').val().trim();
        var $wrap = $('#labelPreview');
        var $text = $('#labelText');

        if (kode && uraian) {
            $text.text(kode + ' - ' + uraian);
            $wrap.addClass('has-value');
        } else {
            $text.text('Label akan muncul otomatis setelah kode dan uraian diisi');
            $wrap.removeClass('has-value');
        }
    }

    $('#kode, #uraian_transaksi').on('input', updateLabelPreview);
    updateLabelPreview();

    // Prevent submit ganda
    $('#referensiForm').on('submit', function () {
        var btn = $('#submitBtn');
        btn.prop('disabled', true);
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');
    });
});
</script>
@endsection
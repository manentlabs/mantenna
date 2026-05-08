@extends('layouts.app')

@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 mb-4">
            @include('layouts.menu-bendahara')
        </div>

        <!-- Content -->
        <div class="col-lg-9 col-md-8">
            <div class="page-container">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="header-title">
                        <div class="icon-wrapper">
                            <i class="bi bi-bookmark-fill"></i>
                        </div>
                        <div>
                            <h4>Tambah Kode Referensi</h4>
                            <p class="text-muted mb-0">Menambahkan kode referensi transaksi</p>
                        </div>
                    </div>
                </div>

                <!-- Error -->
                @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi Kesalahan</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Form -->
                <div class="form-card">
                    <form method="POST" action="{{ route('bendahara.referensi.store') }}">
                        @csrf

                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-info-circle"></i>
                                Informasi Referensi
                            </h5>

                            <div class="row">

                                <!-- Kode -->
                                <div class="col-md-3 mb-4">
                                    <label class="form-label required">Kode</label>
                                    <input type="text"
                                           name="kode"
                                           id="kode"
                                           class="form-control @error('kode') is-invalid @enderror"
                                           value="{{ old('kode') }}"
                                           placeholder="Contoh: 1a"
                                           required>
                                    @error('kode')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Uraian Transaksi -->
                                <div class="col-md-9 mb-4">
                                    <label class="form-label required">Uraian Transaksi</label>
                                    <input type="text"
                                           name="uraian_transaksi"
                                           id="uraian_transaksi"
                                           class="form-control @error('uraian_transaksi') is-invalid @enderror"
                                           value="{{ old('uraian_transaksi') }}"
                                           placeholder="Contoh: Menerima simpanan, kas"
                                           required>
                                    @error('uraian_transaksi')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Akun Debet -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Akun Debet</label>
                                    <select name="akun_debet_id"
                                            id="select_akun_debet"
                                            class="form-select select2-akun @error('akun_debet_id') is-invalid @enderror">
                                        <option value="">— Pilih Akun Debet —</option>
                                        @foreach ($akun as $a)
                                            <option value="{{ $a->id }}"
                                                    data-nama="{{ $a->nama_akun }}"
                                                    {{ old('akun_debet_id') == $a->id ? 'selected' : '' }}>
                                                {{ $a->kode_akun }} - {{ $a->nama_akun }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- Hidden: simpan nama string untuk backward-compat --}}
                                    <input type="hidden" name="akun_debet" id="akun_debet"
                                           value="{{ old('akun_debet') }}">
                                    @error('akun_debet_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted mt-1">
                                        <i class="bi bi-info-circle"></i>
                                        Akun yang di-debet saat transaksi ini terjadi
                                    </div>
                                </div>

                                <!-- Akun Kredit -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Akun Kredit</label>
                                    <select name="akun_kredit_id"
                                            id="select_akun_kredit"
                                            class="form-select select2-akun @error('akun_kredit_id') is-invalid @enderror">
                                        <option value="">— Pilih Akun Kredit —</option>
                                        @foreach ($akun as $a)
                                            <option value="{{ $a->id }}"
                                                    data-nama="{{ $a->nama_akun }}"
                                                    {{ old('akun_kredit_id') == $a->id ? 'selected' : '' }}>
                                                {{ $a->kode_akun }} - {{ $a->nama_akun }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- Hidden: simpan nama string untuk backward-compat --}}
                                    <input type="hidden" name="akun_kredit" id="akun_kredit"
                                           value="{{ old('akun_kredit') }}">
                                    @error('akun_kredit_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted mt-1">
                                        <i class="bi bi-info-circle"></i>
                                        Akun yang di-kredit saat transaksi ini terjadi
                                    </div>
                                </div>

                                <!-- Preview Label Otomatis -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label">Preview Label</label>
                                    <div class="label-preview" id="labelPreview">
                                        <i class="bi bi-tag"></i>
                                        <span id="labelText">
                                            Label akan muncul otomatis setelah kode dan uraian diisi
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="form-actions justify-content-end">
                            <a href="{{ route('bendahara.referensi.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Simpan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    /* ========== PAGE CONTAINER ========== */
    .page-container {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        padding-top: 1.5rem;
    }

    /* ========== PAGE HEADER ========== */
    .page-header {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .header-title {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .icon-wrapper {
        width: 48px;
        height: 48px;
        background: {{ $pengaturan->warna_layout ?? '#20c997' }};
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .header-title h4 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
    }

    /* ========== FORM CARD ========== */
    .form-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }

    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #e9ecef;
    }

    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: .625rem;
    }

    .section-title i { color: #20c997; font-size: 1.2rem; }

    /* ========== FORM ELEMENTS ========== */
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: .5rem;
        font-size: .9375rem;
        display: block;
    }

    .form-label.required::after {
        content: '*';
        color: #dc3545;
        margin-left: .25rem;
    }

    .form-control,
    .form-select {
        padding: .75rem 1rem;
        border: 1.5px solid #dfe4ea;
        border-radius: 10px;
        font-size: .9375rem;
        transition: all .2s ease;
        background: #fafbfc;
        width: 100%;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 3px rgba(32,201,151,.1);
        background: white;
        outline: none;
    }

    .form-control.is-invalid,
    .form-select.is-invalid { border-color: #dc3545; }

    .form-text { font-size: .8125rem; }

    /* ========================================
       SELECT2 — CUSTOM THEME
    ======================================== */

    /* Kontainer select2 selebar parent */
    .select2-container { width: 100% !important; }

    /* Kotak pilihan (closed state) */
    .select2-container--default .select2-selection--single {
        height: auto;
        padding: .65rem 2.5rem .65rem 1rem;
        border: 1.5px solid #dfe4ea;
        border-radius: 10px !important;
        background: #fafbfc;
        font-size: .9375rem;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    /* Fokus / open */
    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #20c997;
        box-shadow: 0 0 0 3px rgba(32,201,151,.12);
        background: white;
        outline: none;
    }

    /* Teks terpilih */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #2c3e50;
        line-height: 1.6;
        padding: 0;
    }

    /* Placeholder */
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #adb5bd;
    }

    /* Ikon panah */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        top: 0;
        right: .75rem;
    }

    /* Tombol clear (×) */
    .select2-container--default .select2-selection--single .select2-selection__clear {
        color: #adb5bd;
        font-size: 1.1rem;
        margin-right: 1.25rem;
        transition: color .2s;
    }

    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #dc3545;
    }

    /* Panel dropdown */
    .select2-dropdown {
        border: 1.5px solid #20c997;
        border-radius: 10px !important;
        box-shadow: 0 8px 24px rgba(0,0,0,.1);
        overflow: hidden;
        margin-top: 4px;
    }

    /* Search box */
    .select2-container--default .select2-search--dropdown {
        padding: .5rem .5rem .25rem;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        padding: .55rem .875rem;
        border: 1.5px solid #dfe4ea;
        border-radius: 8px;
        font-size: .875rem;
        width: 100%;
        box-sizing: border-box;
        transition: border-color .2s;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #20c997;
        outline: none;
        box-shadow: 0 0 0 2px rgba(32,201,151,.12);
    }

    /* Setiap baris option */
    .select2-results__option {
        padding: .6rem 1rem;
        font-size: .9rem;
        color: #2c3e50;
        transition: background .15s;
    }

    /* Hover / highlight */
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: #20c997;
        color: black;
    }

    /* Option yang sudah dipilih */
    .select2-container--default .select2-results__option[aria-selected=true] {
        background: #e8f8f5;
        color: #17a085;
        font-weight: 600;
    }

    /* Kode akun (bagian kiri) di dalam option */
    .opt-kode {
        display: inline-block;
        font-weight: 700;
        min-width: 3.5rem;
        color: #20c997;
        margin-right: .375rem;
    }

    /* Nama akun (bagian kanan) di dalam option */
    .opt-nama { color: #495057; }

    /* Saat item di-highlight, override warna teks */
    .select2-container--default
    .select2-results__option--highlighted[aria-selected]
    .opt-kode,
    .select2-container--default
    .select2-results__option--highlighted[aria-selected]
    .opt-nama { color: black; }

    /* Pesan kosong / searching */
    .select2-container--default .select2-results__option.select2-results__message {
        color: #adb5bd;
        font-style: italic;
        text-align: center;
    }

    /* Invalid border untuk Select2 */
    .select2-invalid .select2-selection--single {
        border-color: #dc3545 !important;
    }

    /* ========== LABEL PREVIEW ========== */
    .label-preview {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .75rem 1rem;
        background: #f8fafb;
        border: 1.5px dashed #dfe4ea;
        border-radius: 10px;
        font-size: .9375rem;
        min-height: 48px;
        color: #adb5bd;
        transition: all .3s ease;
    }

    .label-preview.has-value {
        background: #e8f8f5;
        border-color: #20c997;
        border-style: solid;
        color: #2c3e50;
        font-weight: 600;
    }

    .label-preview.has-value i { color: #20c997; }

    /* ========== FORM ACTIONS ========== */
    .form-actions {
        display: flex;
        gap: 1rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e9ecef;
    }

    .form-actions .btn {
        padding: .75rem 1.75rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: .9375rem;
        display: flex;
        align-items: center;
        gap: .5rem;
        border: none;
        transition: all .2s ease;
        cursor: pointer;
    }

    .btn-secondary { background: #f1f3f5; color: #495057; text-decoration: none; }
    .btn-secondary:hover { background: #e9ecef; color: #495057; }

    .btn-success { background: #20c997; color: white; }
    .btn-success:hover {
        background: #17a085;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(32,201,151,.3);
    }

    /* ========== INVALID FEEDBACK ========== */
    .invalid-feedback {
        color: #dc3545;
        font-size: .8125rem;
        margin-top: .375rem;
        display: block;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 767.98px) {
        .form-card { padding: 1.5rem 1rem; }
        .page-container { padding-top: 5rem; }
        .icon-wrapper { width: 40px; height: 40px; font-size: 1.25rem; }
        .header-title h4 { font-size: 1.25rem; }
        .form-actions { justify-content: flex-end; }
        .form-actions .btn {
            flex: 1;
            justify-content: center;
            padding: .65rem 1rem;
            font-size: .875rem;
        }
    }
</style>

<script>
$(document).ready(function () {

    // ============================================
    // Format baris option di dalam dropdown Select2
    // ============================================
    function formatAkunOption(option) {
        if (!option.id) {
            // Placeholder
            return $('<span class="text-muted">' + option.text + '</span>');
        }
        // Pisahkan "1101 - Kas Tunai" → kode & nama
        const dash  = option.text.indexOf(' - ');
        const kode  = dash !== -1 ? option.text.substring(0, dash) : option.text;
        const nama  = dash !== -1 ? option.text.substring(dash + 3) : '';
        return $(
            '<span>' +
                '<span class="opt-kode">' + kode + '</span>' +
                '<span class="opt-nama">' + nama + '</span>' +
            '</span>'
        );
    }

    // ============================================
    // Inisialisasi Select2 untuk setiap .select2-akun
    // ============================================
    $('.select2-akun').each(function () {
        const $sel      = $(this);
        const hiddenId  = $sel.attr('id') === 'select_akun_debet'
            ? 'akun_debet'
            : 'akun_kredit';

        $sel.select2({
            placeholder      : '— Ketik kode atau nama akun —',
            allowClear       : true,
            width            : '100%',
            templateResult   : formatAkunOption,
            templateSelection: formatAkunOption,
            language: {
                noResults : function () { return 'Akun tidak ditemukan'; },
                searching : function () { return 'Mencari...'; },
            },
        });

        // Sync hidden input saat item dipilih
        $sel.on('select2:select', function (e) {
            const nama = e.params.data.element
                ? (e.params.data.element.dataset.nama ?? '')
                : '';
            $('#' + hiddenId).val(nama);
        });

        // Reset hidden input saat pilihan dihapus
        $sel.on('select2:clear', function () {
            $('#' + hiddenId).val('');
        });

        // Sync saat halaman dimuat (untuk old() value setelah validasi gagal)
        const selectedOpt = $sel.find('option:selected')[0];
        if ($sel.val() && selectedOpt) {
            $('#' + hiddenId).val(selectedOpt.dataset.nama ?? '');
        }

        // Tandai border merah jika is-invalid
        if ($sel.hasClass('is-invalid')) {
            $sel.next('.select2-container').find('.select2-selection--single')
                .addClass('select2-invalid');
        }
    });

    // ============================================
    // Preview Label Otomatis
    // ============================================
    function updateLabelPreview() {
        const kode   = $('#kode').val().trim();
        const uraian = $('#uraian_transaksi').val().trim();
        const $wrap  = $('#labelPreview');
        const $text  = $('#labelText');

        if (kode && uraian) {
            $text.text(kode + ' - ' + uraian);
            $wrap.addClass('has-value');
        } else {
            $text.text('Label akan muncul otomatis setelah kode dan uraian diisi');
            $wrap.removeClass('has-value');
        }
    }

    $('#kode, #uraian_transaksi').on('input', updateLabelPreview);
    updateLabelPreview(); // Jalankan sekali saat load
});
</script>
@endsection
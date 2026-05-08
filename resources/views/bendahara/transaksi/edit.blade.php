@extends('layouts.app')

@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

<style>
/* ── GLOBAL RESET (identik dashboard) ── */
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

{{-- Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

<div class="container-fluid">
<div class="row">

    {{-- Sidebar --}}
    <div class="col-lg-3 col-md-4 mb-4">
        @include('layouts.menu-bendahara')
    </div>

    {{-- Main Content --}}
    <div class="col-lg-9 col-md-8">
    <div class="fc-wrapper">

        {{-- ════════════ PAGE HEADER ════════════ --}}
        <div class="fc-header">
            <div class="fc-header-left">
                <div class="fc-header-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h1 class="fc-title">Edit Transaksi</h1>
                    <p class="fc-subtitle">Ubah data transaksi keuangan koperasi</p>
                </div>
            </div>
            <a href="{{ route('bendahara.transaksi.index') }}" class="fc-btn-back">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        {{-- ════════════ ERROR ALERT ════════════ --}}
        @if ($errors->any())
        <div class="fc-alert fc-alert-error" id="fcAlert">
            <div class="fc-alert-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div class="fc-alert-body">
                <p class="fc-alert-title">Terjadi Kesalahan!</p>
                <ul class="fc-alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button onclick="document.getElementById('fcAlert').remove()" class="fc-alert-close">
                <i class="bi bi-x"></i>
            </button>
        </div>
        @endif

        {{-- ════════════ FORM CARD ════════════ --}}
        <div class="fc-card">

            <div class="fc-card-header">
                <span class="fc-card-title">
                    <i class="bi bi-receipt"></i>
                    Informasi Transaksi
                </span>
                {{-- Badge no transaksi --}}
                <span class="fc-no-badge">
                    <i class="bi bi-hash"></i>
                    {{ $transaksi->no_transaksi }}
                </span>
            </div>

            <div class="fc-card-body">
                <form method="POST"
                      action="{{ route('bendahara.transaksi.update', $transaksi->id) }}"
                      id="formTransaksi">
                    @csrf
                    @method('PUT')

                    <div class="fc-grid">

                        {{-- Tanggal --}}
                        <div class="fc-field">
                            <label class="fc-label fc-required">Tanggal</label>
                            <input type="date"
                                   name="tanggal"
                                   class="fc-input @error('tanggal') fc-invalid @enderror"
                                   value="{{ old('tanggal', \Carbon\Carbon::parse($transaksi->tanggal)->format('Y-m-d')) }}"
                                   required>
                            @error('tanggal')
                                <span class="fc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- No Bukti --}}
                        <div class="fc-field">
                            <label class="fc-label fc-required">No. Bukti</label>
                            <input type="text"
                                   name="no_transaksi"
                                   class="fc-input @error('no_transaksi') fc-invalid @enderror"
                                   value="{{ old('no_transaksi', $transaksi->no_transaksi) }}"
                                   placeholder="Contoh: BK-001"
                                   required>
                            @error('no_transaksi')
                                <span class="fc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Kode Transaksi (full width) --}}
                        <div class="fc-field fc-field-full">
                            <label class="fc-label fc-required">Kode Transaksi</label>
                            <select name="kode_referensi_id"
                                    id="kode_referensi_id"
                                    class="fc-input select2-referensi @error('kode_referensi_id') fc-invalid @enderror"
                                    required>
                                <option value="">— Pilih kode transaksi —</option>
                                @foreach ($referensi as $r)
                                    <option value="{{ $r->id }}"
                                            data-label="{{ $r->label }}"
                                            data-debet-id="{{ $r->akun_debet_id }}"
                                            data-debet-kode="{{ optional($r->akunDebet)->kode_akun }}"
                                            data-debet-nama="{{ optional($r->akunDebet)->nama_akun ?? $r->akun_debet }}"
                                            data-kredit-id="{{ $r->akun_kredit_id }}"
                                            data-kredit-kode="{{ optional($r->akunKredit)->kode_akun }}"
                                            data-kredit-nama="{{ optional($r->akunKredit)->nama_akun ?? $r->akun_kredit }}"
                                            {{ old('kode_referensi_id', $transaksi->kode_referensi_id) == $r->id ? 'selected' : '' }}>
                                        {{ $r->label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kode_referensi_id')
                                <span class="fc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Akun Debet (readonly) --}}
                        <div class="fc-field">
                            <label class="fc-label">
                                <i class="bi bi-arrow-down-circle" style="color:#16a34a"></i>
                                Akun Debet
                            </label>
                            <input type="text"
                                   id="info_akun_debet"
                                   class="fc-input fc-readonly"
                                   placeholder="Otomatis dari kode transaksi"
                                   readonly>
                        </div>

                        {{-- Akun Kredit (readonly) --}}
                        <div class="fc-field">
                            <label class="fc-label">
                                <i class="bi bi-arrow-up-circle" style="color:#dc2626"></i>
                                Akun Kredit
                            </label>
                            <input type="text"
                                   id="info_akun_kredit"
                                   class="fc-input fc-readonly"
                                   placeholder="Otomatis dari kode transaksi"
                                   readonly>
                        </div>

                        {{-- Nama Anggota --}}
                        <div class="fc-field">
                            <label class="fc-label">Nama Anggota</label>
                            <select name="anggota_id"
                                    id="anggota_id"
                                    class="fc-input select2-anggota @error('anggota_id') fc-invalid @enderror">
                                <option value="">— Pilih anggota (opsional) —</option>
                                @foreach ($anggota as $ag)
                                    <option value="{{ $ag->id }}"
                                            {{ old('anggota_id', $transaksi->anggota_id) == $ag->id ? 'selected' : '' }}>
                                        {{ $ag->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('anggota_id')
                                <span class="fc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Jumlah --}}
                        <div class="fc-field">
                            <label class="fc-label fc-required">Jumlah (Rp)</label>
                            @php $jumlahValue = old('jumlah', $transaksi->jumlah); @endphp
                            <div class="fc-input-prefix-wrap">
                                <span class="fc-prefix">Rp</span>
                                <input type="text"
                                       id="jumlah_display"
                                       class="fc-input fc-input-prefix @error('jumlah') fc-invalid @enderror"
                                       value="{{ number_format($jumlahValue, 0, ',', '.') }}"
                                       placeholder="0"
                                       required>
                            </div>
                            <input type="hidden" name="jumlah" id="jumlah" value="{{ $jumlahValue }}">
                            @error('jumlah')
                                <span class="fc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Uraian (full width) --}}
                        <div class="fc-field fc-field-full">
                            <label class="fc-label fc-required">Uraian Transaksi</label>
                            <textarea name="deskripsi"
                                      rows="3"
                                      class="fc-input @error('deskripsi') fc-invalid @enderror"
                                      placeholder="Tulis uraian transaksi..."
                                      required>{{ old('deskripsi', $transaksi->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <span class="fc-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>{{-- /.fc-grid --}}

                    {{-- Actions --}}
                    <div class="fc-actions">
                        <a href="{{ route('bendahara.transaksi.index') }}" class="fc-btn-cancel">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="fc-btn-save">
                            <i class="bi bi-check-circle-fill"></i> Update Transaksi
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>{{-- /.fc-wrapper --}}
    </div>{{-- /.col-lg-9 --}}

</div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ══════════════════════════════════════════
   FC WRAPPER  — selaras db-wrapper
══════════════════════════════════════════ */
.fc-wrapper {
    font-family: 'Segoe UI', system-ui, sans-serif;
    color: rgba(46,26,110,.85);
    background: #ede9fe;
    min-height: 100vh;
    padding: 1.5rem 1rem 3rem 0;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

/* ── HEADER ── */
.fc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    background: #ffffff;
    border: 1px solid rgba(139,92,246,.25);
    border-radius: 12px;
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 6px rgba(139,92,246,.08);
}
.fc-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.fc-header-icon {
    width: 48px;
    height: 48px;
    background: rgba(139,92,246,.15);
    border: 1px solid rgba(139,92,246,.30);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: #7c3aed;
    flex-shrink: 0;
}
.fc-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: rgba(46,26,110,.95);
    margin: 0;
    letter-spacing: -0.01em;
}
.fc-subtitle {
    font-size: 0.8rem;
    color: rgba(100,80,160,.55);
    margin: 0.2rem 0 0;
}
.fc-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #f5f3ff;
    color: rgba(100,80,160,.55);
    border: 1px solid rgba(139,92,246,.25);
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.84rem;
    font-weight: 600;
    text-decoration: none;
    transition: all .2s;
}
.fc-btn-back:hover {
    color: #7c3aed;
    border-color: rgba(139,92,246,.30);
    background: rgba(139,92,246,.15);
}

/* ── ALERT ── */
.fc-alert {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    border-radius: 8px;
    padding: 1rem 1.25rem;
}
.fc-alert-error {
    background: rgba(220,38,38,.06);
    border: 1px solid rgba(220,38,38,.25);
    border-left: 4px solid #dc2626;
}
.fc-alert-icon { font-size: 1.2rem; color: #dc2626; flex-shrink: 0; padding-top: 1px; }
.fc-alert-body { flex: 1; }
.fc-alert-title { font-weight: 700; font-size: 0.875rem; color: #dc2626; margin: 0 0 0.4rem; }
.fc-alert-list {
    margin: 0;
    padding-left: 1.1rem;
    font-size: 0.82rem;
    color: rgba(46,26,110,.75);
}
.fc-alert-list li + li { margin-top: 3px; }
.fc-alert-close {
    background: none;
    border: none;
    color: rgba(100,80,160,.55);
    font-size: 1.1rem;
    cursor: pointer;
    padding: 0;
    line-height: 1;
    transition: color .15s;
    flex-shrink: 0;
}
.fc-alert-close:hover { color: #dc2626; }

/* ── CARD ── */
.fc-card {
    background: #ffffff;
    border: 1px solid rgba(139,92,246,.25);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.fc-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.875rem 1.5rem;
    border-bottom: 1px solid rgba(139,92,246,.15);
    background: #f5f3ff;
}
.fc-card-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: rgba(46,26,110,.9);
}
.fc-card-title i { color: #7c3aed; font-size: 1rem; }

.fc-no-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: rgba(139,92,246,.15);
    border: 1px solid rgba(139,92,246,.30);
    border-radius: 4px;
    padding: 3px 10px;
    font-size: 0.76rem;
    font-weight: 700;
    font-family: 'Courier New', monospace;
    color: #7c3aed;
}

.fc-card-body { padding: 1.75rem 1.5rem; }

/* ── FORM GRID ── */
.fc-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.25rem 1.5rem;
}
.fc-field-full { grid-column: 1 / -1; }

/* ── FIELD ── */
.fc-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: rgba(100,80,160,.55);
    margin-bottom: 0.4rem;
}
.fc-required::after {
    content: ' *';
    color: #dc2626;
}

.fc-input {
    width: 100%;
    border: 1px solid rgba(139,92,246,.25);
    border-radius: 8px;
    padding: 0.6rem 0.875rem;
    font-size: 0.875rem;
    color: rgba(46,26,110,.85);
    background: #ffffff;
    transition: border-color .2s, box-shadow .2s;
    outline: none;
    font-family: inherit;
}
.fc-input:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(139,92,246,.15);
}
.fc-invalid { border-color: #dc2626 !important; }

textarea.fc-input { resize: vertical; min-height: 90px; }

/* Readonly akun */
.fc-readonly {
    background: rgba(22,163,74,.12) !important;
    border-color: rgba(22,163,74,.25) !important;
    color: #065f46 !important;
    font-weight: 600;
    cursor: default;
}
.fc-readonly:focus {
    box-shadow: none !important;
    border-color: rgba(22,163,74,.25) !important;
}
.fc-readonly::placeholder {
    color: rgba(100,130,100,.5);
    font-weight: 400;
    font-style: italic;
}

/* Prefix Rp */
.fc-input-prefix-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.fc-prefix {
    position: absolute;
    left: 0.875rem;
    font-size: 0.875rem;
    font-weight: 700;
    color: #7c3aed;
    pointer-events: none;
}
.fc-input-prefix { padding-left: 2.4rem; }

/* Error text */
.fc-error {
    display: block;
    font-size: 0.75rem;
    color: #dc2626;
    margin-top: 0.3rem;
}

/* ── FORM ACTIONS ── */
.fc-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.875rem;
    padding-top: 1.5rem;
    margin-top: 0.5rem;
    border-top: 1px solid rgba(139,92,246,.15);
}
.fc-btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #f5f3ff;
    color: rgba(100,80,160,.55);
    border: 1px solid rgba(139,92,246,.25);
    padding: 0.65rem 1.25rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    transition: all .2s;
}
.fc-btn-cancel:hover {
    color: #dc2626;
    border-color: rgba(220,38,38,.3);
    background: rgba(220,38,38,.06);
}
.fc-btn-save {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #7c3aed;
    color: #fff;
    border: none;
    padding: 0.65rem 1.5rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    box-shadow: 0 1px 4px rgba(124,58,237,.2);
}
.fc-btn-save:hover {
    background: #6d28d9;
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(124,58,237,.25);
}

/* ══════════════════════════════════════════
   SELECT2 OVERRIDE — hardcode (dropdown
   dirender di luar .fc-wrapper, vars tidak
   tersedia di sana)
══════════════════════════════════════════ */
.select2-container { width: 100% !important; }

.select2-container--default .select2-selection--single {
    height: auto !important;
    padding: 0.6rem 2.5rem 0.6rem 0.875rem !important;
    border: 1px solid rgba(139,92,246,.25) !important;
    border-radius: 8px !important;
    background: #ffffff !important;
    font-size: 0.875rem;
    transition: border-color .2s, box-shadow .2s;
}
.select2-container--default.select2-container--open .select2-selection--single,
.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #7c3aed !important;
    box-shadow: 0 0 0 3px rgba(139,92,246,.15) !important;
    outline: none;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: rgba(46,26,110,.85);
    line-height: 1.6;
    padding: 0 !important;
    font-size: 0.875rem;
}
.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: rgba(100,80,160,.55);
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100% !important;
    top: 0 !important;
    right: 0.75rem !important;
}
.select2-container--default .select2-selection--single .select2-selection__clear {
    color: rgba(100,80,160,.55);
    font-size: 1.1rem;
    margin-right: 1.5rem;
    transition: color .2s;
}
.select2-container--default .select2-selection--single .select2-selection__clear:hover {
    color: #dc2626;
}

.select2-dropdown {
    border: 1px solid rgba(139,92,246,.30) !important;
    border-radius: 8px !important;
    box-shadow: 0 8px 24px rgba(139,92,246,.12) !important;
    overflow: hidden;
    margin-top: 4px;
}
.select2-container--default .select2-search--dropdown {
    padding: 0.5rem 0.5rem 0.25rem;
}
.select2-container--default .select2-search--dropdown .select2-search__field {
    padding: 0.5rem 0.75rem;
    border: 1px solid rgba(139,92,246,.25);
    border-radius: 8px;
    font-size: 0.84rem;
    width: 100%;
    box-sizing: border-box;
    color: rgba(46,26,110,.85);
    transition: border-color .2s;
    outline: none;
}
.select2-container--default .select2-search--dropdown .select2-search__field:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 2px rgba(139,92,246,.15);
}

.select2-results__option {
    padding: 0.55rem 0.875rem;
    font-size: 0.875rem;
    color: rgba(46,26,110,.85);
    transition: background .15s;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: #7c3aed !important;
    color: #ffffff !important;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] * {
    color: #ffffff !important;
}
.select2-container--default .select2-results__option[aria-selected=true] {
    background: rgba(139,92,246,.15);
    color: #7c3aed;
    font-weight: 600;
}
.select2-results__option.select2-results__message {
    color: rgba(100,80,160,.55);
    font-style: italic;
    text-align: center;
}

/* ── RESPONSIVE ── */
@media (max-width: 1199px) {
    .fc-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 767px) {
    .fc-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .fc-header { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
    .fc-btn-back { align-self: flex-start; }
    .fc-grid { grid-template-columns: 1fr; }
    .fc-field-full { grid-column: 1; }
    .fc-card-body { padding: 1.25rem 1rem; }
    .fc-actions { flex-direction: column-reverse; gap: 0.6rem; }
    .fc-btn-cancel, .fc-btn-save { width: 100%; justify-content: center; }
    .fc-card-header { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {

    /* ── Helper: isi readonly akun dari data-* option ── */
    function fillAkunInfo(optionEl) {
        if (!optionEl || !optionEl.value) {
            $('#info_akun_debet, #info_akun_kredit').val('');
            return;
        }
        const d = optionEl.dataset;
        $('#info_akun_debet').val(
            d.debetKode && d.debetNama ? d.debetKode + ' - ' + d.debetNama : (d.debetNama || '—')
        );
        $('#info_akun_kredit').val(
            d.kreditKode && d.kreditNama ? d.kreditKode + ' - ' + d.kreditNama : (d.kreditNama || '—')
        );
    }

    /* ── Select2: Kode Referensi ── */
    $('#kode_referensi_id').select2({
        placeholder : '— Ketik kode atau uraian transaksi —',
        allowClear  : true,
        width       : '100%',
        language    : {
            noResults : () => 'Kode tidak ditemukan',
            searching : () => 'Mencari...',
        },
    });

    $('#kode_referensi_id').on('select2:select', e => fillAkunInfo(e.params.data.element));
    $('#kode_referensi_id').on('select2:clear',  () => fillAkunInfo(null));

    /* ── Isi akun saat halaman pertama load ── */
    fillAkunInfo($('#kode_referensi_id').find('option:selected')[0] ?? null);

    /* ── Select2: Anggota ── */
    $('#anggota_id').select2({
        placeholder : '— Ketik nama anggota —',
        allowClear  : true,
        width       : '100%',
        language    : {
            noResults : () => 'Anggota tidak ditemukan',
            searching : () => 'Mencari...',
        },
    });

    /* ── Format nominal Rupiah ── */
    $('#jumlah_display').on('input', function () {
        const raw = $(this).val().replace(/\D/g, '');
        $(this).val(raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
        $('#jumlah').val(raw);
    });

    /* ── Validasi submit ── */
    $('#formTransaksi').on('submit', function (e) {
        let valid = true;
        if (!$('#kode_referensi_id').val()) {
            $('#kode_referensi_id').next('.select2-container')
                .find('.select2-selection--single')
                .css('border-color', '#dc2626');
            valid = false;
        }
        if (!$('#jumlah').val() || $('#jumlah').val() === '0') {
            $('#jumlah_display').addClass('fc-invalid');
            valid = false;
        }
        if (!valid) e.preventDefault();
    });
});
</script>

@endsection
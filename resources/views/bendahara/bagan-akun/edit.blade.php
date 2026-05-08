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
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Edit Bagan Akun</h1>
                        <p class="ck-subtitle">Mengubah informasi akun yang sudah ada</p>
                    </div>
                </div>
            </div>

            {{-- Flash error --}}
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
                        <i class="bi bi-journal-text"></i> Informasi Akun
                    </span>
                </div>
                <div class="ck-form-container">
                    <form method="POST" action="{{ route('bendahara.bagan-akun.update', $akun->id) }}" id="akunForm">
                        @csrf
                        @method('PUT')

                        {{-- FORM GRID --}}
                        <div class="ck-form-grid">
                            <!-- Kode Akun -->
                            <div class="ck-form-group">
                                <label for="kode_akun" class="ck-label required">Kode Akun</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="kode_akun" id="kode_akun"
                                           class="ck-input @error('kode_akun') is-invalid @enderror"
                                           placeholder="Contoh: 1-1001"
                                           value="{{ old('kode_akun', $akun->kode_akun) }}" required>
                                </div>
                                @error('kode_akun')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama Akun -->
                            <div class="ck-form-group">
                                <label for="nama_akun" class="ck-label required">Nama Akun</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-card-text"></i></span>
                                    <input type="text" name="nama_akun" id="nama_akun"
                                           class="ck-input @error('nama_akun') is-invalid @enderror"
                                           placeholder="Contoh: Kas Besar"
                                           value="{{ old('nama_akun', $akun->nama_akun) }}" required>
                                </div>
                                @error('nama_akun')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tipe Akun -->
                            <div class="ck-form-group">
                                <label for="tipe_akun" class="ck-label required">Tipe Akun</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-layers"></i></span>
                                    <select name="tipe_akun" id="tipe_akun"
                                            class="ck-input @error('tipe_akun') is-invalid @enderror" required>
                                        <option value="">-- Pilih Tipe Akun --</option>
                                        <option value="aset" {{ old('tipe_akun', $akun->tipe_akun)=='aset'?'selected':'' }}>Aset</option>
                                        <option value="kewajiban" {{ old('tipe_akun', $akun->tipe_akun)=='kewajiban'?'selected':'' }}>Kewajiban</option>
                                        <option value="modal" {{ old('tipe_akun', $akun->tipe_akun)=='modal'?'selected':'' }}>Modal</option>
                                        <option value="pendapatan" {{ old('tipe_akun', $akun->tipe_akun)=='pendapatan'?'selected':'' }}>Pendapatan</option>
                                        <option value="beban" {{ old('tipe_akun', $akun->tipe_akun)=='beban'?'selected':'' }}>Beban</option>
                                    </select>
                                </div>
                                @error('tipe_akun')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Akun Induk dengan Search -->
                            <div class="ck-form-group parent-search-wrapper">
                                <label for="parent_search" class="ck-label">Akun Induk</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-diagram-2"></i></span>
                                    <input type="text" id="parent_search" class="ck-input"
                                           placeholder="Cari akun induk..." autocomplete="off"
                                           value="{{ old('parent_id') ? ($parents->find(old('parent_id'))->nama_akun ?? '') : ($akun->parent_id ? ($parents->find($akun->parent_id)->nama_akun ?? '') : '') }}">
                                    <input type="hidden" name="parent_id" id="parent_id"
                                           value="{{ old('parent_id', $akun->parent_id) }}">
                                </div>
                                <small class="ck-hint">
                                    <i class="bi bi-info-circle"></i>
                                    Digunakan jika akun ini adalah sub-akun
                                </small>
                                <div id="search_results" class="ck-search-dropdown"></div>
                                <div id="selectedParentBadge" class="ck-selected-badge"></div>
                            </div>

                            <!-- Status Akun -->
                            <div class="ck-form-group">
                                <label for="is_active" class="ck-label">Status Akun</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-toggle-on"></i></span>
                                    <select name="is_active" id="is_active" class="ck-input">
                                        <option value="1" {{ old('is_active', $akun->is_active)=='1'?'selected':'' }}>Aktif</option>
                                        <option value="0" {{ old('is_active', $akun->is_active)=='0'?'selected':'' }}>Nonaktif</option>
                                    </select>
                                </div>
                                <small class="ck-hint">
                                    <i class="bi bi-info-circle"></i>
                                    Akun nonaktif tidak bisa digunakan transaksi
                                </small>
                            </div>
                        </div>

                        {{-- FORM ACTIONS --}}
                        <div class="ck-form-actions">
                            <a href="{{ route('bendahara.bagan-akun.index') }}" class="ck-btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="ck-btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle"></i> Update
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

/* SEARCH DROPDOWN */
.ck-search-dropdown {
    position: absolute;
    top: calc(100% + 0.25rem);
    left: 0;
    right: 0;
    background: var(--surface);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    max-height: 250px;
    overflow-y: auto;
    z-index: 1050;
    display: none;
}
.ck-search-dropdown.show {
    display: block;
}
.ck-search-dropdown-item {
    padding: 0.6rem 0.75rem;
    cursor: pointer;
    border-bottom: 1px solid var(--border);
    transition: all 0.2s ease;
}
.ck-search-dropdown-item:last-child {
    border-bottom: none;
}
.ck-search-dropdown-item:hover {
    background: var(--acc);
    color: white;
}
.ck-search-dropdown-item .item-code {
    font-weight: 600;
    font-size: 0.84rem;
}
.ck-search-dropdown-item .item-name {
    font-size: 0.75rem;
    color: var(--muted);
}
.ck-search-dropdown-item:hover .item-name {
    color: white;
}
.ck-search-dropdown-empty,
.ck-search-dropdown-loading {
    padding: 0.75rem;
    text-align: center;
    color: var(--muted);
    font-size: 0.8rem;
}
.ck-search-dropdown-loading i {
    animation: spin 1s linear infinite;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* SELECTED BADGE */
.ck-selected-badge {
    margin-top: 0.5rem;
}
.ck-parent-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--acc-dim);
    color: var(--acc);
    padding: 0.25rem 0.6rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}
.ck-parent-badge .remove-badge {
    background: none;
    border: none;
    color: var(--acc);
    cursor: pointer;
    font-size: 1rem;
    line-height: 1;
    padding: 0;
}
.ck-parent-badge .remove-badge:hover {
    color: #dc2626;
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
    let searchTimeout;
    const searchInput = $('#parent_search');
    const parentIdInput = $('#parent_id');
    const searchResults = $('#search_results');
    const selectedBadgeContainer = $('#selectedParentBadge');

    // Saat mengetik
    searchInput.on('input', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val().trim();
        
        if (query.length < 2) {
            searchResults.removeClass('show').empty();
            return;
        }
        
        searchResults.addClass('show').html(`
            <div class="ck-search-dropdown-loading">
                <i class="bi bi-arrow-repeat"></i> Mencari...
            </div>
        `);
        
        searchTimeout = setTimeout(function() {
            $.ajax({
                url: '{{ route("bendahara.bagan-akun.search") }}',
                method: 'GET',
                data: { q: query },
                success: function(data) {
                    displayResults(data);
                },
                error: function() {
                    searchResults.html(`
                        <div class="ck-search-dropdown-empty">
                            <i class="bi bi-exclamation-circle"></i> Gagal memuat data
                        </div>
                    `);
                }
            });
        }, 300);
    });
    
    function displayResults(data) {
        if (data.length === 0) {
            searchResults.html(`
                <div class="ck-search-dropdown-empty">
                    <i class="bi bi-inbox"></i> Tidak ada hasil ditemukan
                </div>
            `);
            return;
        }
        
        let html = '';
        data.forEach(function(item) {
            html += `
                <div class="ck-search-dropdown-item" data-id="${item.id}" data-code="${item.kode_akun}" data-name="${item.nama_akun}">
                    <div class="item-code">${item.kode_akun}</div>
                    <div class="item-name">${item.nama_akun}</div>
                </div>
            `;
        });
        searchResults.html(html);
    }
    
    // Klik item dropdown
    $(document).on('click', '.ck-search-dropdown-item', function() {
        const id = $(this).data('id');
        const code = $(this).data('code');
        const name = $(this).data('name');
        const text = `${code} - ${name}`;
        
        parentIdInput.val(id);
        searchInput.val(text);
        searchResults.removeClass('show').empty();
        showSelectedBadge(text);
    });
    
    function showSelectedBadge(text) {
        selectedBadgeContainer.html(`
            <div class="ck-parent-badge">
                <span>${escapeHtml(text)}</span>
                <button type="button" class="remove-badge" onclick="clearParentSelection()">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>
        `);
        searchInput.val('');
    }
    
    window.clearParentSelection = function() {
        parentIdInput.val('');
        searchInput.val('');
        selectedBadgeContainer.empty();
    };
    
    // Sembunyikan dropdown saat klik di luar
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#parent_search, #search_results').length) {
            searchResults.removeClass('show').empty();
        }
    });
    
    // Fokus input, tampilkan dropdown jika ada hasil
    searchInput.on('focus', function() {
        if (searchResults.children().length > 0) {
            searchResults.addClass('show');
        }
    });
    
    // Prevent form submit ganda
    $('#akunForm').on('submit', function() {
        const btn = $('#submitBtn');
        btn.prop('disabled', true);
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');
    });
    
    function escapeHtml(str) {
        return $('<div>').text(str).html();
    }
    
    // Jika sudah ada parent_id (edit), tampilkan badge
    @if(old('parent_id', $akun->parent_id))
        const parentText = $(searchInput).val();
        if (parentText) showSelectedBadge(parentText);
    @endif
});
</script>
@endsection
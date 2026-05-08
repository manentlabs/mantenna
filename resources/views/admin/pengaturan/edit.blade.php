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
        @include('layouts.menu-admin')
    </div>

    {{-- Main Content --}}
    <div class="col-lg-9 col-md-8">
        <div class="ck-wrapper">

            {{-- ════════════════ PAGE HEADER ════════════════ --}}
            <div class="ck-header">
                <div class="ck-header-left">
                    <div class="ck-header-icon">
                        <i class="bi bi-gear"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Pengaturan Website</h1>
                        <p class="ck-subtitle">Kelola identitas dan tampilan website koperasi</p>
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

            {{-- Error Messages (server validation) --}}
            @if ($errors->any())
            <div class="ck-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terjadi Kesalahan!</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- ════════════════ FORM CARD ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header">
                    <span class="ck-card-title">
                        <i class="bi bi-sliders2"></i> Form Pengaturan Website
                    </span>
                </div>
                <div class="ck-form-container">
                    <form method="POST" action="{{ route('admin.pengaturan.update', $pengaturan->id) }}"
                          enctype="multipart/form-data" id="pengaturanForm">
                        @csrf
                        @method('PUT')

                        {{-- FORM GRID --}}
                        <div class="ck-form-grid">

                            {{-- Nama Koperasi --}}
                            <div class="ck-form-group">
                                <label class="ck-label required">Nama Koperasi</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-building"></i></span>
                                    <input type="text" name="nama_koperasi" class="ck-input"
                                           value="{{ old('nama_koperasi', $pengaturan->nama_koperasi) }}" required>
                                </div>
                                @error('nama_koperasi')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nama Ketua --}}
                            <div class="ck-form-group">
                                <label class="ck-label required">Nama Ketua</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" name="nama_ketua" class="ck-input"
                                           value="{{ old('nama_ketua', $pengaturan->nama_ketua) }}" required>
                                </div>
                                @error('nama_ketua')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Alamat Koperasi (full width) --}}
                            <div class="ck-form-group full-width">
                                <label class="ck-label required">Alamat Koperasi</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-geo-alt"></i></span>
                                    <textarea name="alamat_koperasi" class="ck-input" rows="3"
                                              required>{{ old('alamat_koperasi', $pengaturan->alamat_koperasi) }}</textarea>
                                </div>
                                @error('alamat_koperasi')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nama Website --}}
                            <div class="ck-form-group">
                                <label class="ck-label required">Nama Website</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-globe"></i></span>
                                    <input type="text" name="nama_website" class="ck-input"
                                           value="{{ old('nama_website', $pengaturan->nama_website) }}" required>
                                </div>
                                @error('nama_website')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Logo Website --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Logo Website</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-image"></i></span>
                                    <input type="file" name="logo_website" class="ck-input" accept="image/*">
                                </div>
                                @if($pengaturan->logo_website)
                                    <div class="ck-image-preview mt-2">
                                        <img src="{{ asset($pengaturan->logo_website) }}" alt="Logo Website">
                                        <small class="ck-hint d-block mt-1">Preview saat ini</small>
                                    </div>
                                @endif
                                <small class="ck-hint">Format: JPG, PNG. Kosongkan jika tidak ingin mengubah.</small>
                                @error('logo_website')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Logo Koperasi --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Logo Koperasi</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-image"></i></span>
                                    <input type="file" name="logo_koperasi" class="ck-input" accept="image/*">
                                </div>
                                @if($pengaturan->logo_koperasi)
                                    <div class="ck-image-preview mt-2">
                                        <img src="{{ asset($pengaturan->logo_koperasi) }}" alt="Logo Koperasi">
                                        <small class="ck-hint d-block mt-1">Preview saat ini</small>
                                    </div>
                                @endif
                                <small class="ck-hint">Format: JPG, PNG. Kosongkan jika tidak ingin mengubah.</small>
                                @error('logo_koperasi')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- FORM ACTIONS --}}
                        <div class="ck-form-actions">
                            <a href="{{ route('admin.pengaturan.index') }}" class="ck-btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="ck-btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle"></i> Simpan Perubahan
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
.ck-alert-error {
    background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444;
    padding: 0.75rem 1rem; border-radius: var(--radius-sm);
    font-size: 0.875rem;
}
.ck-alert-close { margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer; }
.ck-alert-error ul { padding-left: 1.25rem; margin: 0.5rem 0 0; }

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
    background: var(--surface);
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
input[type="color"].ck-input {
    min-height: 38px;
    padding: 2px;
}
textarea.ck-input { resize: vertical; }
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

/* Image preview */
.ck-image-preview img {
    max-height: 100px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border2);
    padding: 0.25rem;
    background: var(--surface2);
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
}
</style>

<script>
document.getElementById('pengaturanForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
});
</script>
@endsection
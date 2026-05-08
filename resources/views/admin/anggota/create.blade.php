@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

@extends('layouts.app')
@section('content')
<style>
/* ── BACKGROUND UNGU LEMBUT (SAMA DENGAN BENDAHARA) ── */
body, .container-fluid, .row, .col-lg-9, .col-md-8, main, [role="main"], .content-wrapper, #content, #main-content {
    background: #ede9fe !important;
}
.container-fluid { padding: 0 !important; }
.row { margin: 0 !important; }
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
            <div class="db-wrapper">

                {{-- ════════════════ PAGE HEADER ════════════════ --}}
                <div class="db-header">
                    <div class="db-header-left">
                        <div class="db-header-icon">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <div>
                            <h1 class="db-title">{{ isset($anggota) ? 'Edit' : 'Tambah' }} Anggota</h1>
                            <p class="db-subtitle">Form {{ isset($anggota) ? 'edit' : 'tambah' }} data anggota koperasi</p>
                        </div>
                    </div>
                </div>

                {{-- ════════════════ FORM CARD ════════════════ --}}
                <div class="db-card">
                    <div class="db-card-body">
                        <form method="POST" 
                              action="{{ isset($anggota) ? route('admin.anggota.update', $anggota->id) : route('admin.anggota.store') }}"
                              id="anggotaForm">
                            @csrf
                            @if(isset($anggota)) @method('PUT') @endif

                            {{-- Informasi Anggota --}}
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="bi bi-person-badge"></i>
                                    Informasi Anggota
                                </h5>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="tanggal_gabung" class="form-label required">Tanggal Masuk</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-calendar-plus"></i></span>
                                            <input type="date" name="tanggal_gabung" id="tanggal_gabung"
                                                class="form-control @error('tanggal_gabung') is-invalid @enderror"
                                                value="{{ old('tanggal_gabung', $anggota->tanggal_gabung ?? '') }}">
                                        </div>
                                        @error('tanggal_gabung')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="no_anggota" class="form-label required">No Anggota</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                            <input type="text" name="no_anggota" id="no_anggota"
                                                class="form-control @error('no_anggota') is-invalid @enderror" 
                                                placeholder="Masukkan nomor anggota"
                                                value="{{ old('no_anggota', $anggota->no_anggota ?? '') }}" required>
                                        </div>
                                        @error('no_anggota')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nama" class="form-label required">Nama Lengkap</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" name="nama" id="nama"
                                                class="form-control @error('nama') is-invalid @enderror" 
                                                placeholder="Masukkan nama lengkap"
                                                value="{{ old('nama', $anggota->nama ?? '') }}" required>
                                        </div>
                                        @error('nama')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="no_hp" class="form-label required">No Handphone</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                            <input type="text" name="no_hp" id="no_hp"
                                                class="form-control @error('no_hp') is-invalid @enderror" 
                                                placeholder="Masukkan nomor handphone"
                                                value="{{ old('no_hp', $anggota->no_hp ?? '') }}" required>
                                        </div>
                                        @error('no_hp')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="kecamatan" class="form-label required">Kecamatan</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                            <select id="kecamatan" name="kecamatan" class="form-select" required>
                                                <option value="">Pilih Kecamatan</option>
                                                @foreach($kecamatans as $k)
                                                    <option value="{{ $k->kecamatan }}" 
                                                        {{ old('kecamatan', $anggota->kecamatan ?? '') == $k->kecamatan ? 'selected' : '' }}>
                                                        {{ $k->kecamatan }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('kecamatan')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="desa" class="form-label required">Desa</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-geo"></i></span>
                                            <select id="desa" name="desa" class="form-select" required>
                                                <option value="">Pilih Desa</option>
                                                @if(isset($desas) && count($desas) > 0)
                                                    @foreach($desas as $d)
                                                        <option value="{{ $d->desa }}" 
                                                            {{ old('desa', $anggota->desa ?? '') == $d->desa ? 'selected' : '' }}>
                                                            {{ $d->desa }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        @error('desa')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="alamat" class="form-label required">Alamat Lengkap</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-map"></i></span>
                                            <textarea name="alamat" id="alamat" 
                                                class="form-control @error('alamat') is-invalid @enderror" 
                                                placeholder="Masukkan alamat lengkap" 
                                                rows="3" required>{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
                                        </div>
                                        @error('alamat')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="form-actions">
                                <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>{{-- /.db-wrapper --}}
        </div>{{-- /.col-lg-9 --}}
    </div>{{-- /.row --}}
</div>{{-- /.container-fluid --}}

<style>
/* ========== RESET & SCOPE (SAMA DENGAN DASHBOARD BENDAHARA) ========== */
.db-wrapper {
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

/* Header */
.db-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    box-shadow: 0 1px 6px rgba(139,92,246,.08);
}
.db-header-left { display: flex; align-items: center; gap: 1rem; }
.db-header-icon {
    width: 48px; height: 48px;
    background: var(--acc-dim);
    border: 1px solid var(--acc-bdr);
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: var(--acc);
}
.db-title { font-size: 1.15rem; font-weight: 700; color: rgba(46,26,110,.95); margin:0; }
.db-subtitle { font-size: 0.8rem; color: var(--muted); margin: 0.2rem 0 0; }

/* Card */
.db-card {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(139,92,246,.06);
}
.db-card-body { padding: 1.75rem; }

/* Form Elements */
.form-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--border);
}
.section-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--acc);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border-left: 3px solid var(--acc);
    padding-left: 0.75rem;
}
.section-title i { font-size: 1.1rem; }

.form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.85rem;
    color: var(--text);
}
.form-label.required::after {
    content: '*';
    color: #dc3545;
    margin-left: 0.25rem;
}
.input-group {
    display: flex;
    align-items: stretch;
    width: 100%;
}
.input-group-text {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-right: none;
    border-radius: var(--radius-sm) 0 0 var(--radius-sm);
    color: var(--acc);
    padding: 0 0.9rem;
}
.form-control, .form-select {
    flex: 1;
    padding: 0.6rem 0.9rem;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 0.85rem;
    background: var(--surface);
    color: var(--text);
    transition: all 0.2s;
}
.form-control:focus, .form-select:focus {
    outline: none;
    border-color: var(--acc);
    box-shadow: 0 0 0 2px var(--acc-dim);
}
.input-group .form-control, 
.input-group .form-select {
    border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
    border-left: none;
}
textarea.form-control {
    border-left: 1px solid var(--border);
    border-radius: var(--radius-sm);
}
.invalid-feedback {
    color: #dc3545;
    font-size: 0.75rem;
    margin-top: 0.4rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
}
.invalid-feedback::before {
    content: "⚠️";
    font-size: 0.7rem;
}

/* Tombol Aksi */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    margin-top: 1rem;
}
.btn {
    padding: 0.6rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border: none;
    transition: all 0.2s;
    cursor: pointer;
    text-decoration: none;
}
.btn-primary {
    background: var(--acc);
    color: white;
}
.btn-primary:hover {
    background: #6d28d9;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(124,58,237,0.3);
}
.btn-secondary {
    background: var(--surface2);
    color: var(--muted);
    border: 1px solid var(--border);
}
.btn-secondary:hover {
    background: var(--border);
    color: var(--text);
}

/* Responsive */
@media (max-width: 767px) {
    .db-wrapper { padding: 5rem 0.75rem 2rem; }
    .db-card-body { padding: 1.25rem; }
    .form-actions { flex-direction: column; }
    .form-actions .btn { justify-content: center; width: 100%; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ========== SWEETALERT NOTIFIKASI ==========
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Ada kesalahan pada form Anda. Silakan periksa kembali.',
                confirmButtonColor: '#7c3aed'
            });
        @endif

        // ========== CEK KECAMATAN & DESA (AJAX) ==========
        const kecamatanSelect = document.getElementById('kecamatan');
        const desaSelect = document.getElementById('desa');

        if(kecamatanSelect && desaSelect) {
            kecamatanSelect.addEventListener('change', function() {
                const kecamatan = this.value;
                if(kecamatan) {
                    desaSelect.disabled = false;
                    fetch(`/admin/anggota/desa-by-kecamatan?kecamatan=${encodeURIComponent(kecamatan)}`)
                        .then(response => response.json())
                        .then(data => {
                            desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
                            data.forEach(desa => {
                                const option = document.createElement('option');
                                option.value = desa.desa;
                                option.textContent = desa.desa;
                                if(desa.desa === "{{ old('desa', $anggota->desa ?? '') }}") {
                                    option.selected = true;
                                }
                                desaSelect.appendChild(option);
                            });
                        })
                        .catch(() => {
                            desaSelect.innerHTML = '<option value="">Gagal memuat desa</option>';
                        });
                } else {
                    desaSelect.disabled = true;
                    desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
                }
            });

            // Trigger perubahan pertama jika ada nilai kecamatan lama
            if(kecamatanSelect.value) {
                kecamatanSelect.dispatchEvent(new Event('change'));
            }
        }

        // ========== MENCEGAH SUBMIT GANDA ==========
        const formAnggota = document.getElementById('anggotaForm');
        if(formAnggota) {
            formAnggota.addEventListener('submit', function(e) {
                const submitBtn = formAnggota.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            });
        }
    });
</script>
@endsection
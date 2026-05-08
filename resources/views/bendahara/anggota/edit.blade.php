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
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">{{ isset($anggota) ? 'Edit' : 'Tambah' }} Anggota</h1>
                        <p class="ck-subtitle">Form {{ isset($anggota) ? 'edit' : 'tambah' }} anggota koperasi</p>
                    </div>
                </div>
            </div>

            {{-- Flash messages & errors (SweetAlert will show anyway) --}}
            @if(session('success'))
            <div class="ck-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            @if ($errors->any())
            <div class="ck-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terjadi Kesalahan</strong>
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
                        <i class="bi bi-person-badge"></i> Informasi Anggota
                    </span>
                </div>
                <div class="ck-form-container">
                    <form method="POST" 
                          action="{{ isset($anggota) ? route('bendahara.anggota.update', $anggota->id) : route('bendahara.anggota.store') }}"
                          id="anggotaForm">
                        @csrf
                        @if(isset($anggota)) @method('PUT') @endif

                        {{-- FORM GRID --}}
                        <div class="ck-form-grid">
                            <!-- Tanggal Masuk -->
                            <div class="ck-form-group">
                                <label for="tanggal_gabung" class="ck-label required">Tanggal Masuk</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-calendar-plus"></i></span>
                                    <input type="date" name="tanggal_gabung" id="tanggal_gabung"
                                           class="ck-input @error('tanggal_gabung') is-invalid @enderror"
                                           value="{{ old('tanggal_gabung', $anggota->tanggal_gabung ?? '') }}">
                                </div>
                                @error('tanggal_gabung')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- No Anggota -->
                            <div class="ck-form-group">
                                <label for="no_anggota" class="ck-label required">No Anggota</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="no_anggota" id="no_anggota"
                                           class="ck-input @error('no_anggota') is-invalid @enderror"
                                           placeholder="Masukkan nomor anggota"
                                           value="{{ old('no_anggota', $anggota->no_anggota ?? '') }}" required>
                                </div>
                                @error('no_anggota')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama -->
                            <div class="ck-form-group">
                                <label for="nama" class="ck-label required">Nama</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama" id="nama"
                                           class="ck-input @error('nama') is-invalid @enderror"
                                           placeholder="Masukkan nama lengkap"
                                           value="{{ old('nama', $anggota->nama ?? '') }}" required>
                                </div>
                                @error('nama')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- No Handphone -->
                            <div class="ck-form-group">
                                <label for="no_hp" class="ck-label required">No Handphone</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-phone"></i></span>
                                    <input type="text" name="no_hp" id="no_hp"
                                           class="ck-input @error('no_hp') is-invalid @enderror"
                                           placeholder="Masukkan nomor handphone"
                                           value="{{ old('no_hp', $anggota->no_hp ?? '') }}" required>
                                </div>
                                @error('no_hp')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Kecamatan -->
                            <div class="ck-form-group">
                                <label for="kecamatan" class="ck-label required">Kecamatan</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-geo-alt"></i></span>
                                    <select id="kecamatan" name="kecamatan" class="ck-input" required>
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
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Desa -->
                            <div class="ck-form-group">
                                <label for="desa" class="ck-label required">Desa</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-geo"></i></span>
                                    <select id="desa" name="desa" class="ck-input" {{ old('desa', $anggota->desa ?? '') ? '' : 'disabled' }} required>
                                        <option value="">Pilih Desa</option>
                                        @if(isset($desas))
                                            @foreach($desas as $d)
                                                <option value="{{ $d->desa }}" {{ (old('desa', $anggota->desa ?? '') == $d->desa) ? 'selected' : '' }}>
                                                    {{ $d->desa }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                @error('desa')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Alamat -->
                            <div class="ck-form-group full-width">
                                <label for="alamat" class="ck-label required">Alamat</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-map"></i></span>
                                    <textarea name="alamat" id="alamat" class="ck-input" rows="3"
                                              placeholder="Masukkan alamat" required>{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
                                </div>
                                @error('alamat')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Anggota -->
                            <div class="ck-form-group">
                                <label for="status" class="ck-label required">Status Anggota</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-info-circle"></i></span>
                                    <select name="status" id="status" class="ck-input" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="aktif" {{ old('status', $anggota->status ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ old('status', $anggota->status ?? '') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                </div>
                                @error('status')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal Keluar -->
                            <div class="ck-form-group">
                                <label for="tanggal_keluar" class="ck-label">Tanggal Keluar</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-calendar-x"></i></span>
                                    <input type="date" name="tanggal_keluar" id="tanggal_keluar"
                                           class="ck-input @error('tanggal_keluar') is-invalid @enderror"
                                           value="{{ old('tanggal_keluar', $anggota->tanggal_keluar ?? '') }}">
                                </div>
                                <small class="ck-hint">Kosongkan jika masih menjadi anggota aktif.</small>
                                @error('tanggal_keluar')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- FORM ACTIONS --}}
                        <div class="ck-form-actions">
                            <a href="{{ route('bendahara.anggota.index') }}" class="ck-btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="ck-btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle"></i> {{ isset($anggota) ? 'Update' : 'Simpan' }}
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
.ck-alert-success, .ck-alert-error {
    padding: 0.75rem 1rem;
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
    border-left: 4px solid;
}
.ck-alert-success { background: #dcfce7; color: #166534; border-left-color: #16a34a; }
.ck-alert-error   { background: #fee2e2; color: #991b1b; border-left-color: #ef4444; }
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
textarea.ck-input { resize: vertical; }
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // SweetAlert untuk success dari session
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

        // SweetAlert untuk error validasi
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Ada kesalahan pada form Anda. Silakan periksa kembali.',
                confirmButtonColor: '#7c3aed'
            });
        @endif

        // Mencegah submit ganda
        const form = document.getElementById('anggotaForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('#submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            });
        }

        // Logika kecamatan & desa (dropdown dependen)
        const kecamatanSelect = document.getElementById('kecamatan');
        const desaSelect = document.getElementById('desa');

        function loadDesa(kecamatan) {
            if (kecamatan) {
                desaSelect.disabled = false;
                fetch(`{{ url('get-desa') }}/${encodeURIComponent(kecamatan)}`)
                    .then(response => response.json())
                    .then(data => {
                        desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
                        data.forEach(desa => {
                            const option = document.createElement('option');
                            option.value = desa.desa;
                            option.textContent = desa.desa;
                            desaSelect.appendChild(option);
                        });
                        // Set nilai lama jika ada
                        @if(old('desa', $anggota->desa ?? ''))
                            desaSelect.value = "{{ old('desa', $anggota->desa ?? '') }}";
                        @endif
                    })
                    .catch(() => {
                        desaSelect.innerHTML = '<option value="">Gagal memuat desa</option>';
                    });
            } else {
                desaSelect.disabled = true;
                desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
            }
        }

        if (kecamatanSelect) {
            kecamatanSelect.addEventListener('change', function() {
                loadDesa(this.value);
            });
            // Trigger awal jika ada kecamatan terpilih (edit)
            const initialKecamatan = kecamatanSelect.value;
            if (initialKecamatan) {
                loadDesa(initialKecamatan);
            } else {
                desaSelect.disabled = true;
            }
        }
    });
</script>
@endsection
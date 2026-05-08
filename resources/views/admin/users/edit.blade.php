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
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Edit User</h1>
                        <p class="ck-subtitle">Perbarui data akun user</p>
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
                        <i class="bi bi-person-badge"></i> Form Edit User
                    </span>
                </div>
                <div class="ck-form-container">
                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" id="userForm">
                        @csrf
                        @method('PUT')

                        {{-- FORM GRID --}}
                        <div class="ck-form-grid">

                            {{-- Pencarian Nama Anggota (Autocomplete) --}}
                            <div class="ck-form-group full-width">
                                <label class="ck-label required">Nama Lengkap</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-person"></i></span>
                                    <input type="text" id="nama_anggota" class="ck-input"
                                           placeholder="Cari nama anggota (min 2 karakter)" autocomplete="off"
                                           value="{{ old('name', $user->name) }}">
                                </div>
                                <input type="hidden" name="anggota_id" id="anggota_id"
                                       value="{{ old('anggota_id', $user->anggota_id) }}">
                                <input type="hidden" name="name" id="name_input"
                                       value="{{ old('name', $user->name) }}">
                                <div id="anggotaResult" class="list-group position-absolute w-100 shadow d-none"
                                     style="z-index: 1000; max-height: 300px; overflow-y: auto;"></div>
                                <small class="ck-hint">
                                    <i class="bi bi-info-circle"></i> Ketik minimal 2 karakter untuk mencari anggota
                                </small>
                                @error('name')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Username --}}
                            <div class="ck-form-group">
                                <label class="ck-label required">Username</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-person-circle"></i></span>
                                    <input type="text" name="username" class="ck-input"
                                           placeholder="Username untuk login"
                                           value="{{ old('username', $user->username) }}" required>
                                </div>
                                @error('username')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="ck-form-group">
                                <label class="ck-label required">Alamat Email</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="ck-input"
                                           placeholder="contoh@email.com"
                                           value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Role --}}
                            <div class="ck-form-group">
                                <label class="ck-label required">Role / Hak Akses</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-shield-lock"></i></span>
                                    <select name="role_id" class="ck-select" required>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('role_id')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Status Akun</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-toggle-on"></i></span>
                                    <select name="is_active" class="ck-select">
                                        <option value="1" {{ old('is_active', $user->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ old('is_active', $user->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                </div>
                                @error('is_active')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password (opsional) --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Password Baru</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="password" class="ck-input"
                                           placeholder="Kosongkan jika tidak ingin mengubah">
                                    <button type="button" class="ck-password-toggle">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Konfirmasi Password Baru</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-shield-check"></i></span>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="ck-input"
                                           placeholder="Ulangi password baru">
                                    <button type="button" class="ck-password-toggle">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <small class="ck-hint">Isi hanya jika ingin mengganti password</small>
                            </div>
                        </div>

                        {{-- FORM ACTIONS --}}
                        <div class="ck-form-actions">
                            <a href="{{ route('admin.users.index') }}" class="ck-btn-secondary">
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
   CK-WRAPPER – gaya identik dengan tema ungu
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
.ck-input, .ck-select {
    width: 100%;
    border: none;
    padding: 0.6rem 0.75rem;
    font-size: 0.84rem;
    color: var(--text);
    background: var(--surface);
    outline: none;
}
.ck-select { cursor: pointer; }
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

/* Password Toggle */
.ck-password-toggle {
    background: transparent;
    border: none;
    padding: 0 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--muted);
    cursor: pointer;
    transition: color 0.2s;
    font-size: 1rem;
}
.ck-password-toggle:hover {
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

/* Autocomplete dropdown */
#anggotaResult {
    background: var(--surface);
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    margin-top: 2rem;
}
.list-group-item {
    padding: 0.6rem 1rem;
    cursor: pointer;
    border-bottom: 1px solid var(--border);
    transition: background 0.1s;
}
.list-group-item:hover {
    background: var(--surface2);
}
.list-group-item:last-child {
    border-bottom: none;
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
document.addEventListener('DOMContentLoaded', function () {
    // ========== AUTOCOMPLETE ANGGOTA ==========
    const input   = document.getElementById('nama_anggota');
    const result  = document.getElementById('anggotaResult');
    const hiddenId = document.getElementById('anggota_id');
    const hiddenName = document.getElementById('name_input');

    input.addEventListener('keyup', function () {
        const keyword = this.value;

        // Reset hidden values
        hiddenId.value = '';
        hiddenName.value = '';

        if (keyword.length < 2) {
            result.classList.add('d-none');
            result.innerHTML = '';
            return;
        }

        fetch(`{{ route('admin.anggota.search') }}?q=${keyword}`)
            .then(res => res.json())
            .then(data => {
                result.innerHTML = '';
                if (!data.length) {
                    result.innerHTML = '<div class="list-group-item text-muted">Tidak ada hasil</div>';
                    result.classList.remove('d-none');
                    return;
                }
                data.forEach(item => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'list-group-item list-group-item-action';
                    btn.innerHTML = `<strong>${item.no_anggota}</strong> <span class="text-muted"> - ${item.nama}</span>`;
                    btn.onclick = () => {
                        input.value = item.nama;
                        hiddenId.value = item.id;
                        hiddenName.value = item.nama;
                        result.classList.add('d-none');
                    };
                    result.appendChild(btn);
                });
                result.classList.remove('d-none');
            })
            .catch(err => {
                console.error('Error fetching anggota:', err);
                result.classList.add('d-none');
            });
    });

    // If user types manually, update hidden name accordingly (fallback)
    input.addEventListener('change', function() {
        if (this.value && !hiddenName.value) {
            hiddenName.value = this.value;
        }
    });

    document.addEventListener('click', function (e) {
        if (!input.contains(e.target) && !result.contains(e.target)) {
            result.classList.add('d-none');
        }
    });

    // ========== PASSWORD TOGGLE ==========
    document.querySelectorAll('.ck-password-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.closest('.ck-input-group').querySelector('input');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });

    // ========== FORM VALIDATION ==========
    const form = document.getElementById('userForm');
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirmation');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        // Nama harus dipilih
        if (!hiddenName.value || hiddenName.value.trim() === '') {
            e.preventDefault();
            alert('Silakan pilih nama anggota dari daftar!');
            input.focus();
            return false;
        }

        // Jika password diisi, lakukan validasi
        if (password.value || passwordConfirm.value) {
            if (password.value.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                password.focus();
                return false;
            }
            if (password.value !== passwordConfirm.value) {
                e.preventDefault();
                alert('Password dan Konfirmasi Password tidak cocok!');
                passwordConfirm.focus();
                return false;
            }
        }

        // Loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    });
});
</script>
@endsection
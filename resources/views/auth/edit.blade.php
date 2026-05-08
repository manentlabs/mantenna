@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 mb-4">
            @php $roleName = strtolower(Auth::user()->role->name ?? ''); @endphp

			@if($roleName === 'admin')
				@include('layouts.menu-admin')
			@elseif($roleName === 'bendahara')
				@include('layouts.menu-bendahara')
			@else
				@include('layouts.menu-anggota')
			@endif
        </div>

        <!-- Content -->
        <div class="col-lg-9 col-md-8">
            <div class="page-container">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="header-content">
                        <div class="header-title">
                            <div class="icon-wrapper">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div>
                                <h4>Edit User</h4>
                                <p class="text-muted mb-0">Perbarui data akun user</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if (session('success'))
					<div class="alert alert-success">
						<strong><i class="bi bi-check-circle"></i> Berhasil!</strong>
						<p class="mb-0 mt-1">{{ session('success') }}</p>
					</div>
				@endif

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
                    <form method="POST"
                          action="{{ route('manajemen-user.update', $user->id) }}"
                          id="userForm">
                        @csrf
                        @method('PUT')

                        <!-- Informasi Personal -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-person-badge"></i>
                                Update Profile
                            </h5>

                            <div class="row">
                                							
								<div class="col-md-12 mb-4">
                                    <label class="form-label required">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text"
                                               name="username"
                                               class="form-control @error('username') is-invalid @enderror"
                                               placeholder=""
                                               value="{{ old('username', $user->username) }}"
                                               required>
                                    </div>
                                    @error('username')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle"></i> Usermame digunakan untuk login
                                    </small>
                                </div>
								
                            </div>
                        </div>

                        <!-- Keamanan -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-lock"></i>
                                Keamanan Akun
                            </h5>

                            <!-- Password -->
							<div class="row">
								<div class="col-md-6 mb-4">
									<label class="form-label">Password</label>
									<div class="input-group password-input-group">
										<span class="input-group-text">
											<i class="bi bi-lock"></i>
										</span>
										<input type="password"
											   name="password"
											   id="password"
											   class="form-control @error('password') is-invalid @enderror"
											   placeholder="Kosongkan jika tidak ingin mengubah">
										<button type="button" class="password-toggle">
											<i class="bi bi-eye"></i>
										</button>
									</div>
									@error('password')
										<div class="invalid-feedback d-block">{{ $message }}</div>
									@enderror
								</div>

								<!-- Konfirmasi Password -->
								<div class="col-md-6 mb-4">
									<label class="form-label">Konfirmasi Password</label>
									<div class="input-group password-input-group">
										<span class="input-group-text">
											<i class="bi bi-shield-check"></i>
										</span>
										<input type="password"
											   name="password_confirmation"
											   id="password_confirmation"
											   class="form-control"
											   placeholder="Kosongkan jika tidak mengubah">
										<button type="button" class="password-toggle">
											<i class="bi bi-eye"></i>
										</button>
									</div>
									<small class="text-muted">
										<i class="bi bi-info-circle"></i>
										Isi hanya jika ingin mengganti password
									</small>
								</div>
							</div>
						</div>
						
                        <!-- Actions -->
                        <div class="form-actions justify-content-end">
                            <button type="submit" class="btn btn-success" id="submitBtn">
                                Update
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* ========== PAGE CONTAINER ========== */
	.page-container {
		max-width: 1100px; /* Opsional: membatasi lebar agar tidak terlalu melar di layar lebar */
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		gap: 1.5rem; /* Memberikan jarak antar elemen ke bawah */
		padding-top: 1.5rem;
	}

    /* ========== BREADCRUMB ========== */
    .breadcrumb {
        background: white;
        padding: 0.875rem 1.25rem;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        font-size: 0.875rem;
    }

    .breadcrumb-item a {
        color: #20c997;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }

    .breadcrumb-item a:hover {
        color: #17a085;
    }

    .breadcrumb-item.active {
        color: #7f8c8d;
    }

    /* ========== PAGE HEADER ========== */
    .page-header {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .header-content {
        display: flex;
        align-items: center;
    }

    .header-title {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .icon-wrapper {
        width: 48px;
        height: 48px;
        background: #20c997;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .header-title h4 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
    }

    .header-title p {
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    /* ========== FORM CARD ========== */
    .form-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .form-section {
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #e9ecef;
    }

    .form-section:last-of-type {
        border-bottom: none;
        margin-bottom: 1.5rem;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .section-title i {
        color: #20c997;
        font-size: 1.25rem;
    }

    /* ========== FORM ELEMENTS ========== */
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        font-size: 0.9375rem;
    }

    .form-label.required::after {
        content: '*';
        color: #dc3545;
        margin-left: 0.25rem;
    }

    .input-group {
        position: relative;
        display: flex;
        align-items: stretch;
    }

    .input-icon {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #7f8c8d;
        z-index: 10;
        pointer-events: none;
    }

    .form-control,
    .form-select {
        padding: 0.75rem 1rem 0.75rem 1rem;
        border: 1.5px solid #dfe4ea;
        border-radius: 10px;
        font-size: 0.9375rem;
        transition: all 0.2s ease;
        background: #fafbfc;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.1);
        background: white;
        outline: none;
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .form-text {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.8125rem;
    }

    .form-text i {
        font-size: 0.75rem;
    }

    /* ========== PASSWORD INPUT ========== */
    .password-input-group {
        position: relative;
        display: flex;
        align-items: stretch;
    }

    .password-input-group .form-control {
        padding-right: 3.5rem;
    }

    .password-toggle {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 45px;
        background: transparent;
        border: none;
        color: #7f8c8d;
        cursor: pointer;
        z-index: 10;
        transition: color 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .password-toggle:hover {
        color: #20c997;
    }

    .password-toggle i {
        font-size: 1.125rem;
    }

    /* ========== PASSWORD STRENGTH ========== */
    .password-strength {
        display: none;
    }

    .password-strength.active {
        display: block;
    }

    .strength-meter {
        height: 4px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .strength-meter-fill {
        height: 100%;
        width: 0;
        transition: all 0.3s ease;
        border-radius: 10px;
    }

    .strength-meter-fill[data-strength="1"] {
        width: 25%;
        background: #dc3545;
    }

    .strength-meter-fill[data-strength="2"] {
        width: 50%;
        background: #ffc107;
    }

    .strength-meter-fill[data-strength="3"] {
        width: 75%;
        background: #20c997;
    }

    .strength-meter-fill[data-strength="4"] {
        width: 100%;
        background: #198754;
    }

    .strength-text {
        font-size: 0.8125rem;
        color: #7f8c8d;
    }

    .strength-label {
        font-weight: 600;
    }

    /* ========== PASSWORD REQUIREMENTS ========== */
    .password-requirements {
        background: #f8fafb;
        padding: 1.25rem;
        border-radius: 10px;
        border: 1px solid #e9ecef;
    }

    .password-requirements p {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .requirements-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
    }

    .requirements-list li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #7f8c8d;
        transition: color 0.2s ease;
    }

    .requirements-list li i {
        font-size: 0.625rem;
    }

    .requirements-list li.valid {
        color: #198754;
    }

    .requirements-list li.valid i::before {
        content: "\f26b";
        font-family: "bootstrap-icons";
    }

    /* ========== FORM ACTIONS ========== */
    .form-actions {
        display: flex;
        gap: 1rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e9ecef;
    }

    .form-actions .btn {
        padding: 0.75rem 1.75rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9375rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-primary {
        background: #20c997;
        color: white;
    }

    .btn-primary:hover {
        background: #17a085;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
    }

    .btn-secondary {
        background: #f1f3f5;
        color: #495057;
    }

    .btn-secondary:hover {
        background: #e9ecef;
    }

    /* ========== INVALID FEEDBACK ========== */
    .invalid-feedback {
        color: #dc3545;
        font-size: 0.8125rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .invalid-feedback::before {
        content: "\f33a";
        font-family: "bootstrap-icons";
    }

     /* ========== RESPONSIVE BREAKPOINTS ========== */
    
    /* Tablet (768px - 991px) */
    @media (max-width: 991.98px) {
        .header-content {
            flex-direction: column;
            align-items: stretch;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn-primary {
            width: 100%;
            justify-content: center;
        }

        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }

        .table-card-header {
            flex-direction: column;
            align-items: stretch;
        }

        .table-card-tools {
            width: 100%;
        }

        .search-box {
            width: 100%;
        }

        .search-box input {
            width: 100%;
        }
    }

    /* Mobile (max-width: 767px) */
    @media (max-width: 767.98px) {
        .page-container {
            padding-top: 5rem;
        }

        .page-header {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
        }

        .icon-wrapper {
            width: 40px;
            height: 40px;
            font-size: 1.25rem;
        }

        .header-title {
            gap: 0.75rem;
        }

        .header-title h4 {
            font-size: 1.125rem;
        }

        .header-title p {
            font-size: 0.8125rem;
        }

        .header-actions .btn-primary {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        /* Stats Grid Mobile */
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
            margin-bottom: 1rem !important;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            font-size: 1.25rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .stat-label {
            font-size: 0.8125rem;
        }

        /* Table Card Mobile */
        .table-card {
            border-radius: 8px;
        }

        .table-card-header {
            padding: 1rem;
        }

        .table-card-title {
            font-size: 1rem;
        }

        /* Switch to Card View on Mobile */
        .desktop-view {
            display: none;
        }

        .mobile-view {
            display: block;
            padding: 1rem;
        }

        /* Alert Mobile */
        .alert {
            padding: 0.875rem 1rem;
            margin-bottom: 1rem;
        }

        .alert-content {
            font-size: 0.875rem;
        }

        /* Pagination Mobile */
        .table-card-footer {
            padding: 1rem;
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .pagination-info {
            order: 2;
            margin-top: 0.75rem;
        }

        .pagination-links {
            order: 1;
        }
    }
</style>

<script>

    // ========== PASSWORD TOGGLE ==========
    const passwordToggles = document.querySelectorAll('.password-toggle');
    
    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const inputGroup = this.closest('.password-input-group');
            const input = inputGroup.querySelector('input');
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
		// Validasi username
		const username = document.querySelector('input[name="username"]');
		if (!username.value || username.value.trim() === '') {
			e.preventDefault();
			alert('Username tidak boleh kosong!');
			username.focus();
			return false;
		}

		// Password opsional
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

		submitBtn.disabled = true;
		submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
	});

</script>

@endsection
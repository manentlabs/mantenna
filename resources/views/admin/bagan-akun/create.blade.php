@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 mb-4">
            @include('layouts.menu-admin')
        </div>

        <!-- Content -->
        <div class="col-lg-9 col-md-8">
            <div class="page-container">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="header-content">
                        <div class="header-title">
                            <div class="icon-wrapper">
                                <i class="bi bi-diagram-3-fill"></i>
                            </div>
                            <div>
                                <h4>Tambah Bagan Akun</h4>
                                <p class="text-muted mb-0">Menambahkan akun baru ke dalam bagan akun</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Error -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Terjadi Kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Form -->
                <div class="form-card">
                    <form method="POST" action="{{ route('admin.bagan-akun.store') }}">
                        @csrf

                        <!-- Informasi Akun -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-journal-text"></i>
                                Informasi Akun
                            </h5>

                            <div class="row">
                                <!-- Kode Akun -->
                                <div class="col-md-4 mb-4">
                                    <label class="form-label required">Kode Akun</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-hash"></i>
                                        </span>
                                        <input type="text"
                                               name="kode_akun"
                                               class="form-control @error('kode_akun') is-invalid @enderror"
                                               placeholder="Contoh: 1-1001"
                                               value="{{ old('kode_akun') }}"
                                               required>
                                    </div>
                                    @error('kode_akun')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Nama Akun -->
                                <div class="col-md-8 mb-4">
                                    <label class="form-label required">Nama Akun</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-card-text"></i>
                                        </span>
                                        <input type="text"
                                               name="nama_akun"
                                               class="form-control @error('nama_akun') is-invalid @enderror"
                                               placeholder="Contoh: Kas Besar"
                                               value="{{ old('nama_akun') }}"
                                               required>
                                    </div>
                                    @error('nama_akun')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Tipe Akun -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label required">Tipe Akun</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-layers"></i>
                                        </span>
                                        <select name="tipe_akun"
                                                class="form-select @error('tipe_akun') is-invalid @enderror"
                                                required>
                                            <option value="">-- Pilih Tipe Akun --</option>
                                            <option value="aset" {{ old('tipe_akun')=='aset'?'selected':'' }}>Aset</option>
                                            <option value="kewajiban" {{ old('tipe_akun')=='kewajiban'?'selected':'' }}>Kewajiban</option>
                                            <option value="modal" {{ old('tipe_akun')=='modal'?'selected':'' }}>Modal</option>
                                            <option value="pendapatan" {{ old('tipe_akun')=='pendapatan'?'selected':'' }}>Pendapatan</option>
                                            <option value="beban" {{ old('tipe_akun')=='beban'?'selected':'' }}>Beban</option>
                                        </select>
                                    </div>
                                    @error('tipe_akun')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Akun Induk -->
								<div class="col-md-6 mb-4 parent-search-wrapper">
									<label class="form-label">Akun Induk</label>
									<div class="input-group">
										<span class="input-group-text">
											<i class="bi bi-diagram-2"></i>
										</span>
										<input type="text" 
											   id="parent_search"
											   class="form-control"
											   placeholder="Cari akun induk..."
											   autocomplete="off">
										<input type="hidden" 
											   name="parent_id" 
											   id="parent_id"
											   value="{{ old('parent_id') }}">
									</div>
									<small class="text-muted">
										<i class="bi bi-info-circle"></i>
										Digunakan jika akun ini adalah sub-akun
									</small>
									<!-- Dropdown hasil pencarian -->
									<div id="search_results" class="search-dropdown"></div>
								</div>

                                <!-- Status -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Status Akun</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-toggle-on"></i>
                                        </span>
                                        <select name="is_active" class="form-select">
                                            <option value="1" {{ old('is_active','1')=='1'?'selected':'' }}>Aktif</option>
                                            <option value="0" {{ old('is_active')=='0'?'selected':'' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle"></i>
                                        Akun nonaktif tidak bisa digunakan transaksi
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="form-actions d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.bagan-akun.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Simpan Akun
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
	
	/* ========== SEARCH DROPDOWN ========== */
	.search-dropdown {
		position: absolute;
		top: calc(100% + 0.25rem); /* Jarak dari input group */
		left: 0;
		right: 0;
		background: white;
		border: 1.5px solid #20c997;
		border-radius: 10px;
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
		max-height: 250px;
		overflow-y: auto;
		z-index: 1050; /* Lebih tinggi dari z-index default */
		display: none;
		margin-top: 0;
	}

	.search-dropdown.show {
		display: block;
	}

	.search-dropdown-item {
		padding: 0.75rem 1rem;
		cursor: pointer;
		border-bottom: 1px solid #f1f3f5;
		transition: all 0.2s ease;
	}

	.search-dropdown-item:last-child {
		border-bottom: none;
	}

	.search-dropdown-item:hover {
		background-color: #20c997;
		color: white;
	}

	.search-dropdown-item .item-code {
		font-weight: 600;
		color: #2c3e50;
		font-size: 0.9375rem;
	}

	.search-dropdown-item:hover .item-code,
	.search-dropdown-item:hover .item-name {
		color: white;
	}

	.search-dropdown-item .item-name {
		font-size: 0.875rem;
		color: #7f8c8d;
		margin-top: 0.125rem;
	}

	.search-dropdown-empty {
		padding: 1rem;
		text-align: center;
		color: #7f8c8d;
		font-size: 0.875rem;
	}

	.search-dropdown-loading {
		padding: 1rem;
		text-align: center;
		color: #7f8c8d;
		font-size: 0.875rem;
	}

	.search-dropdown-loading i {
		animation: spin 1s linear infinite;
	}

	@keyframes spin {
		0% { transform: rotate(0deg); }
		100% { transform: rotate(360deg); }
	}

	/* Badge untuk selected item */
	.selected-parent {
		display: inline-flex;
		align-items: center;
		gap: 0.5rem;
		background: #e8f8f5;
		color: #20c997;
		padding: 0.375rem 0.75rem;
		border-radius: 6px;
		font-size: 0.875rem;
		margin-top: 0.5rem;
	}

	.selected-parent .remove-btn {
		background: none;
		border: none;
		color: #20c997;
		cursor: pointer;
		padding: 0;
		font-size: 1rem;
		line-height: 1;
		transition: color 0.2s ease;
	}

	.selected-parent .remove-btn:hover {
		color: #dc3545;
	}

	.parent-search-wrapper {
		position: relative;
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

    /* ========== RESPONSIVE ========== */
    @media (max-width: 767.98px) {
        .form-card {
            padding: 1.5rem 1rem;
        }

        .page-header {
            padding-top: 5rem;
        }

        .icon-wrapper {
            width: 40px;
            height: 40px;
            font-size: 1.25rem;
        }

        .header-title h4 {
            font-size: 1.25rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            width: 100%;
            justify-content: center;
        }

        .requirements-list {
            grid-template-columns: 1fr;
        }
    }
</style>
<script>
$(document).ready(function () {
    let searchTimeout;
    const searchInput = $('#parent_search');
    const parentIdInput = $('#parent_id');
    const searchResults = $('#search_results');
    
    // Search saat mengetik
    searchInput.on('input', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val().trim();
        
        // Jika kurang dari 2 karakter, sembunyikan hasil
        if (query.length < 2) {
            searchResults.removeClass('show').empty();
            return;
        }
        
        // Tampilkan loading
        searchResults.addClass('show').html(`
            <div class="search-dropdown-loading">
                <i class="bi bi-arrow-repeat"></i> Mencari...
            </div>
        `);
        
        // Delay 300ms sebelum search (debounce)
        searchTimeout = setTimeout(function() {
            $.ajax({
                url: '{{ route("admin.bagan-akun.search") }}',
                method: 'GET',
                data: { q: query },
                success: function(data) {
                    displayResults(data);
                },
                error: function() {
                    searchResults.html(`
                        <div class="search-dropdown-empty">
                            <i class="bi bi-exclamation-circle"></i> Gagal memuat data
                        </div>
                    `);
                }
            });
        }, 300);
    });
    
    // Tampilkan hasil pencarian
    function displayResults(data) {
		if (data.length === 0) {
			searchResults.html(`
				<div class="search-dropdown-empty">
					<i class="bi bi-inbox"></i> Tidak ada hasil ditemukan
				</div>
			`);
			return;
		}

		let html = '';
		data.forEach(function(item) {
			html += `
				<div class="search-dropdown-item" data-id="${item.id}" data-text="${item.kode_akun} - ${item.nama_akun}">
					${item.kode_akun} - ${item.nama_akun}
				</div>
			`;
		});

		searchResults.html(html);
	}

    
    // Klik pada hasil pencarian
    $(document).on('click', '.search-dropdown-item', function() {
        const id = $(this).data('id');
        const text = $(this).data('text');
        
        // Set nilai
        parentIdInput.val(id);
        searchInput.val(text);
        
        // Sembunyikan dropdown
        searchResults.removeClass('show').empty();
        
        // Tampilkan badge selected (opsional)
        showSelectedBadge(text);
    });
    
    // Tampilkan badge item terpilih (opsional)
    function showSelectedBadge(text) {
        // Hapus badge lama jika ada
        $('.selected-parent').remove();
        
        // Tambah badge baru
        const badge = `
            <div class="selected-parent">
                <span>${text}</span>
                <button type="button" class="remove-btn" onclick="clearParentSelection()">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>
        `;
        
        searchInput.closest('.col-md-6').find('small').after(badge);
        searchInput.val(''); // Clear input
    }
    
    // Sembunyikan dropdown saat klik di luar
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#parent_search, #search_results').length) {
            searchResults.removeClass('show').empty();
        }
    });
    
    // Focus pada input, tampilkan hasil terakhir
    searchInput.on('focus', function() {
        if (searchResults.children().length > 0) {
            searchResults.addClass('show');
        }
    });
});

// Function untuk clear selection
function clearParentSelection() {
    $('#parent_id').val('');
    $('#parent_search').val('');
    $('.selected-parent').remove();
}
</script>

@endsection
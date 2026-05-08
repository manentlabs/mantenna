@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-md-4 mb-4">
            @include('layouts.menu-admin')
        </div>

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
                                <h4>Bagan Akun</h4>
                                <p class="text-muted mb-0">
                                    Kelola struktur akun keuangan koperasi
                                </p>
                            </div>
                        </div>
                        <div class="header-actions">
                            <a href="{{ route('admin.bagan-akun.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Akun</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Alert -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <div class="alert-content">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Stats -->
				<div class="stats-grid mb-4">
					<div class="stat-card">
						<div class="stat-icon bg-primary">
							<i class="bi bi-list-ol"></i>
						</div>
						<div class="stat-details">
							<span class="stat-value">{{ $totalParent }}</span>
							<span class="stat-label">Akun Induk</span>
						</div>
					</div>
					<div class="stat-card">
						<div class="stat-icon bg-success">
							<i class="bi bi-diagram-2"></i>
						</div>
						<div class="stat-details">
							<span class="stat-value">{{ $totalChildren }}</span>
							<span class="stat-label">Sub Akun</span>
						</div>
					</div>
					<div class="stat-card">
						<div class="stat-icon bg-info">
							<i class="bi bi-diagram-3"></i>
						</div>
						<div class="stat-details">
							<span class="stat-value">{{ $totalAkun }}</span>
							<span class="stat-label">Total Akun</span>
						</div>
					</div>
				</div>

                <!-- Table -->
                <div class="table-card">
                    <div class="table-card-header">
                        <h5 class="table-card-title">
                            <i class="bi bi-table"></i>
                            Daftar Akun
                        </h5>
                        <div class="table-card-tools">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" id="searchInput" class="form-control"
                                       placeholder="Cari kode / nama akun...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive desktop-view">
                        <table class="table table-hover" id="akunTable">
                            <thead>
                                <tr>
                                    <th width="60">No</th>
                                    <th width="140">Kode</th>
                                    <th>Nama Akun</th>
                                    <th width="140">Tipe</th>
                                    <th width="120">Level</th>
                                    <th width="150" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($akuns as $akun)
                                    @include('admin.bagan-akun.partials.row', [
                                        'akun' => $akun,
                                        'level' => 0
                                    ])
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <p>Belum ada akun</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
						
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* ========== BASE STYLES ========== */
    * {
        box-sizing: border-box;
    }
	
	.page-container {
		max-width: 1100px; /* Opsional: membatasi lebar agar tidak terlalu melar di layar lebar */
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		gap: 1.5rem; /* Memberikan jarak antar elemen ke bawah */
		padding-top: 1.5rem;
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
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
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
        flex-shrink: 0;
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

    .header-actions .btn-primary {
        background: #20c997;
        border: none;
        padding: 0.625rem 1.25rem;
        border-radius: 8px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
    }

    .header-actions .btn-primary:hover {
        background: #17a085;
        transform: translateY(-1px);
    }

    /* ========== ALERT ========== */
    .alert {
        border-radius: 10px;
        border: none;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background: #d1f4e0;
        color: #0f5132;
    }

    .alert-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-content i {
        font-size: 1.25rem;
    }

    /* ========== STATS CARDS ========== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        flex-shrink: 0;
    }

    .stat-icon.bg-primary { background: #3b82f6; }
    .stat-icon.bg-success { background: #20c997; }
    .stat-icon.bg-warning { background: #f59e0b; }

    .stat-details {
        display: flex;
        flex-direction: column;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #2c3e50;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #7f8c8d;
        margin-top: 0.25rem;
    }

    /* ========== TABLE CARD ========== */
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .table-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .table-card-title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 600;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-card-tools {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }

    .search-box {
        position: relative;
    }

    .search-box i {
        position: absolute;
        left: 0.875rem;
        top: 50%;
        transform: translateY(-50%);
        color: #7f8c8d;
        font-size: 0.875rem;
    }

    .search-box input {
        padding: 0.5rem 0.875rem 0.5rem 2.5rem;
        border: 1px solid #dfe4ea;
        border-radius: 8px;
        font-size: 0.875rem;
        width: 250px;
        transition: all 0.2s ease;
    }

    .search-box input:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.1);
        outline: none;
    }

    /* ========== DESKTOP TABLE VIEW ========== */
    .desktop-view {
        display: block;
    }

    .mobile-view {
        display: none;
    }

    .table {
        margin: 0;
    }

    .table thead {
        background: #f8fafb;
    }

    .table thead th {
        font-size: 0.8125rem;
        font-weight: 700;
        color: #2c3e50;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.25rem;
        border: none;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        font-size: 0.9375rem;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: #f8fafb;
    }

    .row-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #f1f3f5;
        border-radius: 8px;
        font-weight: 600;
        color: #7f8c8d;
        font-size: 0.875rem;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar-sm {
        width: 36px;
        height: 36px;
        background: #20c997;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .user-name {
        font-weight: 600;
        color: #2c3e50;
    }

    .email-text {
        color: #7f8c8d;
        font-size: 0.875rem;
    }

    /* Badges */
    .badge {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8125rem;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        white-space: nowrap;
    }

    .badge-role {
        background: #e0f2fe;
        color: #0369a1;
    }

    .badge-active {
        background: #d1f4e0;
        color: #0f5132;
    }

    .badge-inactive {
        background: #ffe4e6;
        color: #be123c;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.9375rem;
    }

    .btn-edit {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-edit:hover {
        background: #fbbf24;
        color: white;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #ffe4e6;
        color: #be123c;
    }

    .btn-delete:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-1px);
    }

    /* ========== MOBILE CARD VIEW ========== */
    .user-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .user-card-header {
        padding: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
        border-bottom: 1px solid #f1f3f5;
    }

    .user-card .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
        min-width: 0;
    }

    .user-avatar {
        width: 48px;
        height: 48px;
        background: #20c997;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .user-details {
        flex: 1;
        min-width: 0;
    }

    .user-details h6 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: #2c3e50;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-details .user-email {
        margin: 0.25rem 0 0 0;
        font-size: 0.8125rem;
        color: #7f8c8d;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-status {
        flex-shrink: 0;
    }

    .user-card-body {
        padding: 1rem;
    }

    .user-meta {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .meta-label {
        font-size: 0.875rem;
        color: #7f8c8d;
        font-weight: 500;
    }

    .user-card-footer {
        padding: 1rem;
        background: #f8fafb;
        display: flex;
        gap: 0.5rem;
    }

    .btn-edit-mobile,
    .btn-delete-mobile {
        flex: 1;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-edit-mobile {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-edit-mobile:hover {
        background: #fbbf24;
        color: white;
    }

    .btn-delete-mobile {
        background: #ffe4e6;
        color: #be123c;
    }

    .btn-delete-mobile:hover {
        background: #dc3545;
        color: white;
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dfe4ea;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #7f8c8d;
        margin-bottom: 1rem;
    }

    /* ========== TABLE FOOTER ========== */
    .table-card-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-info {
        font-size: 0.875rem;
        color: #7f8c8d;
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
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 200px;
        }

        .search-box input {
            width: 100%;
        }
    }

    /* Mobile (max-width: 767px) */
    @media (max-width: 767.98px) {
        .page-container {
            padding: 0 0.5rem;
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

        .table-card-tools {
            flex-direction: column;
            gap: 0.5rem;
        }

        .search-box {
            width: 100%;
        }

        .filter-dropdown {
            width: 100%;
        }

        .filter-dropdown button {
            width: 100%;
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

    /* Small Mobile (max-width: 575px) */
    @media (max-width: 575.98px) {
        .page-header {
            padding-top: 5rem;
        }

        .header-title h4 {
            font-size: 1rem;
        }

        .icon-wrapper {
            width: 36px;
            height: 36px;
            font-size: 1.125rem;
        }

        .stat-card {
            padding: 0.875rem;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
        }

        .user-card {
            margin-bottom: 0.75rem;
        }

        .user-card-header {
            padding: 0.875rem;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            font-size: 0.9375rem;
        }

        .user-details h6 {
            font-size: 0.9375rem;
        }

        .user-card-body {
            padding: 0.875rem;
        }

        .user-card-footer {
            padding: 0.875rem;
            flex-direction: column;
        }

        .btn-edit-mobile,
        .btn-delete-mobile {
            width: 100%;
        }
    }

    /* Landscape Mobile Optimization */
    @media (max-width: 767.98px) and (orientation: landscape) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .stat-card {
            padding: 0.75rem;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
        }

        .stat-value {
            font-size: 1.25rem;
        }
    }
</style>
@endsection
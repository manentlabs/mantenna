@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

<!-- Mobile Top Navbar -->
<nav class="sb-mobile-nav d-lg-none">
    <div class="sb-mobile-inner">
        <button class="sb-toggle-btn" id="toggleSidebar" aria-label="Toggle Navigation">
            <i class="bi bi-list"></i>
        </button>
        <div class="sb-mobile-brand">
            @if($pengaturan && $pengaturan->logo_koperasi)
                <img src="{{ asset($pengaturan->logo_koperasi) }}" alt="Logo" style="height:28px;">
            @else
                <span>{{ $pengaturan->nama_koperasi ?? 'Koperasi' }}</span>
            @endif
        </div>
        <div style="width:40px;"></div>
    </div>
</nav>

<!-- Sidebar Overlay -->
<div class="sb-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sb-sidebar">

    <!-- Header -->
    <div class="sb-header">
        <a href="{{ route('dashboard') }}" class="sb-brand">
            <div class="sb-brand-icon">
                @if($pengaturan && $pengaturan->logo_koperasi)
                    <img src="{{ asset($pengaturan->logo_koperasi) }}" alt="Logo" style="height:32px; object-fit:contain;">
                @else
                    <i class="bi bi-hexagon-fill" style="font-size:1.4rem; color:rgba(255,255,255,0.9);"></i>
                @endif
            </div>
            <div class="sb-brand-text">
                <span class="sb-brand-name">{{ $pengaturan->nama_koperasi ?? 'Koperasi' }}</span>
                <span class="sb-brand-sub">{{ $pengaturan->nama_website ?? 'Sistem Pelaporan Keuangan' }}</span>
            </div>
        </a>
    </div>

    <!-- User Profile -->
    <div class="sb-user">
        <div class="sb-user-avatar">
            {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
        </div>
        <div class="sb-user-info">
            <span class="sb-user-name">{{ Auth::user()->name ?? 'Administrator' }}</span>
            <span class="sb-user-status"><i class="bi bi-circle-fill"></i> Online</span>
        </div>
        <a href="{{ route('manajemen-user.edit', Auth::user()->id) }}" class="sb-user-edit" title="Edit Profil">
            <i class="bi bi-pencil-square"></i>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="sb-nav" id="sidebar-nav">

        <a href="{{ route('bendahara.dashboard') }}"
           class="sb-link {{ request()->routeIs('bendahara.dashboard.*') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('bendahara.transaksi.index') }}"
           class="sb-link {{ request()->routeIs('bendahara.transaksi.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i>
            <span>Transaksi</span>
        </a>

        {{-- LAPORAN --}}
        <div class="sb-group">
            <a class="sb-link sb-collapsible {{ request()->routeIs('bendahara.neraca.*','bendahara.arus-kas.*','bendahara.laporan-phu.*','bendahara.alokasi-shu.*') ? '' : 'collapsed' }}"
               data-bs-toggle="collapse" data-bs-target="#laporan-nav" href="#"
               aria-expanded="{{ request()->routeIs('bendahara.neraca.*','bendahara.arus-kas.*','bendahara.laporan-phu.*','bendahara.alokasi-shu.*') ? 'true' : 'false' }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse {{ request()->routeIs('bendahara.neraca.*','bendahara.arus-kas.*','bendahara.laporan-phu.*','bendahara.alokasi-shu.*') ? 'show' : '' }}" id="laporan-nav">
                <li><a href="{{ route('bendahara.neraca.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.neraca.*') ? 'active' : '' }}"><span>Neraca</span></a></li>
                <li><a href="{{ route('bendahara.arus-kas.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.arus-kas.*') ? 'active' : '' }}"><span>Arus Kas</span></a></li>
                <li class="sb-has-sub {{ request()->routeIs('bendahara.laporan-phu.*') ? 'open' : '' }}">
                    <a href="#" class="sb-sublink sb-sublink--toggle"><span>Perhitungan Hasil Usaha</span><i class="bi bi-chevron-right sb-subarrow"></i></a>
                    <ul class="sb-subsub">
                        <li><a href="{{ route('bendahara.laporan-phu.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.laporan-phu.index') ? 'active' : '' }}"><span>Komprehensif</span></a></li>
                        @php $units = \App\Models\Transaksi::whereNotNull('unit_usaha')->distinct()->orderBy('unit_usaha')->pluck('unit_usaha'); @endphp
                        @foreach($units as $unit)
                        <li><a href="{{ route('bendahara.laporan-phu.unit', ['unit' => $unit]) }}" class="sb-sublink {{ request()->route('unit') == $unit ? 'active' : '' }}"><span>{{ ucwords($unit) }}</span></a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="{{ route('bendahara.perubahan-modal.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.perubahan-modal.*') ? 'active' : '' }}"><span>Perubahan Modal</span></a></li>
                <li><a href="{{ route('bendahara.catatan-keuangan.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.catatan-keuangan.*') ? 'active' : '' }}"><span>Catatan Atas Laporan Keuangan</span></a></li>
                <li><a href="{{ route('bendahara.analisa-keuangan.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.analisa-keuangan.*') ? 'active' : '' }}"><span>Analisa Kinerja Keuangan</span></a></li>
                <li><a href="{{ route('bendahara.alokasi-shu.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.alokasi-shu.*') ? 'active' : '' }}"><span>Alokasi SHU</span></a></li>
                <li><a href="{{ route('bendahara.rencana-anggaran.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.rencana-anggaran.*') ? 'active' : '' }}"><span>Realisasi Anggaran</span></a></li>
            </ul>
        </div>

        {{-- BUKU BESAR --}}
        <div class="sb-group">
            <a class="sb-link sb-collapsible collapsed" data-bs-toggle="collapse" data-bs-target="#bukubesar-nav" href="#" aria-expanded="false">
                <i class="bi bi-book"></i>
                <span>Buku Besar</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse {{ request()->routeIs('bendahara.buku-besar.*') ? 'show' : '' }}" id="bukubesar-nav">
                <li><a href="{{ route('bendahara.buku-besar.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.buku-besar.index') ? 'active' : '' }}"><span>Buku Besar Umum</span></a></li>
                <li><a href="{{ route('bendahara.buku-besar-persediaan.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.buku-besar-persediaan.index') ? 'active' : '' }}"><span>Buku Besar Persediaan</span></a></li>
                <li><a href="{{ route('bendahara.buku-besar-hpp.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.buku-besar-hpp.index') ? 'active' : '' }}"><span>Buku Besar HPP</span></a></li>
            </ul>
        </div>

        {{-- SIMPANAN --}}
        <div class="sb-group">
            <a class="sb-link sb-collapsible collapsed" data-bs-toggle="collapse" data-bs-target="#simpanan-nav" href="#" aria-expanded="false">
                <i class="bi bi-piggy-bank"></i>
                <span>Simpanan</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse" id="simpanan-nav">
                <li><a href="{{ route('bendahara.simpanan.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.simpanan.index.*') ? 'active' : '' }}"><span>Rekap Simpanan</span></a></li>
                <li><a href="{{ route('bendahara.simpanan-anggota.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.simpanan-anggota.index.*') ? 'active' : '' }}"><span>Simpanan Per Anggota</span></a></li>
                <li><a href="{{ route('bendahara.tabungan.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.tabungan.*') ? 'active' : '' }}"><span>Rekap Tabungan</span></a></li>
                <li><a href="{{ route('bendahara.tabungan-anggota.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.tabungan-anggota.*') ? 'active' : '' }}"><span>Tabungan Per Anggota</span></a></li>
            </ul>
        </div>

        {{-- PIUTANG --}}
        <div class="sb-group">
            <a class="sb-link sb-collapsible collapsed" data-bs-toggle="collapse" data-bs-target="#piutang-nav" href="#" aria-expanded="false">
                <i class="bi bi-cash"></i>
                <span>Piutang</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse" id="piutang-nav">
                <li><a href="{{ route('bendahara.piutang.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.piutang.*') ? 'active' : '' }}"><span>Rekap Piutang</span></a></li>
                <li><a href="{{ route('bendahara.piutang-anggota.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.piutang-anggota.*') ? 'active' : '' }}"><span>Piutang Per Anggota</span></a></li>
            </ul>
        </div>

        {{-- KONTRIBUSI --}}
        @php
            $kontribusiMenus = [
                ['label' => 'Jasa Simpanan Sukarela',              'slug' => 'jasa-simpanan-sukarela'],
                ['label' => 'Kontribusi Jasa Pinjaman',            'slug' => 'kontribusi-jasa-pinjaman'],
                ['label' => 'Kontribusi Anggota Unit Perdagangan', 'slug' => 'kontribusi-anggota-unit-perdagangan'],
                ['label' => 'Pembayaran SHU Anggota',              'slug' => 'pembayaran-shu-anggota'],
            ];
            $kontribusiActive = request()->routeIs('bendahara.kontribusi.*');
        @endphp
        <div class="sb-group">
            <a class="sb-link sb-collapsible {{ $kontribusiActive ? '' : 'collapsed' }}"
               data-bs-toggle="collapse" data-bs-target="#kontribusi-nav" href="#"
               aria-expanded="{{ $kontribusiActive ? 'true' : 'false' }}">
                <i class="bi bi-people-fill"></i>
                <span>Kontribusi</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse {{ $kontribusiActive ? 'show' : '' }}" id="kontribusi-nav">
                @foreach($kontribusiMenus as $menu)
                <li>
                    <a href="{{ route('bendahara.kontribusi.index', ['jenis' => $menu['slug']]) }}"
                       class="sb-sublink {{ request()->routeIs('bendahara.kontribusi.index') && request('jenis') === $menu['slug'] ? 'active' : '' }}">
                        <span>{{ $menu['label'] }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- DANA SHU --}}
        @php
            use App\Models\PersentaseSHU;
            use Illuminate\Support\Str;
            $danaMenus  = PersentaseSHU::orderBy('id')->get();
            $activeSlug = request()->route('dana');
            $danaActive = $danaMenus->contains(fn($i) => Str::slug($i->keterangan) === $activeSlug);
        @endphp
        <div class="sb-group">
            <a class="sb-link sb-collapsible {{ $danaActive ? '' : 'collapsed' }}"
               data-bs-toggle="collapse" data-bs-target="#dana-shu-nav" href="#"
               aria-expanded="{{ $danaActive ? 'true' : 'false' }}">
                <i class="bi bi-pie-chart-fill"></i>
                <span>Dana SHU</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse {{ $danaActive ? 'show' : '' }}" id="dana-shu-nav">
                @foreach($danaMenus as $item)
                @php $slug = Str::slug($item->keterangan); @endphp
                <li>
                    <a href="{{ route('bendahara.dana-shu.index', $slug) }}"
                       class="sb-sublink {{ $activeSlug === $slug ? 'active' : '' }}">
                        <span>{{ $item->keterangan }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- SETUP --}}
        <div class="sb-group">
            <a class="sb-link sb-collapsible collapsed" data-bs-toggle="collapse" data-bs-target="#pengaturan-nav" href="#" aria-expanded="false">
                <i class="bi bi-sliders"></i>
                <span>Setup</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse" id="pengaturan-nav">
                <li><a href="{{ route('bendahara.pengaturan.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.pengaturan') ? 'active' : '' }}"><span>Data Koperasi</span></a></li>
                <li><a href="{{ route('bendahara.anggota.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.anggota.*') ? 'active' : '' }}"><span>Data Anggota</span></a></li>
                <li><a href="{{ route('bendahara.bagan-akun.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.bagan-akun.*') ? 'active' : '' }}"><span>Bagan Akun</span></a></li>
                <li><a href="{{ route('bendahara.referensi.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.referensi.*') ? 'active' : '' }}"><span>Referensi</span></a></li>
                <li><a href="{{ route('bendahara.persentase-shu.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.persentase-shu.*') ? 'active' : '' }}"><span>Persentase SHU</span></a></li>
            </ul>
        </div>

        {{-- SALDO AWAL --}}
        <div class="sb-group">
            <a class="sb-link sb-collapsible collapsed" data-bs-toggle="collapse" data-bs-target="#saldo-awal-nav" href="#" aria-expanded="false">
                <i class="bi bi-wallet2"></i>
                <span>Saldo Awal</span>
                <i class="bi bi-chevron-down sb-arrow"></i>
            </a>
            <ul class="sb-submenu collapse" id="saldo-awal-nav">
                <li><a href="{{ route('bendahara.akun-awal.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.akun-awal') ? 'active' : '' }}"><span>Akun Awal</span></a></li>
                <li><a href="{{ route('bendahara.simpanan-awal.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.simpanan-awal') ? 'active' : '' }}"><span>Simpanan Awal</span></a></li>
                <li><a href="{{ route('bendahara.tabungan-awal.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.tabungan-awal') ? 'active' : '' }}"><span>Tabungan Awal</span></a></li>
                <li><a href="{{ route('bendahara.piutang-awal.index') }}" class="sb-sublink {{ request()->routeIs('bendahara.piutang-awal') ? 'active' : '' }}"><span>Piutang Awal</span></a></li>
            </ul>
        </div>

    </nav>

    <!-- Footer Logout -->
    <div class="sb-footer">
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
            @csrf
            <button type="submit" class="sb-logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar Sistem</span>
            </button>
        </form>
    </div>

</aside>

<style>
/* ── VARIABLES ──────────────────────────────────────── */
:root {
    --sb-width: 280px;
    --sb-bg: #f3f3ff;
    --sb-header-bg: #f3f3ff;
    --sb-accent: {{ $pengaturan->warna_layout ?? '#7c3aed' }};
    --sb-accent-dim: rgba(139, 92, 246, 0.15);
    --sb-accent-border: rgba(139, 92, 246, 0.3);
    --sb-text: rgba(46, 26, 110, 0.85);
    --sb-text-muted: rgba(100, 80, 160, 0.55);
    --sb-border: rgba(167, 139, 250, 0.2);
    --sb-hover-bg: rgba(139, 92, 246, 0.08);
    --sb-radius: 8px;
    --sb-transition: 0.2s ease;
}

/* ── SIDEBAR SHELL ──────────────────────────────────── */
.sb-sidebar {
    width: var(--sb-width);
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    z-index: 1050;
    background: var(--sb-bg);
    border-right: 1px solid var(--sb-border);
    display: flex;
    flex-direction: column;
    transition: left 0.3s cubic-bezier(0.16,1,0.3,1);
    overflow: hidden;
}

/* ── HEADER ─────────────────────────────────────────── */
.sb-header {
    padding: 1.25rem 1.1rem 1rem;
    background: var(--sb-header-bg);
    border-bottom: 1px solid var(--sb-border);
    flex-shrink: 0;
}

.sb-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
}

.sb-brand-icon {
    width: 40px;
    height: 40px;
    background: var(--sb-accent-dim);
    border: 1px solid var(--sb-accent-border);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.sb-brand-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.sb-brand-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: #886df7;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    letter-spacing: 0.01em;
}

.sb-brand-sub {
    font-size: 0.68rem;
    color: var(--sb-text-muted);
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    letter-spacing: 0.02em;
}

/* ── USER PROFILE ───────────────────────────────────── */
.sb-user {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.875rem 1.1rem;
    background: rgba(255,255,255,0.02);
    border-bottom: 1px solid var(--sb-border);
    flex-shrink: 0;
}

.sb-user-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--sb-accent-dim);
    border: 1.5px solid var(--sb-accent-border);
    color: var(--sb-accent);
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    letter-spacing: 0.05em;
}

.sb-user-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.sb-user-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--sb-text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.3;
}

.sb-user-status {
    font-size: 0.68rem;
    color: var(--sb-accent);
    display: flex;
    align-items: center;
    gap: 4px;
    line-height: 1.3;
}

.sb-user-status i {
    font-size: 0.45rem;
}

.sb-user-edit {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    background: var(--sb-hover-bg);
    border: 1px solid var(--sb-border);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--sb-text-muted);
    text-decoration: none;
    transition: all var(--sb-transition);
    flex-shrink: 0;
    font-size: 0.78rem;
}

.sb-user-edit:hover {
    background: var(--sb-accent-dim);
    border-color: var(--sb-accent-border);
    color: var(--sb-accent);
}

/* ── NAV AREA ───────────────────────────────────────── */
.sb-nav {
    flex: 1;
    overflow-y: auto;
    padding: 0.75rem 0.75rem 1rem;
    scroll-behavior: smooth;
}

.sb-nav::-webkit-scrollbar { width: 4px; }
.sb-nav::-webkit-scrollbar-track { background: transparent; }
.sb-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
.sb-nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

/* ── NAV LINK (top-level) ───────────────────────────── */
.sb-link {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.55rem 0.75rem;
    margin-bottom: 2px;
    border-radius: var(--sb-radius);
    color: var(--sb-text);
    text-decoration: none;
    font-size: 0.835rem;
    font-weight: 500;
    transition: all var(--sb-transition);
    position: relative;
    cursor: pointer;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
}

.sb-link > i:first-child {
    font-size: 1rem;
    width: 18px;
    text-align: center;
    color: var(--sb-text-muted);
    flex-shrink: 0;
    transition: color var(--sb-transition);
}

.sb-link > span {
    flex: 1;
    line-height: 1.4;
}

.sb-link:hover {
    background: var(--sb-hover-bg);
    color: #4c1d95;
}

.sb-link:hover > i:first-child {
    color: $4c1d95;
}

.sb-link.active {
    background: var(--sb-accent-dim);
    border: 1px solid var(--sb-accent-border);
    color: #4c1d95;
    font-weight: 600;
}

.sb-link.active > i:first-child {
    color: var(--sb-accent);
}

/* Arrow chevron */
.sb-arrow {
    font-size: 0.7rem !important;
    width: auto !important;
    color: var(--sb-text-muted) !important;
    transition: transform 0.25s ease !important;
    margin-left: auto;
}

.sb-collapsible:not(.collapsed) .sb-arrow {
    transform: rotate(180deg);
}

/* ── GROUP ──────────────────────────────────────────── */
.sb-group {
    margin-bottom: 2px;
}

/* ── SUBMENU ────────────────────────────────────────── */
.sb-submenu {
    list-style: none;
    padding: 2px 0 4px 0;
    margin: 0;
}

.sb-submenu li {
    list-style: none;
}

.sb-sublink {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.75rem 0.45rem 2.55rem;
    border-radius: var(--sb-radius);
    color: var(--sb-text-muted);
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 400;
    transition: all var(--sb-transition);
    position: relative;
}

.sb-sublink::before {
    content: '';
    position: absolute;
    left: 1.55rem;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    transition: background var(--sb-transition);
}

.sb-sublink:hover {
    background: var(--sb-hover-bg);
    color: #4c1d95;
}

.sb-sublink:hover::before {
    background: var(--sb-accent);
}

.sb-sublink.active {
    color: #4c1d95;
    font-weight: 600;
    background: var(--sb-accent-dim);
}

.sb-sublink.active::before {
    background: var(--sb-accent);
}

/* Sub-sub toggle arrow */
.sb-sublink--toggle {
    justify-content: space-between;
}

.sb-subarrow {
    font-size: 0.65rem;
    color: var(--sb-text-muted);
    transition: transform 0.2s ease;
}

.sb-has-sub.open .sb-subarrow {
    transform: rotate(90deg);
}

.sb-subsub {
    list-style: none;
    padding: 2px 0;
    margin: 0;
}

.sb-subsub .sb-sublink {
    padding-left: 3.5rem;
}

.sb-subsub .sb-sublink::before {
    left: 2.5rem;
    width: 3px;
    height: 3px;
}

/* ── FOOTER ─────────────────────────────────────────── */
.sb-footer {
    padding: 0.875rem 0.875rem;
    border-top: 1px solid var(--sb-border);
    background: var(--sb-header-bg);
    flex-shrink: 0;
}

.sb-logout-btn {
    width: 100%;
    padding: 0.6rem 0.875rem;
    background: rgba(239,68,68,0.08);
    border: 1px solid rgba(239,68,68,0.2);
    border-radius: var(--sb-radius);
    color: #f87171;
    font-size: 0.835rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all var(--sb-transition);
}

.sb-logout-btn i {
    font-size: 1rem;
    transition: transform var(--sb-transition);
}

.sb-logout-btn:hover {
    background: rgba(239,68,68,0.18);
    border-color: rgba(239,68,68,0.4);
    color: #fca5a5;
}

.sb-logout-btn:hover i {
    transform: translateX(2px);
}

/* ── MOBILE NAVBAR ──────────────────────────────────── */
.sb-mobile-nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1040;
    background: var(--sb-header-bg);
    border-bottom: 1px solid var(--sb-border);
    padding: 0;
    height: 56px;
    display: none;
}

.sb-mobile-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 1rem;
    height: 100%;
}

.sb-mobile-brand {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--sb-accent);
    letter-spacing: 0.01em;
}

.sb-toggle-btn {
    width: 38px;
    height: 38px;
    background: var(--sb-hover-bg);
    border: 1px solid var(--sb-accent-border);
    color: var(--sb-accent);
    border-radius: var(--sb-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all var(--sb-transition);
    padding: 0;
}

.sb-toggle-btn:hover {
    background: var(--sb-accent-dim);
    border-color: var(--sb-accent-border);
}

.sb-toggle-btn i {
    font-size: 1.25rem;
    line-height: 1;
}

/* ── OVERLAY ────────────────────────────────────────── */
.sb-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    z-index: 1045;
    backdrop-filter: blur(3px);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.sb-overlay.active {
    display: block;
    opacity: 1;
}

/* ── RESPONSIVE ─────────────────────────────────────── */
@media (max-width: 991.98px) {
    .sb-sidebar {
        left: calc(-1 * var(--sb-width) - 20px);
    }
    .sb-sidebar.active {
        left: 0;
    }
    .sb-mobile-nav {
        display: flex;
    }
    .main-content {
        margin-left: 0 !important;
        padding-top: 5rem !important;
    }
}

@media (min-width: 992px) {
    .main-content {
        margin-left: var(--sb-width);
    }
}

/* ── PRINT ──────────────────────────────────────────── */
@media print {
    .sb-sidebar, .sb-mobile-nav, .sb-overlay { display: none !important; }
    .main-content { margin-left: 0 !important; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar   = document.getElementById('sidebar');
    const overlay   = document.getElementById('sidebarOverlay');

    function openSidebar() {
        sidebar.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    function toggleSidebar() {
        sidebar.classList.contains('active') ? closeSidebar() : openSidebar();
    }

    if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
    if (overlay)   overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && sidebar.classList.contains('active')) closeSidebar();
    });

    /* Auto-close on link click (mobile) */
    document.querySelectorAll('.sb-sublink').forEach(link => {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 991) setTimeout(closeSidebar, 150);
        });
    });

    /* Sub-sub menu toggle (Perhitungan Hasil Usaha) */
    document.querySelectorAll('.sb-has-sub').forEach(item => {
        const toggle = item.querySelector('.sb-sublink--toggle');
        const sub    = item.querySelector('.sb-subsub');
        if (!toggle || !sub) return;

        if (item.classList.contains('open')) sub.style.display = 'block';
        else sub.style.display = 'none';

        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const isOpen = item.classList.toggle('open');
            sub.style.display = isOpen ? 'block' : 'none';
        });
    });

    /* Resize handler */
    let rt;
    window.addEventListener('resize', () => {
        clearTimeout(rt);
        rt = setTimeout(() => {
            if (window.innerWidth > 991) closeSidebar();
        }, 250);
    });

    /* Logout confirm */
    const logoutForm = document.getElementById('logoutForm');
    if (logoutForm) {
        logoutForm.addEventListener('submit', e => {
            if (!confirm('Apakah Anda yakin ingin keluar dari sistem?')) e.preventDefault();
        });
    }
});
</script>
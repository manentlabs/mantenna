@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp
@extends('layouts.app')

@section('content')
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
                        <i class="bi bi-bank"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Tambah Tabungan Awal</h1>
                        <p class="ck-subtitle">Input data tabungan awal anggota koperasi</p>
                    </div>
                </div>
            </div>

            {{-- Flash error --}}
            @if ($errors->any() || session('error'))
            <div class="ck-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terjadi Kesalahan!</strong>
                @if($errors->any())
                <ul class="mb-0 mt-2 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                @endif
                @if(session('error'))
                <p class="mb-0 mt-2">{{ session('error') }}</p>
                @endif
                <button type="button" class="ck-alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
            @endif

            {{-- ════════════════ FORM CARD ════════════════ --}}
            <div class="ck-card">
                <div class="ck-card-header">
                    <span class="ck-card-title">
                        <i class="bi bi-person"></i> Data Anggota
                    </span>
                </div>
                <div class="ck-form-container">
                    <form method="POST" action="{{ route('bendahara.tabungan-awal.store') }}" id="tabunganForm">
                        @csrf

                        {{-- FORM GRID untuk data anggota --}}
                        <div class="ck-form-grid">
                            <div class="ck-form-group">
                                <label for="anggotaSearch" class="ck-label required">Nama Anggota</label>
                                <div class="position-relative">
                                    <div class="ck-input-group">
                                        <span class="ck-input-addon"><i class="bi bi-person"></i></span>
                                        <input type="text" id="anggotaSearch" class="ck-input" placeholder="Ketik nama / no anggota..." autocomplete="off">
                                        <input type="hidden" name="anggota_id" id="anggotaId" required>
                                    </div>
                                    <div id="anggotaResult" class="ck-search-dropdown" style="display: none;"></div>
                                </div>
                                @error('anggota_id')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="ck-form-group">
                                <label for="tanggal" class="ck-label required">Tanggal Input</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-calendar3"></i></span>
                                    <input type="date" name="tanggal" id="tanggal" class="ck-input @error('tanggal') is-invalid @enderror"
                                           value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                </div>
                                @error('tanggal')
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Rincian Tabungan --}}
                        <div class="ck-card-header" style="margin-top: 1.5rem;">
                            <span class="ck-card-title">
                                <i class="bi bi-cash-stack"></i> Rincian Tabungan
                            </span>
                        </div>

                        @php
                            $tabunganIcons = [
                                'tabungan_qurban'     => 'bi-moon-stars-fill',
                                'tabungan_rayaku'     => 'bi-star-fill',
                                'tabungan_umroh'      => 'bi-airplane-fill',
                                'tabungan_pendidikan' => 'bi-mortarboard-fill',
                            ];
                            $iconPool = [
                                'bi-wallet2', 'bi-cash-coin', 'bi-piggy-bank', 'bi-safe',
                                'bi-archive', 'bi-box', 'bi-briefcase', 'bi-bank'
                            ];
                            $iconIndex = 0;
                            $resolvedIcons = [];
                            foreach ($jenisTabungan as $kolom) {
                                $resolvedIcons[$kolom] = $tabunganIcons[$kolom] ?? $iconPool[$iconIndex++ % count($iconPool)];
                            }
                        @endphp

                        <div class="ck-form-grid">
                            @foreach($jenisTabungan as $kolom)
                            @php
                                $icon  = $resolvedIcons[$kolom];
                                $label = ucwords(str_replace('_', ' ', $kolom));
                            @endphp
                            <div class="ck-form-group">
                                <label class="ck-label">{{ $label }} (Rp)</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi {{ $icon }}"></i></span>
                                    <span class="ck-input-addon">Rp</span>
                                    <input type="text" class="ck-input rupiah"
                                           data-target="{{ $kolom }}"
                                           value="{{ number_format(old($kolom, 0), 0, ',', '.') }}">
                                    <input type="hidden" name="{{ $kolom }}" id="{{ $kolom }}" value="{{ old($kolom, 0) }}">
                                </div>
                                @error($kolom)
                                    <div class="ck-error-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endforeach

                            <div class="ck-form-group">
                                <label class="ck-label">Total Tabungan</label>
                                <div class="ck-input-group">
                                    <span class="ck-input-addon"><i class="bi bi-calculator"></i></span>
                                    <span class="ck-input-addon">Rp</span>
                                    <input type="text" id="total" class="ck-input fw-bold" readonly>
                                    <input type="hidden" name="total_tabungan" id="total_hidden">
                                </div>
                            </div>
                        </div>

                        {{-- FORM ACTIONS --}}
                        <div class="ck-form-actions">
                            <a href="{{ route('bendahara.tabungan-awal.index') }}" class="ck-btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="ck-btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle"></i> Simpan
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
.ck-form-group { display: flex; flex-direction: column; gap: 0.4rem; }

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

/* SEARCH DROPDOWN (anggota) */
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
.ck-search-dropdown-empty {
    padding: 0.75rem;
    text-align: center;
    color: var(--muted);
    font-size: 0.8rem;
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
// Anggota search
const searchInput = document.getElementById('anggotaSearch');
const resultBox = document.getElementById('anggotaResult');
const anggotaId = document.getElementById('anggotaId');

searchInput.addEventListener('input', function () {
    const keyword = this.value.trim();
    if (keyword.length < 1) {
        resultBox.style.display = 'none';
        resultBox.innerHTML = '';
        return;
    }

    resultBox.style.display = 'block';
    resultBox.innerHTML = '<div class="ck-search-dropdown-empty"><i class="bi bi-arrow-repeat"></i> Mencari...</div>';

    fetch(`{{ route('bendahara.anggota.search') }}?q=${encodeURIComponent(keyword)}`)
        .then(res => res.json())
        .then(data => {
            resultBox.innerHTML = '';
            if (data.length === 0) {
                resultBox.innerHTML = '<div class="ck-search-dropdown-empty">Tidak ditemukan</div>';
                return;
            }
            data.forEach(item => {
                const div = document.createElement('div');
                div.className = 'ck-search-dropdown-item';
                div.innerHTML = `<span class="fw-semibold">${item.no_anggota}</span> - <span>${item.nama}</span>`;
                div.addEventListener('click', () => {
                    searchInput.value = item.nama;
                    anggotaId.value = item.id;
                    resultBox.style.display = 'none';
                });
                resultBox.appendChild(div);
            });
        })
        .catch(() => {
            resultBox.innerHTML = '<div class="ck-search-dropdown-empty">Gagal memuat data</div>';
        });
});

// Tutup dropdown saat klik di luar
document.addEventListener('click', function (e) {
    if (!searchInput.contains(e.target) && !resultBox.contains(e.target)) {
        resultBox.style.display = 'none';
    }
});

// Rupiah formatter
function formatRupiah(angka) {
    if (isNaN(angka)) return '0';
    return angka.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}

function parseRupiah(value) {
    return parseFloat(value.replace(/\./g, '').replace(',', '.')) || 0;
}

const rupiahInputs = document.querySelectorAll('.rupiah');
const totalField = document.getElementById('total');
const totalHidden = document.getElementById('total_hidden');

function hitungTotal() {
    let total = 0;
    rupiahInputs.forEach(input => {
        const targetId = input.dataset.target;
        const hidden = document.getElementById(targetId);
        total += parseFloat(hidden?.value || 0);
    });
    totalField.value = formatRupiah(total);
    totalHidden.value = total.toFixed(2);
}

rupiahInputs.forEach(input => {
    input.addEventListener('input', function () {
        let raw = this.value.replace(/[^\d,]/g, '');
        let parts = raw.split(',');
        let intPart = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        this.value = parts.length > 1 ? intPart + ',' + parts[1] : intPart;
        const target = this.dataset.target;
        document.getElementById(target).value = parseRupiah(this.value).toFixed(2);
        hitungTotal();
    });
});
hitungTotal();

// Prevent double submit
document.getElementById('tabunganForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
});
</script>
@endsection
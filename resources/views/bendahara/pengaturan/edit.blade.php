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
                        <i class="bi bi-gear"></i>
                    </div>
                    <div>
                        <h1 class="ck-title">Setup Data Koperasi</h1>
                        <p class="ck-subtitle">Kelola data koperasi</p>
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
                        <i class="bi bi-building"></i> Identitas Koperasi
                    </span>
                </div>
                <form method="POST"
                      action="{{ route('bendahara.pengaturan.update', $pengaturan->id) }}"
                      enctype="multipart/form-data"
                      id="pengaturanForm">
                    @csrf
                    @method('PUT')

                    <div class="ck-form-container">
                        {{-- IDENTITAS --}}
                        <div class="ck-form-section">
                            <div class="ck-form-grid">
                                <div class="ck-form-group">
                                    <label class="ck-label required">Nama Koperasi</label>
                                    <input type="text" name="nama_koperasi" class="ck-input"
                                           value="{{ old('nama_koperasi', $pengaturan->nama_koperasi) }}" required>
                                </div>
                                <div class="ck-form-group">
                                    <label class="ck-label required">Nama Ketua</label>
                                    <input type="text" name="nama_ketua" class="ck-input"
                                           value="{{ old('nama_ketua', $pengaturan->nama_ketua) }}" required>
                                </div>
                                <div class="ck-form-group">
                                    <label class="ck-label required">Nomor Badan Hukum</label>
                                    <input type="text" name="no_badan_hukum" class="ck-input"
                                           value="{{ old('no_badan_hukum', $pengaturan->no_badan_hukum) }}" required>
                                </div>
                                <div class="ck-form-group">
                                    <label class="ck-label required">Tanggal Badan Hukum</label>
                                    <input type="date" name="tgl_badan_hukum" class="ck-input"
                                           value="{{ old('tgl_badan_hukum', $pengaturan->tgl_badan_hukum) }}" required>
                                </div>
                                <div class="ck-form-group full-width">
                                    <label class="ck-label required">Alamat Koperasi</label>
                                    <textarea name="alamat_koperasi" rows="3" class="ck-input"
                                              required>{{ old('alamat_koperasi', $pengaturan->alamat_koperasi) }}</textarea>
                                </div>
                                <div class="ck-form-group">
                                    <label class="ck-label required">Tanggal Saldo Awal</label>
                                    <input type="date" name="tgl_awal" class="ck-input"
                                           value="{{ old('tgl_awal', $pengaturan->tgl_awal) }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- SETUP JENIS TRANSAKSI --}}
                        <div class="ck-form-section">
                            <h5 class="ck-section-title">
                                <i class="bi bi-list"></i> Setup Jenis Transaksi
                            </h5>

                            {{-- Jenis Simpanan --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Jenis Simpanan</label>
                                <div class="ck-input-group mb-2">
                                    <input type="text" id="inputSimpanan" class="ck-input" placeholder="Masukkan jenis simpanan">
                                    <button type="button" class="ck-btn-primary-outline" onclick="addItem('simpanan')">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <div id="listSimpanan" class="ck-badge-list">
                                    @if(!empty($pengaturan->jenis_simpanan))
                                        @foreach($pengaturan->jenis_simpanan as $item)
                                            <div class="ck-badge">
                                                {{ $item }}
                                                <input type="hidden" name="simpanan[]" value="{{ $item }}">
                                                <button type="button" class="ck-badge-remove" onclick="this.parentElement.remove()">&times;</button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            {{-- Jenis Tabungan --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Jenis Tabungan</label>
                                <div class="ck-input-group mb-2">
                                    <input type="text" id="inputTabungan" class="ck-input" placeholder="Masukkan jenis tabungan">
                                    <button type="button" class="ck-btn-primary-outline" onclick="addItem('tabungan')">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <div id="listTabungan" class="ck-badge-list">
                                    @if(!empty($pengaturan->jenis_tabungan))
                                        @foreach($pengaturan->jenis_tabungan as $item)
                                            <div class="ck-badge">
                                                {{ $item }}
                                                <input type="hidden" name="tabungan[]" value="{{ $item }}">
                                                <button type="button" class="ck-badge-remove" onclick="this.parentElement.remove()">&times;</button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            {{-- Jenis Piutang --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Jenis Piutang</label>
                                <div class="ck-input-group mb-2">
                                    <input type="text" id="inputPiutang" class="ck-input" placeholder="Masukkan jenis piutang">
                                    <button type="button" class="ck-btn-primary-outline" onclick="addItem('piutang')">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <div id="listPiutang" class="ck-badge-list">
                                    @if(!empty($pengaturan->jenis_piutang))
                                        @foreach($pengaturan->jenis_piutang as $item)
                                            <div class="ck-badge">
                                                {{ $item }}
                                                <input type="hidden" name="piutang[]" value="{{ $item }}">
                                                <button type="button" class="ck-badge-remove" onclick="this.parentElement.remove()">&times;</button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            {{-- Jenis Pendapatan --}}
                            <div class="ck-form-group">
                                <label class="ck-label">Jenis Pendapatan</label>
                                <div class="ck-input-group mb-2">
                                    <input type="text" id="inputPendapatan" class="ck-input" placeholder="Masukkan jenis pendapatan">
                                    <button type="button" class="ck-btn-primary-outline" onclick="addItem('pendapatan')">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <div id="listPendapatan" class="ck-badge-list">
                                    @if(!empty($pengaturan->jenis_pendapatan))
                                        @foreach($pengaturan->jenis_pendapatan as $item)
                                            <div class="ck-badge">
                                                {{ $item }}
                                                <input type="hidden" name="pendapatan[]" value="{{ $item }}">
                                                <button type="button" class="ck-badge-remove" onclick="this.parentElement.remove()">&times;</button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="ck-form-actions">
                            <button type="submit" class="ck-btn-primary" id="submitBtn">
                                <i class="bi bi-check-lg"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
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
.ck-form-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--border);
}
.ck-form-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}
.ck-section-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 1.25rem;
}
.ck-section-title i { color: var(--acc); }

/* FORM GRID */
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

.ck-input {
    width: 100%;
    border: 1px solid var(--border2);
    border-radius: var(--radius-sm);
    padding: 0.5rem 0.75rem;
    font-size: 0.84rem; color: var(--text);
    background: var(--surface);
    transition: border-color .2s, box-shadow .2s; outline: none;
}
.ck-input:focus { border-color: var(--acc); box-shadow: 0 0 0 3px var(--acc-dim); }
textarea.ck-input { resize: vertical; }

/* INPUT GROUP (tombol tambah) */
.ck-input-group {
    display: flex;
    gap: 0.5rem;
}
.ck-input-group .ck-input { flex: 1; }
.ck-btn-primary-outline {
    background: transparent;
    border: 1px solid var(--acc);
    color: var(--acc);
    border-radius: var(--radius-sm);
    padding: 0.5rem 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.ck-btn-primary-outline:hover {
    background: var(--acc);
    color: white;
    transform: translateY(-1px);
}

/* BADGE LIST */
.ck-badge-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
}
.ck-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--surface2);
    border: 1px solid var(--border);
    padding: 0.25rem 0.6rem;
    border-radius: 20px;
    font-size: 0.75rem;
    color: var(--text);
}
.ck-badge-remove {
    background: none;
    border: none;
    font-size: 1rem;
    line-height: 1;
    cursor: pointer;
    color: var(--muted);
    padding: 0;
    margin: 0;
}
.ck-badge-remove:hover {
    color: #dc2626;
}

/* FORM ACTIONS */
.ck-form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border);
}
.ck-btn-primary {
    background: var(--acc); color: white; border: none;
    padding: 0.6rem 1.2rem; border-radius: var(--radius-sm);
    font-weight: 600; font-size: 0.84rem;
    display: inline-flex; align-items: center; gap: 0.5rem;
    cursor: pointer; transition: all 0.2s;
}
.ck-btn-primary:hover { background: #6d28d9; transform: translateY(-1px); }
.ck-btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* RESPONSIVE */
@media (max-width: 991px) {
    .ck-wrapper { padding: 1rem 0.75rem 2rem; }
}
@media (max-width: 767px) {
    .ck-wrapper { padding: 5rem 0.75rem 2rem; gap: 0.875rem; }
    .ck-form-container { padding: 1rem; }
}
</style>

<script>
document.getElementById('pengaturanForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
});

function addItem(type) {
    let input = document.getElementById('input' + capitalize(type));
    let list  = document.getElementById('list' + capitalize(type));

    let value = input.value.trim();
    if (value === '') return;

    // Cek duplikat
    let exists = list.querySelector(`input[value="${value}"]`);
    if (exists) {
        alert('Data sudah ada');
        input.value = '';
        input.focus();
        return;
    }

    let badge = document.createElement('div');
    badge.classList.add('ck-badge');
    badge.innerHTML = `
        ${value}
        <input type="hidden" name="${type}[]" value="${value}">
        <button type="button" class="ck-badge-remove" onclick="this.parentElement.remove()">&times;</button>
    `;
    list.appendChild(badge);
    input.value = '';
    input.focus();
}

function capitalize(text) {
    return text.charAt(0).toUpperCase() + text.slice(1);
}

// Tambah dengan ENTER
document.querySelectorAll('#inputSimpanan, #inputTabungan, #inputPiutang, #inputPendapatan')
    .forEach(function(el) {
        el.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                let type = this.id.replace('input', '').toLowerCase();
                addItem(type);
            }
        });
    });
</script>
@endsection
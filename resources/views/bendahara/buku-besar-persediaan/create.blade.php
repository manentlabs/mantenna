@extends('layouts.app')

@section('content')
@php
    $pengaturan = \App\Models\Pengaturan::first();
    $isEdit     = isset($bukuPersediaan);
@endphp

<div class="container-fluid">
    <div class="row">

        <div class="col-lg-3 col-md-4 mb-4">
            @include('layouts.menu-bendahara')
        </div>

        <div class="col-lg-9 col-md-8">
            <div class="page-container">

                <!-- ══ PAGE HEADER ══ -->
                <div class="page-header">
                    <div class="header-title">
                        <div class="icon-wrapper">
                            <i class="bi bi-{{ $isEdit ? 'pencil-square' : 'box-seam' }}"></i>
                        </div>
                        <div>
                            <h4>{{ $isEdit ? 'Edit' : 'Tambah' }} Data Persediaan</h4>
                            <p class="text-muted mb-0">
                                {{ $isEdit ? 'Perbarui data barang persediaan' : 'Pastikan transaksi sudah dibuat sebelum mengisi form ini' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ══ ERROR ══ -->
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Terjadi Kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- ══ FORM ══ -->
                <div class="form-card">
                    <form method="POST"
							  id="formPersediaan"
							  action="{{ $isEdit
								? route('bendahara.buku-besar-persediaan.update', ['bukuPersediaan' => $bukuPersediaan->id])
								: route('bendahara.buku-besar-persediaan.store') }}">

						@csrf

						@if($isEdit)
						@method('PUT')
						@endif

                        {{-- ══ SECTION 1 — Identitas Barang ══ --}}
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-tag"></i> Identitas Barang
                            </h5>

                            <div class="row">
                                <div class="col-md-5 mb-4">
                                    <label class="form-label required">Nama Barang</label>
                                    <input type="text" name="nama_barang"
                                           class="form-control @error('nama_barang') is-invalid @enderror"
                                           value="{{ old('nama_barang', $bukuPersediaan->nama_barang ?? '') }}"
                                           required>
                                    @error('nama_barang')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-2 mb-4">
                                    <label class="form-label required">Kode</label>
                                    <input type="text" name="kode_barang"
                                           class="form-control @error('kode_barang') is-invalid @enderror"
                                           value="{{ old('kode_barang', $bukuPersediaan->kode_barang ?? '') }}"
                                           required>
                                    @error('kode_barang')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-2 mb-4">
                                    <label class="form-label required">Satuan</label>
                                    <select name="satuan"
                                            class="form-select @error('satuan') is-invalid @enderror">
                                        @foreach(['Pcs','Box','Lusin','Rim','Lembar','Buah','Set'] as $sat)
                                        <option value="{{ $sat }}"
                                            {{ old('satuan', $bukuPersediaan->satuan ?? 'Pcs') === $sat ? 'selected' : '' }}>
                                            {{ $sat }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label required">Tanggal</label>
                                    <input type="date" name="tanggal"
                                           class="form-control @error('tanggal') is-invalid @enderror"
                                           value="{{ old('tanggal', isset($bukuPersediaan) ? $bukuPersediaan->tanggal?->format('Y-m-d') : date('Y-m-d')) }}"
                                           required>
                                    @error('tanggal')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label required">Periode</label>
                                    <input type="month" name="periode"
                                           class="form-control @error('periode') is-invalid @enderror"
                                           value="{{ old('periode', $bukuPersediaan->periode ?? date('Y-m')) }}"
                                           required>
                                    <small class="text-muted">1 barang hanya boleh 1 entri per periode</small>
                                    @error('periode')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-9 mb-4">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" name="keterangan"
                                           class="form-control"
                                           value="{{ old('keterangan', $bukuPersediaan->keterangan ?? '') }}"
                                           placeholder="Opsional">
                                </div>
                            </div>
                        </div>

                        {{-- ══ SECTION 2 — Stok Awal ══ --}}
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-box"></i> Stok Awal
                                <span class="badge-manual">Diisi Manual</span>
                            </h5>

                            <div class="row">
                                <div class="col-md-3 mb-4">
                                    <label class="form-label required">Stok Awal (Pcs)</label>
                                    <input type="number" name="stok_awal" id="stok_awal"
                                           class="form-control @error('stok_awal') is-invalid @enderror"
                                           value="{{ old('stok_awal', $bukuPersediaan->stok_awal ?? 0) }}"
                                           min="0" oninput="hitung()" required>
                                    @error('stok_awal')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label required">Harga/Pcs</label>
                                    <input type="text" id="harga_awal_display"
                                           class="form-control @error('harga_awal') is-invalid @enderror"
                                           placeholder="0"
                                           oninput="syncNominal(this,'harga_awal')">
                                    <input type="hidden" name="harga_awal" id="harga_awal"
                                           value="{{ old('harga_awal', $bukuPersediaan->harga_awal ?? 0) }}">
                                    @error('harga_awal')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Saldo Awal Persediaan</label>
                                    <input type="text" id="saldo_awal_display"
                                           class="form-control readonly-result" readonly
                                           placeholder="Otomatis: Stok × Harga">
                                </div>
                            </div>
                        </div>

                        {{-- ══ SECTION 3 — Pembelian ══ --}}
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-cart-plus"></i> Pembelian
                                <span class="badge-transaksi">Dari Transaksi</span>
                            </h5>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">
                                        <i class="bi bi-link-45deg text-success me-1"></i>
                                        Transaksi Pembelian
                                        <small class="text-muted fw-normal">(transaksi dengan akun debet = Persediaan)</small>
                                    </label>
                                    <select name="transaksi_pembelian_id"
                                            id="transaksi_pembelian_id"
                                            class="form-select select2-transaksi @error('transaksi_pembelian_id') is-invalid @enderror">
                                        <option value="">— Pilih transaksi pembelian —</option>
                                        @forelse($transaksiPembelian as $t)
                                        <option value="{{ $t->id }}"
                                                data-jumlah="{{ $t->jumlah ?? 0 }}"
                                            {{ old('transaksi_pembelian_id', $bukuPersediaan->transaksi_pembelian_id ?? '') == $t->id ? 'selected' : '' }}>
                                            {{ $t->no_transaksi }}
                                            — {{ $t->tanggal->format('d/m/Y') }}
                                            @if($t->deskripsi) — {{ Str::limit($t->deskripsi, 40) }} @endif
                                            (Rp {{ number_format($t->jumlah ?? 0, 0, ',', '.') }})
                                        </option>
                                        @empty
                                        <option value="" disabled>Belum ada transaksi pembelian persediaan</option>
                                        @endforelse
                                    </select>
                                    @if($transaksiPembelian->isEmpty())
                                    <div class="empty-transaksi-hint">
                                        <i class="bi bi-exclamation-circle"></i>
                                        Belum ada transaksi pembelian persediaan.
                                        <a href="{{ route('bendahara.transaksi.create') }}" target="_blank">
                                            Buat transaksi dulu <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    </div>
                                    @endif
                                    @error('transaksi_pembelian_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Pembelian (Pcs)</label>
                                    <input type="number" name="pembelian_pcs" id="pembelian_pcs"
                                           class="form-control @error('pembelian_pcs') is-invalid @enderror"
                                           value="{{ old('pembelian_pcs', $bukuPersediaan->pembelian_pcs ?? 0) }}"
                                           min="0" oninput="hitung()">
                                    @error('pembelian_pcs')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Harga/Pcs Beli</label>
                                    <input type="text" id="harga_pembelian_display"
                                           class="form-control @error('harga_pembelian') is-invalid @enderror"
                                           placeholder="0"
                                           oninput="syncNominal(this,'harga_pembelian')">
                                    <input type="hidden" name="harga_pembelian" id="harga_pembelian"
                                           value="{{ old('harga_pembelian', $bukuPersediaan->harga_pembelian ?? 0) }}">
                                    @error('harga_pembelian')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Total Pembelian</label>
                                    <input type="text" id="total_pembelian_display"
                                           class="form-control readonly-result" readonly
                                           placeholder="Otomatis: Pcs × Harga">
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">HPP/Pcs</label>
                                    <input type="text" id="hpp_per_pcs_display"
                                           class="form-control @error('hpp_per_pcs') is-invalid @enderror"
                                           placeholder="0 (biasanya = harga beli)"
                                           oninput="syncNominal(this,'hpp_per_pcs')">
                                    <input type="hidden" name="hpp_per_pcs" id="hpp_per_pcs"
                                           value="{{ old('hpp_per_pcs', $bukuPersediaan->hpp_per_pcs ?? 0) }}">
                                    <small class="text-muted">Harga Pokok Penjualan per pcs</small>
                                    @error('hpp_per_pcs')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Summary Barang Siap Jual --}}
                            <div class="summary-box">
                                <span class="summary-label">Barang Siap Jual:</span>
                                <span>Stok Awal + Pembelian =</span>
                                <strong id="persediaan_pcs_summary">0</strong> pcs
                                <span class="mx-2">|</span>
                                <span>Total HPP =</span>
                                <strong id="total_hpp_summary">Rp 0</strong>
                            </div>
                        </div>

                        {{-- ══ SECTION 4 — Penjualan ══ --}}
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-arrow-up-circle"></i> Penjualan / Persediaan Keluar
                                <span class="badge-transaksi">Dari Transaksi</span>
                            </h5>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">
                                        <i class="bi bi-link-45deg text-danger me-1"></i>
                                        Transaksi Penjualan
                                        <small class="text-muted fw-normal">(transaksi dengan akun kredit = Persediaan)</small>
                                    </label>
                                    <select name="transaksi_penjualan_id"
                                            id="transaksi_penjualan_id"
                                            class="form-select select2-transaksi @error('transaksi_penjualan_id') is-invalid @enderror">
                                        <option value="">— Pilih transaksi penjualan (opsional) —</option>
                                        @forelse($transaksiPenjualan as $t)
                                        <option value="{{ $t->id }}"
                                            {{ old('transaksi_penjualan_id', $bukuPersediaan->transaksi_penjualan_id ?? '') == $t->id ? 'selected' : '' }}>
                                            {{ $t->no_transaksi }}
                                            — {{ $t->tanggal->format('d/m/Y') }}
                                            @if($t->deskripsi) — {{ Str::limit($t->deskripsi, 40) }} @endif
                                            (Rp {{ number_format($t->jumlah ?? 0, 0, ',', '.') }})
                                        </option>
                                        @empty
                                        <option value="" disabled>Belum ada transaksi penjualan persediaan</option>
                                        @endforelse
                                    </select>
                                    @if($transaksiPenjualan->isEmpty())
                                    <div class="empty-transaksi-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Kosongkan jika belum ada penjualan periode ini.
                                    </div>
                                    @endif
                                    @error('transaksi_penjualan_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Penjualan (Pcs)</label>
                                    <input type="number" name="penjualan_pcs" id="penjualan_pcs"
                                           class="form-control @error('penjualan_pcs') is-invalid @enderror"
                                           value="{{ old('penjualan_pcs', $bukuPersediaan->penjualan_pcs ?? 0) }}"
                                           min="0" oninput="hitung()">
                                    @error('penjualan_pcs')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Harga/Pcs Jual</label>
                                    <input type="text" id="harga_penjualan_display"
                                           class="form-control @error('harga_penjualan') is-invalid @enderror"
                                           placeholder="0"
                                           oninput="syncNominal(this,'harga_penjualan')">
                                    <input type="hidden" name="harga_penjualan" id="harga_penjualan"
                                           value="{{ old('harga_penjualan', $bukuPersediaan->harga_penjualan ?? 0) }}">
                                    @error('harga_penjualan')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Total Penjualan</label>
                                    <input type="text" id="total_penjualan_display"
                                           class="form-control readonly-result" readonly
                                           placeholder="Otomatis: Pcs × Harga">
                                </div>
                            </div>
                        </div>

                        {{-- ══ SECTION 5 — Persediaan Akhir & Laba/Rugi ══ --}}
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="bi bi-calculator"></i> Persediaan Akhir & Laba/Rugi
                                <span class="badge-auto">Otomatis</span>
                            </h5>

                            <div class="row">
                                <div class="col-md-2 mb-4">
                                    <label class="form-label">Stok Akhir</label>
                                    <input type="text" id="stok_akhir_display"
                                           class="form-control readonly-result" readonly>
                                </div>
                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Harga/Pcs (HPP)</label>
                                    <input type="text" id="harga_akhir_display"
                                           class="form-control readonly-result" readonly>
                                </div>
                                <div class="col-md-3 mb-4">
                                    <label class="form-label">Saldo Akhir Persediaan</label>
                                    <input type="text" id="saldo_akhir_display"
                                           class="form-control readonly-result" readonly>
                                </div>

                                <div class="col-md-2 mb-4">
                                    <label class="form-label">
                                        <i class="bi bi-graph-up text-success me-1"></i>Keuntungan
                                    </label>
                                    <input type="text" id="keuntungan_display"
                                           class="form-control @error('keuntungan') is-invalid @enderror"
                                           placeholder="Otomatis"
                                           oninput="syncNominal(this,'keuntungan')">
                                    <input type="hidden" name="keuntungan" id="keuntungan"
                                           value="{{ old('keuntungan', $bukuPersediaan->keuntungan ?? '') }}">
                                    <small class="text-muted">Kosongkan = otomatis</small>
                                </div>

                                <div class="col-md-2 mb-4">
                                    <label class="form-label">
                                        <i class="bi bi-graph-down text-danger me-1"></i>Kerugian
                                    </label>
                                    <input type="text" id="kerugian_display"
                                           class="form-control @error('kerugian') is-invalid @enderror"
                                           placeholder="Otomatis"
                                           oninput="syncNominal(this,'kerugian')">
                                    <input type="hidden" name="kerugian" id="kerugian"
                                           value="{{ old('kerugian', $bukuPersediaan->kerugian ?? '') }}">
                                    <small class="text-muted">Kosongkan = otomatis</small>
                                </div>
                            </div>
                        </div>

                        <!-- ══ ACTIONS ══ -->
                        <div class="form-actions justify-content-end">
                            <a href="{{ route('bendahara.buku-besar-persediaan.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                {{ $isEdit ? 'Perbarui' : 'Simpan' }}
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
.page-container { max-width: 1100px; margin: 0 auto; display: flex; flex-direction: column; gap: 1.5rem; padding-top: 1.5rem; }

.page-header { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
.header-title { display: flex; align-items: center; gap: 1rem; }
.icon-wrapper { width: 48px; height: 48px; background: {{ $pengaturan->warna_layout ?? '#20c997' }}; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; flex-shrink: 0; }
.header-title h4 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #2c3e50; }

.form-card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
.form-section { margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #e9ecef; }
.form-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }

.section-title { font-size: 1.05rem; font-weight: 600; color: #2c3e50; margin-bottom: 1.25rem; display: flex; align-items: center; gap: .625rem; flex-wrap: wrap; }
.section-title i { color: {{ $pengaturan->warna_layout ?? '#20c997' }}; font-size: 1.15rem; }

.badge-manual    { font-size: .7rem; font-weight: 700; background: #fef3c7; color: #92400e; padding: .2rem .6rem; border-radius: 20px; }
.badge-transaksi { font-size: .7rem; font-weight: 700; background: #dbeafe; color: #1e40af; padding: .2rem .6rem; border-radius: 20px; }
.badge-auto      { font-size: .7rem; font-weight: 700; background: #d1fae5; color: #065f46; padding: .2rem .6rem; border-radius: 20px; }

.form-label { font-weight: 600; color: #2c3e50; margin-bottom: .5rem; font-size: .9375rem; display: block; }
.form-label.required::after { content: '*'; color: #dc3545; margin-left: .25rem; }
.form-control, .form-select { padding: .75rem 1rem; border: 1.5px solid #dfe4ea; border-radius: 10px; font-size: .9375rem; transition: all .2s; background: #fafbfc; width: 100%; }
.form-control:focus, .form-select:focus { border-color: {{ $pengaturan->warna_layout ?? '#20c997' }}; box-shadow: 0 0 0 3px rgba(32,201,151,.1); background: white; outline: none; }
.form-control.is-invalid, .form-select.is-invalid { border-color: #dc3545; }

.readonly-result { background: #f0fdf9 !important; border-color: #a7f3d0 !important; color: #065f46 !important; font-weight: 600; cursor: default; }
.readonly-result:focus { box-shadow: none !important; border-color: #a7f3d0 !important; }
.readonly-result::placeholder { color: #9ca3af; font-weight: 400; font-style: italic; }

.empty-transaksi-hint { margin-top: .5rem; font-size: .8125rem; color: #6b7280; display: flex; align-items: center; gap: .375rem; }
.empty-transaksi-hint a { color: #2563eb; font-weight: 600; }

.summary-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: .75rem 1.25rem; font-size: .9rem; color: #166534; display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
.summary-label { font-weight: 700; }

.select2-container { width: 100% !important; }
.select2-container--default .select2-selection--single { height: auto; padding: .65rem 2.5rem .65rem 1rem; border: 1.5px solid #dfe4ea; border-radius: 10px !important; background: #fafbfc; font-size: .9375rem; }
.select2-container--default.select2-container--open .select2-selection--single,
.select2-container--default.select2-container--focus .select2-selection--single { border-color: {{ $pengaturan->warna_layout ?? '#20c997' }}; box-shadow: 0 0 0 3px rgba(32,201,151,.12); background: white; outline: none; }
.select2-container--default .select2-selection--single .select2-selection__rendered { color: #2c3e50; line-height: 1.6; padding: 0; }
.select2-container--default .select2-selection--single .select2-selection__placeholder { color: #adb5bd; }
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 100%; top: 0; right: .75rem; }
.select2-dropdown { border: 1.5px solid {{ $pengaturan->warna_layout ?? '#20c997' }}; border-radius: 10px !important; box-shadow: 0 8px 24px rgba(0,0,0,.1); overflow: hidden; margin-top: 4px; }
.select2-container--default .select2-search--dropdown { padding: .5rem .5rem .25rem; }
.select2-container--default .select2-search--dropdown .select2-search__field { padding: .55rem .875rem; border: 1.5px solid #dfe4ea; border-radius: 8px; font-size: .875rem; width: 100%; }
.select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: {{ $pengaturan->warna_layout ?? '#20c997' }}; outline: none; }
.select2-results__option { padding: .6rem 1rem; font-size: .875rem; color: #2c3e50; }
.select2-container--default .select2-results__option--highlighted[aria-selected] { background: {{ $pengaturan->warna_layout ?? '#20c997' }}; color: white; }
.select2-container--default .select2-results__option[aria-selected=true] { background: #e8f8f5; color: #17a085; font-weight: 600; }

.form-actions { display: flex; gap: 1rem; padding-top: 1.5rem; border-top: 1px solid #e9ecef; }
.form-actions .btn { padding: .75rem 1.75rem; border-radius: 10px; font-weight: 600; font-size: .9375rem; display: flex; align-items: center; gap: .5rem; border: none; transition: all .2s; cursor: pointer; }
.btn-secondary { background: #f1f3f5; color: #495057; text-decoration: none; }
.btn-secondary:hover { background: #e9ecef; color: #495057; }
.btn-success { background: {{ $pengaturan->warna_layout ?? '#20c997' }}; color: white; }
.btn-success:hover { filter: brightness(.9); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(32,201,151,.3); }
.invalid-feedback { color: #dc3545; font-size: .8125rem; margin-top: .375rem; display: block; }

@media (max-width: 767.98px) {
    .form-card { padding: 1.5rem 1rem; }
    .page-container { padding-top: 5rem; }
    .form-actions .btn { flex: 1; justify-content: center; }
    .summary-box { flex-direction: column; align-items: flex-start; gap: .25rem; }
}
</style>

<script>
// ─────────────────────────────────────────────────────────────────────────────
// HELPERS
// ─────────────────────────────────────────────────────────────────────────────

/** Format angka jadi string Rupiah tanpa prefix "Rp" */
function fmtAngka(n) {
    return new Intl.NumberFormat('id-ID').format(Math.round(n));
}

function fmtRp(n) {
    return 'Rp ' + fmtAngka(n);
}

function numVal(id) {
    return parseFloat(document.getElementById(id)?.value) || 0;
}

function intVal(id) {
    return parseInt(document.getElementById(id)?.value) || 0;
}

/**
 * FIX #1 & #5: Satu fungsi setVal tunggal yang handle
 * input (.value), strong/span (.textContent), dan strong#id.
 */
function setVal(id, val) {
    const el = document.getElementById(id);
    if (!el) return;
    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
        el.value = val;
    } else {
        el.textContent = val;
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// FORMAT NOMINAL — sync display ↔ hidden input
// ─────────────────────────────────────────────────────────────────────────────
function syncNominal(el, hiddenId) {
    const raw = el.value.replace(/\D/g, '');
    el.value = raw ? raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    document.getElementById(hiddenId).value = raw;   // kosong jika tidak diisi
    hitung();
}

/** Format old() / nilai edit ke display saat halaman load */
function formatOld(displayId, hiddenId) {
    const hidden  = document.getElementById(hiddenId);
    const display = document.getElementById(displayId);
    if (!hidden || !display) return;
    const raw = String(hidden.value).replace(/\D/g, '');
    if (raw && raw !== '0') {
        display.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// KALKULASI UTAMA
// ─────────────────────────────────────────────────────────────────────────────
function hitung() {
    const stokAwal     = intVal('stok_awal');
    const hargaAwal    = numVal('harga_awal');
    const pembelianPcs = intVal('pembelian_pcs');
    const hargaBeli    = numVal('harga_pembelian');
    const hppPerPcs    = numVal('hpp_per_pcs');
    const penjualanPcs = intVal('penjualan_pcs');
    const hargaJual    = numVal('harga_penjualan');

    const saldoAwal      = stokAwal * hargaAwal;
    const totalPembelian = pembelianPcs * hargaBeli;
    const persediaanPcs  = stokAwal + pembelianPcs;
    const totalHpp       = persediaanPcs * hppPerPcs;
    const totalPenjualan = penjualanPcs * hargaJual;
    const stokAkhir      = Math.max(0, persediaanPcs - penjualanPcs);
    const saldoAkhir     = stokAkhir * hppPerPcs;

    // FIX #2 & #3: Hitung laba/rugi otomatis
    // Hanya auto-isi jika field masih KOSONG (bukan diisi manual oleh user)
    const keuntunganHidden = document.getElementById('keuntungan');
    const kerugianHidden   = document.getElementById('kerugian');
    const keuntunganManual = keuntunganHidden.value !== '';
    const kerugianManual   = kerugianHidden.value   !== '';

    if (!keuntunganManual && !kerugianManual) {
        const selisih = hargaJual - hppPerPcs;
        if (selisih > 0) {
            // UNTUNG
            const laba = selisih * penjualanPcs;
            document.getElementById('keuntungan_display').value = laba > 0 ? fmtAngka(laba) : '';
            keuntunganHidden.value = laba > 0 ? laba : '';
            document.getElementById('kerugian_display').value = '';
            kerugianHidden.value = '';
        } else if (selisih < 0) {
            // RUGI — FIX #3: kerugian juga diisi otomatis
            const rugi = Math.abs(selisih) * penjualanPcs;
            document.getElementById('kerugian_display').value = rugi > 0 ? fmtAngka(rugi) : '';
            kerugianHidden.value = rugi > 0 ? rugi : '';
            document.getElementById('keuntungan_display').value = '';
            keuntunganHidden.value = '';
        } else {
            document.getElementById('keuntungan_display').value = '';
            keuntunganHidden.value = '';
            document.getElementById('kerugian_display').value = '';
            kerugianHidden.value = '';
        }
    }

    // Update semua field readonly
    setVal('saldo_awal_display',      fmtRp(saldoAwal));
    setVal('total_pembelian_display', fmtRp(totalPembelian));
    setVal('total_penjualan_display', fmtRp(totalPenjualan));
    setVal('stok_akhir_display',      stokAkhir + ' pcs');
    setVal('harga_akhir_display',     fmtRp(hppPerPcs));
    setVal('saldo_akhir_display',     fmtRp(saldoAkhir));

    // FIX #5: summary pakai <strong> tag → setVal handle textContent
    setVal('persediaan_pcs_summary', persediaanPcs);
    setVal('total_hpp_summary',      fmtRp(totalHpp));
}

// ─────────────────────────────────────────────────────────────────────────────
// INISIALISASI
// ─────────────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {

    // Format semua field nominal dari old() / nilai edit
    ['harga_awal','harga_pembelian','hpp_per_pcs','harga_penjualan','keuntungan','kerugian']
        .forEach(id => formatOld(id + '_display', id));

    // FIX #6: hitung() dipanggil SETELAH formatOld() selesai
    // agar semua hidden input sudah punya nilai yang benar
    hitung();

    // Select2
    $('.select2-transaksi').select2({
        placeholder : '— Ketik nomor atau deskripsi transaksi —',
        allowClear  : true,
        width       : '100%',
        language    : {
            noResults : () => 'Transaksi tidak ditemukan',
            searching : () => 'Mencari...',
        },
    });

    // Jika user menghapus keuntungan/kerugian secara manual,
    // anggap sebagai "kosongkan = otomatis", langsung hitung ulang
    ['keuntungan_display','kerugian_display'].forEach(function(dispId) {
        document.getElementById(dispId)?.addEventListener('input', function () {
            // syncNominal sudah dipanggil dari oninput di HTML,
            // pastikan hidden dikosongkan jika display dikosongkan
            if (!this.value.trim()) {
                const hiddenId = dispId.replace('_display','');
                document.getElementById(hiddenId).value = '';
                hitung();
            }
        });
    });
});

// ─────────────────────────────────────────────────────────────────────────────
// VALIDASI SEBELUM SUBMIT
// ─────────────────────────────────────────────────────────────────────────────
document.getElementById('formPersediaan').addEventListener('submit', function (e) {
    const errors = [];

    // Hapus error banner lama jika ada
    const oldBanner = document.getElementById('js-error-banner');
    if (oldBanner) oldBanner.remove();

    // ── Stok akhir tidak boleh negatif ──
    const totalStok = intVal('stok_awal') + intVal('pembelian_pcs');
    const jualPcs   = intVal('penjualan_pcs');
    const stokAkhir = totalStok - jualPcs;
    if (stokAkhir < 0) {
        document.getElementById('penjualan_pcs').classList.add('is-invalid');
        errors.push(
            'Penjualan (' + jualPcs + ' pcs) melebihi stok tersedia (' + totalStok + ' pcs). ' +
            'Periksa kembali jumlah penjualan.'
        );
    } else {
        document.getElementById('penjualan_pcs').classList.remove('is-invalid');
    }

    // ── Tampilkan banner error jika ada ──
    if (errors.length > 0) {
        e.preventDefault();

        const banner = document.createElement('div');
        banner.id = 'js-error-banner';
        banner.className = 'alert alert-danger alert-dismissible fade show';
        banner.innerHTML =
            '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
            '<strong>Periksa kembali isian berikut:</strong>' +
            '<ul class="mb-0 mt-2">' +
            errors.map(msg => '<li>' + msg + '</li>').join('') +
            '</ul>' +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';

        // Sisipkan di atas form
        const formCard = document.querySelector('.form-card');
        formCard.insertAdjacentElement('beforebegin', banner);
        banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>

@endsection
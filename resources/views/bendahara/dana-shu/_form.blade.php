{{-- resources/views/bendahara/dana-shu/_form.blade.php --}}

<div class="form-group-custom">
    <label class="form-label-custom">Tanggal <span class="text-danger">*</span></label>
    <input type="date" name="tanggal"
           class="form-input-custom @error('tanggal') is-invalid @enderror"
           value="{{ old('tanggal') }}">
    @error('tanggal')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group-custom">
    <label class="form-label-custom">Keterangan <span class="text-danger">*</span></label>
    <input type="text" name="keterangan"
           class="form-input-custom @error('keterangan') is-invalid @enderror"
           value="{{ old('keterangan') }}"
           placeholder="Contoh: Alokasi SHU TB 2025">
    @error('keterangan')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group-custom">
    <label class="form-label-custom">Debet <small class="text-muted fw-normal">(Masuk)</small></label>
    <div class="input-addon-wrap">
        <span class="input-addon">Rp</span>
        <input type="number" name="debet"
               class="form-input-custom @error('debet') is-invalid @enderror"
               value="{{ old('debet') }}" min="0" step="1" placeholder="0">
    </div>
    @error('debet')
        <small class="text-danger">{{ $message }}</small>
    @enderror
    <small class="form-hint">Kosongkan jika tidak ada pemasukan</small>
</div>

<div class="form-group-custom">
    <label class="form-label-custom">Kredit <small class="text-muted fw-normal">(Keluar)</small></label>
    <div class="input-addon-wrap">
        <span class="input-addon">Rp</span>
        <input type="number" name="kredit"
               class="form-input-custom @error('kredit') is-invalid @enderror"
               value="{{ old('kredit') }}" min="0" step="1" placeholder="0">
    </div>
    @error('kredit')
        <small class="text-danger">{{ $message }}</small>
    @enderror
    <small class="form-hint">Kosongkan jika tidak ada pengeluaran</small>
</div>

<div class="form-group-custom">
    <label class="form-label-custom">Catatan <small class="text-muted fw-normal">(opsional)</small></label>
    <textarea name="catatan"
              class="form-input-custom"
              rows="2"
              placeholder="Keterangan tambahan...">{{ old('catatan') }}</textarea>
</div>
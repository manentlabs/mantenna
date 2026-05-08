<div class="ck-mobile-card level-{{ $level }}" data-id="{{ $akun->id }}" data-parent="{{ $akun->parent_id ?? 0 }}">
    {{-- Header card --}}
    <div class="ck-mobile-card-header">
        <div class="ck-mobile-info">
            <div class="ck-mobile-icon">
                <i class="bi bi-diagram-2"></i>
            </div>
            <div class="ck-mobile-details">
                <h6>{{ $akun->kode_akun }} - {{ $akun->nama_akun }}</h6>
                <p>
                    <span class="ck-badge">{{ strtoupper($akun->tipe_akun) }}</span>
                    @if($level == 0)
                        <span class="ck-badge ck-badge-induk ms-1">Induk</span>
                    @else
                        <span class="ck-badge ck-badge-sub ms-1">Sub</span>
                    @endif
                </p>
            </div>
        </div>
        @if($akun->children->count() > 0)
            <button class="ck-toggle-children" data-id="{{ $akun->id }}" title="Tampilkan sub akun">
                <i class="bi bi-caret-right-fill"></i>
            </button>
        @endif
    </div>

    {{-- Informasi tambahan (opsional) --}}
    <div class="ck-mobile-card-body">
        <div class="ck-mobile-meta">
            <div><span class="ck-meta-label">Kode Akun</span><span>{{ $akun->kode_akun }}</span></div>
            <div><span class="ck-meta-label">Nama Akun</span><span>{{ $akun->nama_akun }}</span></div>
            <div><span class="ck-meta-label">Tipe</span><span>{{ strtoupper($akun->tipe_akun) }}</span></div>
            <div><span class="ck-meta-label">Level</span><span>{{ $level == 0 ? 'Induk' : 'Sub' }}</span></div>
        </div>
    </div>

    {{-- Footer dengan tombol aksi --}}
    <div class="ck-mobile-card-footer">
        <a href="{{ route('bendahara.bagan-akun.edit', $akun->id) }}" class="ck-btn-edit-mobile">
            <i class="bi bi-pencil-square"></i> Edit
        </a>
        <form action="{{ route('bendahara.bagan-akun.destroy', $akun->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')" style="display:inline; width:100%;">
            @csrf
            @method('DELETE')
            <button type="submit" class="ck-btn-delete-mobile" style="width:100%">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </form>
    </div>

    {{-- Sub-akun (children) dengan indentasi & toggle --}}
    <div class="ck-sub-children" style="display: none; margin-left: 1rem; border-left: 2px solid var(--border); padding-left: 0.5rem;">
        @foreach($akun->children as $child)
            @include('bendahara.bagan-akun.partials.row-mobile', [
                'akun' => $child,
                'level' => $level + 1
            ])
        @endforeach
    </div>
</div>

@if($level === 0)
<script>
(function () {
    if (window._baganAkunMobileInitialized) return;
    window._baganAkunMobileInitialized = true;

    document.addEventListener('DOMContentLoaded', function () {
        // Toggle children untuk mobile
        document.querySelectorAll('.ck-toggle-children').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var parentCard = this.closest('.ck-mobile-card');
                var subChildren = parentCard.querySelector('.ck-sub-children');
                var icon = this.querySelector('i');
                if (subChildren) {
                    if (subChildren.style.display === 'none' || subChildren.style.display === '') {
                        subChildren.style.display = 'block';
                        icon.classList.remove('bi-caret-right-fill');
                        icon.classList.add('bi-caret-down-fill');
                    } else {
                        subChildren.style.display = 'none';
                        icon.classList.remove('bi-caret-down-fill');
                        icon.classList.add('bi-caret-right-fill');
                    }
                }
            });
        });
    });
}());
</script>
@endif
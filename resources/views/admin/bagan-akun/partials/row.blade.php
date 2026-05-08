<tr class="akun-row level-{{ $level }}" 
    data-id="{{ $akun->id }}" 
    data-parent="{{ $akun->parent_id ?? 0 }}"
    @if($level > 0) style="display: none;" @endif
>
    <td class="text-center">
        @if($akun->children->count() > 0)
            <a href="javascript:void(0);" class="toggle-children" data-id="{{ $akun->id }}">
                <i class="bi bi-caret-right-fill"></i> <!-- caret kanan sebagai default -->
            </a>
        @else
            {{ $loop->iteration ?? '' }}
        @endif
    </td>
    <td><strong>{{ $akun->kode_akun }}</strong></td>
    <td style="padding-left: {{ $level * 24 }}px">
        @if($level > 0)
            <i class="bi bi-arrow-return-right text-muted"></i>
        @endif
        {{ $akun->nama_akun }}
    </td>
    <td>
        <span class="badge badge-role">
            {{ strtoupper($akun->tipe_akun) }}
        </span>
    </td>
    <td>
        @if($level == 0)
            <span class="badge badge-active">Induk</span>
        @else
            <span class="badge badge-inactive">Sub</span>
        @endif
    </td>
    <td>
        <div class="action-buttons">
            <a href="{{ route('admin.bagan-akun.edit', $akun->id) }}"
               class="btn-action btn-edit">
                <i class="bi bi-pencil-square"></i>
            </a>
            <form action="{{ route('admin.bagan-akun.destroy', $akun->id) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus akun ini?')">
                @csrf
                @method('DELETE')
                <button class="btn-action btn-delete">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </td>
</tr>

@foreach($akun->children as $child)
    @include('admin.bagan-akun.partials.row', [
        'akun' => $child,
        'level' => $level + 1
    ])
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toggle sub akun
    document.querySelectorAll('.toggle-children').forEach(btn => {
        btn.addEventListener('click', function () {
            const parentId = this.dataset.id;
            const icon = this.querySelector('i');
            const rows = document.querySelectorAll(`#akunTable tbody tr[data-parent='${parentId}']`);

            const isHidden = Array.from(rows).every(r => r.style.display === 'none');

            rows.forEach(row => {
                row.style.display = isHidden ? '' : 'none';

                // Jika row punya children, sembunyikan juga semua nested children saat collapse
                if (!isHidden) {
                    const childId = row.dataset.id;
                    const nested = document.querySelectorAll(`#akunTable tbody tr[data-parent='${childId}']`);
                    nested.forEach(n => n.style.display = 'none');
                    // Ubah icon caret nested jadi default
                    const toggleBtn = row.querySelector('.toggle-children i');
                    if(toggleBtn) {
                        toggleBtn.classList.remove('bi-caret-down-fill');
                        toggleBtn.classList.add('bi-caret-right-fill');
                    }
                }
            });

            // Toggle icon
            icon.classList.toggle('bi-caret-right-fill');
            icon.classList.toggle('bi-caret-down-fill');
        });
    });

    // Search filter
    document.getElementById('searchInput')?.addEventListener('keyup', function () {
        const value = this.value.toLowerCase();
        document.querySelectorAll('#akunTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
        });
    });
});
</script>

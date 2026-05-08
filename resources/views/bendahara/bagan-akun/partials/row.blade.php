<tr class="akun-row level-{{ $level }}"
    data-id="{{ $akun->id }}"
    data-parent="{{ $akun->parent_id ?? 0 }}"
    @if($level > 0) style="display:none;" @endif>

    <td class="text-center" data-label="No">
        @if($akun->children->count() > 0)
            <a href="javascript:void(0);"
               class="toggle-children ck-toggle-icon"
               data-id="{{ $akun->id }}">
                <i class="bi bi-caret-right-fill"></i>
            </a>
        @else
            &nbsp;
        @endif
    </td>
    <td data-label="Kode">
        <strong>{{ $akun->kode_akun }}</strong>
    </td>
    <td data-label="Nama Akun" style="padding-left: {{ $level * 24 }}px">
        @if($level > 0)
            <i class="bi bi-arrow-return-right text-muted me-1"></i>
        @endif
        {{ $akun->nama_akun }}
    </td>
    <td data-label="Tipe">
        <span class="ck-badge">{{ strtoupper($akun->tipe_akun) }}</span>
    </td>
    <td data-label="Level">
        @if($level == 0)
            <span class="ck-badge ck-badge-induk">Induk</span>
        @else
            <span class="ck-badge ck-badge-sub">Sub</span>
        @endif
    </td>
    <td data-label="Aksi">
        <div class="ck-action-buttons">
            <a href="{{ route('bendahara.bagan-akun.edit', $akun->id) }}"
               class="ck-btn-icon ck-btn-edit" title="Edit">
                <i class="bi bi-pencil-square"></i>
            </a>
            <form action="{{ route('bendahara.bagan-akun.destroy', $akun->id) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus akun ini?')"
                  style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="ck-btn-icon ck-btn-delete" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </td>
</tr>

@foreach($akun->children as $child)
    @include('bendahara.bagan-akun.partials.row', [
        'akun'  => $child,
        'level' => $level + 1,
    ])
@endforeach
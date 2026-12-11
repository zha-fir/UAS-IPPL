<div class="task-actions">
    @if ($tugas->selesai)
        <form action="{{ route('tugas.batal', $tugas) }}" method="POST" class="m-0">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-aksi btn-aksi-warning" title="Batalkan status selesai" aria-label="Batalkan status selesai">
                <i class="bi bi-arrow-counterclockwise"></i><span class="d-none d-xxl-inline ms-1">Batalkan</span>
            </button>
        </form>
    @else
        <form action="{{ route('tugas.selesai', $tugas) }}" method="POST" class="m-0">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-aksi btn-aksi-success" title="Tandai selesai" aria-label="Tandai selesai">
                <i class="bi bi-check2"></i><span class="d-none d-xxl-inline ms-1">Selesai</span>
            </button>
        </form>
    @endif

    <a href="{{ route('tugas.edit', $tugas) }}" class="btn btn-aksi btn-aksi-secondary" title="Edit tugas" aria-label="Edit tugas">
        <i class="bi bi-pencil"></i><span class="d-none d-xxl-inline ms-1">Edit</span>
    </a>

    <form
        action="{{ route('tugas.destroy', $tugas) }}"
        method="POST"
        class="m-0"
        onsubmit="return confirm('Hapus tugas \"{{ $tugas->judul }}\"? Tindakan ini tidak bisa dibatalkan.');"
    >
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-aksi btn-aksi-danger" title="Hapus tugas" aria-label="Hapus tugas">
            <i class="bi bi-trash3"></i><span class="d-none d-xxl-inline ms-1">Hapus</span>
        </button>
    </form>
</div>

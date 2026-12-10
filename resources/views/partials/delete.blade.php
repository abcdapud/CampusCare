{{-- Tombol hapus dengan konfirmasi. Pakai: @include('partials.delete', ['action' => route(...)]) --}}
<form method="POST" action="{{ $action }}" class="d-inline" onsubmit="return confirm('{{ $message ?? 'Yakin ingin menghapus data ini?' }}')">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
</form>

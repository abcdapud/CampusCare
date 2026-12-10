@extends('layouts.app')
@section('title', 'Akun Admin')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Akun</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @foreach ($items as $u)
            <tr>
                <td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="badge text-bg-primary">{{ $u->roleLabel() }}</span></td>
                <td class="text-end">
                    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    @if ($u->id !== auth()->id()) @include('partials.delete', ['action' => route('admin.users.destroy', $u)]) @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    {{ $items->links() }}
    <small class="text-muted">Akun mahasiswa dan petugas dikelola lewat menu Mahasiswa dan Petugas.</small>
</div></div>
@endsection

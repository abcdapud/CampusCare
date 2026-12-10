@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / NIM">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Mahasiswa</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Kelas</th><th>Email</th><th>Laporan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $m)
            <tr>
                <td>{{ $m->nim }}</td><td>{{ $m->nama }}</td><td>{{ $m->program_studi }}</td><td><span class="badge text-bg-primary">{{ $m->kelas }}</span></td><td>{{ $m->user->email }}</td><td>{{ $m->reports_count }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.mahasiswa.edit', $m) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete', ['action' => route('admin.mahasiswa.destroy', $m)])
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

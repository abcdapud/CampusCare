@extends('layouts.app')
@section('title', 'Data Gedung')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kode gedung">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.buildings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Gedung</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Kode</th><th>Nama Gedung</th><th>Lokasi</th><th>Ruangan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $b)
            <tr>
                <td><span class="badge text-bg-light border">{{ $b->kode_gedung }}</span></td>
                <td>{{ $b->nama_gedung }}</td><td>{{ $b->lokasi ?? '-' }}</td><td>{{ $b->rooms_count }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.buildings.edit', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete', ['action' => route('admin.buildings.destroy', $b)])
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data gedung.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

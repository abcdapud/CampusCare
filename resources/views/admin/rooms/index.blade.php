@extends('layouts.app')
@section('title', 'Data Ruangan')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <select name="building_id" class="form-select w-auto">
                <option value="">Semua gedung</option>
                @foreach ($buildings as $b)<option value="{{ $b->id }}" @selected(request('building_id') == $b->id)>{{ $b->nama_gedung }}</option>@endforeach
            </select>
            <input name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari ruangan">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Ruangan</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Kode</th><th>Ruangan</th><th>Gedung</th><th>Lantai</th><th>Fasilitas</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $r)
            <tr>
                <td><span class="badge text-bg-light border">{{ $r->kode_ruangan }}</span></td>
                <td>{{ $r->nama_ruangan }}</td><td>{{ $r->building->nama_gedung }}</td><td>{{ $r->lantai }}</td><td>{{ $r->facilities_count }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.rooms.edit', $r) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete', ['action' => route('admin.rooms.destroy', $r)])
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data ruangan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

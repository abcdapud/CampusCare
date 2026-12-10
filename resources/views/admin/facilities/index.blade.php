@extends('layouts.app')
@section('title', 'Data Fasilitas')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <select name="room_id" class="form-select w-auto">
                <option value="">Semua ruangan</option>
                @foreach ($rooms as $r)<option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>{{ $r->building->kode_gedung }} - {{ $r->nama_ruangan }}</option>@endforeach
            </select>
            <select name="kondisi" class="form-select w-auto">
                <option value="">Semua kondisi</option>
                @foreach (\App\Models\Facility::KONDISI as $k)<option @selected(request('kondisi') == $k)>{{ $k }}</option>@endforeach
            </select>
            <input name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari fasilitas">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Fasilitas</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Fasilitas</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $f)
            <tr>
                <td>{{ $f->nama_fasilitas }}</td>
                <td>{{ $f->kategori }}</td>
                <td>{{ $f->room->building->nama_gedung }} / {{ $f->room->nama_ruangan }}</td>
                <td><span class="badge text-bg-{{ ['Baik' => 'success', 'Rusak' => 'danger', 'Dalam Perbaikan' => 'warning'][$f->kondisi] ?? 'secondary' }}">{{ $f->kondisi }}</span></td>
                <td class="text-end">
                    <a href="{{ route('admin.facilities.edit', $f) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete', ['action' => route('admin.facilities.destroy', $f)])
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data fasilitas.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

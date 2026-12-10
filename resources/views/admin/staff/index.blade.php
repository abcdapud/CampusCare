@extends('layouts.app')
@section('title', 'Data Petugas')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <select name="keahlian" class="form-select w-auto">
                <option value="">Semua keahlian</option>
                @foreach (\App\Models\Staff::KEAHLIAN as $k)<option @selected(request('keahlian') == $k)>{{ $k }}</option>@endforeach
            </select>
            <input name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari nama / NIP">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Petugas</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>NIP</th><th>Nama</th><th>Keahlian</th><th>Status</th><th>Tugas Aktif</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($items as $s)
            <tr>
                <td>{{ $s->nip }}</td><td>{{ $s->nama_petugas }}</td><td>{{ $s->keahlian }}</td>
                <td><span class="badge text-bg-{{ $s->status_aktif ? 'success' : 'secondary' }}">{{ $s->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>{{ $s->aktif }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.staff.edit', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete', ['action' => route('admin.staff.destroy', $s)])
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data petugas.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

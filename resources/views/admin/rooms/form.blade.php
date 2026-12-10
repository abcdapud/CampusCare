@extends('layouts.app')
@section('title', $item ? 'Edit Ruangan' : 'Tambah Ruangan')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $item ? route('admin.rooms.update', $item) : route('admin.rooms.store') }}">
        @csrf @if ($item) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Gedung</label>
                <select name="building_id" class="form-select" required>
                    <option value="">-- Pilih gedung --</option>
                    @foreach ($buildings as $b)<option value="{{ $b->id }}" @selected(old('building_id', $item?->building_id) == $b->id)>{{ $b->nama_gedung }}</option>@endforeach
                </select></div>
            <div class="col-md-6"><label class="form-label">Nama Ruangan</label>
                <input name="nama_ruangan" class="form-control" value="{{ old('nama_ruangan', $item?->nama_ruangan) }}" required></div>
            <div class="col-md-6"><label class="form-label">Kode Ruangan</label>
                <input name="kode_ruangan" class="form-control" value="{{ old('kode_ruangan', $item?->kode_ruangan) }}" required></div>
            <div class="col-md-6"><label class="form-label">Lantai</label>
                <input type="number" min="1" name="lantai" class="form-control" value="{{ old('lantai', $item?->lantai ?? 1) }}" required></div>
            <div class="col-12"><label class="form-label">Keterangan</label>
                <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $item?->keterangan) }}</textarea></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
@endsection

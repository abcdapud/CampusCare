@extends('layouts.app')
@section('title', $item ? 'Edit Gedung' : 'Tambah Gedung')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $item ? route('admin.buildings.update', $item) : route('admin.buildings.store') }}">
        @csrf @if ($item) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nama Gedung</label>
                <input name="nama_gedung" class="form-control" value="{{ old('nama_gedung', $item?->nama_gedung) }}" required></div>
            <div class="col-md-4"><label class="form-label">Kode Gedung</label>
                <input name="kode_gedung" class="form-control" value="{{ old('kode_gedung', $item?->kode_gedung) }}" required></div>
            <div class="col-12"><label class="form-label">Lokasi</label>
                <input name="lokasi" class="form-control" value="{{ old('lokasi', $item?->lokasi) }}"></div>
            <div class="col-12"><label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $item?->deskripsi) }}</textarea></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.buildings.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
@endsection

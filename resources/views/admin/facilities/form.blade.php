@extends('layouts.app')
@section('title', $item ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $item ? route('admin.facilities.update', $item) : route('admin.facilities.store') }}">
        @csrf @if ($item) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Ruangan</label>
                <select name="room_id" class="form-select" required>
                    <option value="">-- Pilih ruangan --</option>
                    @foreach ($rooms as $r)<option value="{{ $r->id }}" @selected(old('room_id', $item?->room_id) == $r->id)>{{ $r->building->nama_gedung }} - {{ $r->nama_ruangan }}</option>@endforeach
                </select></div>
            <div class="col-md-6"><label class="form-label">Nama Fasilitas</label>
                <input name="nama_fasilitas" class="form-control" value="{{ old('nama_fasilitas', $item?->nama_fasilitas) }}" required></div>
            <div class="col-md-6"><label class="form-label">Kategori <small class="text-muted">(dicocokkan dengan keahlian petugas)</small></label>
                <select name="kategori" class="form-select" required>
                    @foreach (\App\Models\Facility::KATEGORI as $k)<option @selected(old('kategori', $item?->kategori) == $k)>{{ $k }}</option>@endforeach
                </select></div>
            <div class="col-md-6"><label class="form-label">Kondisi</label>
                <select name="kondisi" class="form-select" required>
                    @foreach (\App\Models\Facility::KONDISI as $k)<option @selected(old('kondisi', $item?->kondisi ?? 'Baik') == $k)>{{ $k }}</option>@endforeach
                </select></div>
            <div class="col-12"><label class="form-label">Keterangan</label>
                <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $item?->keterangan) }}</textarea></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.facilities.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
@endsection

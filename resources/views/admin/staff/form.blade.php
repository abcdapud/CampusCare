@extends('layouts.app')
@section('title', $item ? 'Edit Petugas' : 'Tambah Petugas')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $item ? route('admin.staff.update', $item) : route('admin.staff.store') }}">
        @csrf @if ($item) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">NIP</label>
                <input name="nip" class="form-control" value="{{ old('nip', $item?->nip) }}" required></div>
            <div class="col-md-8"><label class="form-label">Nama Petugas</label>
                <input name="nama_petugas" class="form-control" value="{{ old('nama_petugas', $item?->nama_petugas) }}" required></div>
            <div class="col-md-6"><label class="form-label">Keahlian</label>
                <select name="keahlian" class="form-select" required>
                    @foreach (\App\Models\Staff::KEAHLIAN as $k)<option @selected(old('keahlian', $item?->keahlian) == $k)>{{ $k }}</option>@endforeach
                </select></div>
            <div class="col-md-6"><label class="form-label">Nomor Telepon</label>
                <input name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon', $item?->nomor_telepon) }}"></div>
            <div class="col-12"><div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status_aktif" value="1" id="aktif" @checked(old('status_aktif', $item?->status_aktif ?? true))>
                <label class="form-check-label" for="aktif">Petugas aktif (bisa menerima penugasan)</label></div></div>
            <div class="col-12"><hr class="my-1"><strong>Akun Login</strong></div>
            <div class="col-md-6"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $item?->user?->email) }}" required></div>
            <div class="col-md-6"><label class="form-label">Password @if ($item)<small class="text-muted">(kosongkan jika tidak diubah)</small>@endif</label>
                <input type="password" name="password" class="form-control" @required(! $item)></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
@endsection

@extends('layouts.app')
@section('title', $item ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $item ? route('admin.mahasiswa.update', $item) : route('admin.mahasiswa.store') }}">
        @csrf @if ($item) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">NIM</label>
                <input name="nim" class="form-control" value="{{ old('nim', $item?->nim) }}" required></div>
            <div class="col-md-8"><label class="form-label">Nama Lengkap</label>
                <input name="nama" class="form-control" value="{{ old('nama', $item?->nama) }}" required></div>
            <div class="col-md-6"><label class="form-label">Program Studi</label>
                <input name="program_studi" class="form-control" value="{{ old('program_studi', $item?->program_studi ?? 'Teknik Multimedia Jaringan') }}" required></div>
            <div class="col-md-3"><label class="form-label">Kelas</label>
                <input name="kelas" class="form-control" value="{{ old('kelas', $item?->kelas ?? 'TMJ 3C') }}" required></div>
            <div class="col-md-6"><label class="form-label">Fakultas / Jurusan</label>
                <input name="fakultas" class="form-control" value="{{ old('fakultas', $item?->fakultas) }}"></div>
            <div class="col-md-6"><label class="form-label">Nomor Telepon</label>
                <input name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon', $item?->nomor_telepon) }}"></div>
            <div class="col-12"><hr class="my-1"><strong>Akun Login</strong></div>
            <div class="col-md-6"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $item?->user?->email) }}" required></div>
            <div class="col-md-6"><label class="form-label">Password @if ($item)<small class="text-muted">(kosongkan jika tidak diubah)</small>@endif</label>
                <input type="password" name="password" class="form-control" @required(! $item)></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
@endsection

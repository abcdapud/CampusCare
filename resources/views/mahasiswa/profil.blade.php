@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<div class="card"><div class="card-body">
    <dl class="row mb-0">
        <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $mahasiswa->nama }}</dd>
        <dt class="col-sm-3">NIM</dt><dd class="col-sm-9">{{ $mahasiswa->nim }}</dd>
        <dt class="col-sm-3">Program Studi</dt><dd class="col-sm-9">{{ $mahasiswa->program_studi }}</dd>
        <dt class="col-sm-3">Fakultas / Jurusan</dt><dd class="col-sm-9">{{ $mahasiswa->fakultas ?? '-' }}</dd>
        <dt class="col-sm-3">Nomor Telepon</dt><dd class="col-sm-9">{{ $mahasiswa->nomor_telepon ?? '-' }}</dd>
        <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ auth()->user()->email }}</dd>
        <dt class="col-sm-3">Jumlah Laporan</dt><dd class="col-sm-9">{{ $mahasiswa->reports_count }}</dd>
    </dl>
    <small class="text-muted d-block mt-3">Untuk mengubah data profil, hubungi admin.</small>
</div></div>
@endsection

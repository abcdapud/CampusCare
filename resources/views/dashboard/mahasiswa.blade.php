@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')
@section('content')
<div class="mb-3"><h5 class="mb-0">Halo, {{ $mahasiswa->nama }}</h5><small class="text-muted">{{ $mahasiswa->nim }} · {{ $mahasiswa->program_studi }} · {{ $mahasiswa->kelas }}</small></div>
<div class="row g-3">
    @include('dashboard._card', ['label' => 'Total Laporan', 'value' => $total, 'icon' => 'bi-clipboard2', 'color' => 'primary'])
    @include('dashboard._card', ['label' => 'Sedang Berjalan', 'value' => $berjalan, 'icon' => 'bi-hourglass-split', 'color' => 'warning'])
    @include('dashboard._card', ['label' => 'Selesai', 'value' => $selesai, 'icon' => 'bi-check2-circle', 'color' => 'success'])
    @include('dashboard._card', ['label' => 'Ditolak', 'value' => $ditolak, 'icon' => 'bi-x-circle', 'color' => 'danger'])
</div>
<div class="card mt-3"><div class="card-body">
    <div class="d-flex justify-content-between mb-2"><h6 class="fw-bold">Laporan Terbaru</h6>
        <a href="{{ route('mhs.laporan.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Buat Laporan</a></div>
    @forelse ($terbaru as $r)
        <a href="{{ route('mhs.laporan.show', $r) }}" class="d-flex justify-content-between text-decoration-none text-body border-bottom py-2">
            <span>{{ $r->judul_laporan }}<br><small class="text-muted">{{ $r->facility->room->building->nama_gedung }} / {{ $r->facility->nama_fasilitas }}</small></span>
            @include('partials.status', ['report' => $r])
        </a>
    @empty <div class="text-muted">Anda belum membuat laporan.</div> @endforelse
</div></div>
@endsection

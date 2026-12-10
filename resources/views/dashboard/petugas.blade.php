@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
<div class="mb-3"><h5 class="mb-0">Halo, {{ $staff->nama_petugas }}</h5>
    <small class="text-muted">Keahlian: {{ $staff->keahlian }} - {{ $staff->status_aktif ? 'Aktif' : 'Nonaktif' }}</small></div>
<div class="row g-3">
    @include('dashboard._card', ['label' => 'Tugas Aktif', 'value' => $aktif, 'icon' => 'bi-list-task', 'color' => 'warning'])
    @include('dashboard._card', ['label' => 'Tugas Selesai', 'value' => $selesai, 'icon' => 'bi-check2-circle', 'color' => 'success'])
</div>
<div class="card mt-3"><div class="card-body">
    <h6 class="fw-bold">Tugas yang Perlu Dikerjakan</h6>
    @forelse ($tugas as $t)
        <a href="{{ route('petugas.tugas.show', $t) }}" class="d-flex justify-content-between text-decoration-none text-body border-bottom py-2">
            <span>{{ $t->report->judul_laporan }}<br><small class="text-muted">{{ $t->report->facility->room->building->nama_gedung }} / {{ $t->report->facility->room->nama_ruangan }}</small></span>
            @include('partials.status', ['report' => $t->report])
        </a>
    @empty <div class="text-muted">Tidak ada tugas aktif.</div> @endforelse
</div></div>
@endsection

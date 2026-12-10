@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-3">
    <h5 class="mb-1">Selamat datang, {{ auth()->user()->name }}</h5>
    <p class="text-muted mb-0">Ringkasan pengelolaan fasilitas dan laporan kerusakan kampus.</p>
</div>
<div class="row g-3">
    @include('dashboard._card', ['label' => 'Total Laporan', 'value' => $totalLaporan, 'icon' => 'bi-clipboard2-pulse', 'color' => 'primary'])
    @include('dashboard._card', ['label' => 'Belum Selesai', 'value' => $belumSelesai, 'icon' => 'bi-hourglass-split', 'color' => 'warning'])
    @include('dashboard._card', ['label' => 'Selesai', 'value' => $selesai, 'icon' => 'bi-check2-circle', 'color' => 'success'])
</div>
<div class="row g-3 mt-1">
    <div class="col-12 col-lg-5">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Distribusi Status Laporan</h6>
            <div style="height:260px"><canvas id="statusChart" aria-label="Grafik distribusi status laporan"></canvas></div>
        </div></div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Laporan Berdasarkan Gedung</h6>
            <div style="height:260px"><canvas id="buildingChart" aria-label="Grafik laporan berdasarkan gedung"></canvas></div>
        </div></div>
    </div>
</div>
<div class="row g-3 mt-1">
    <div class="col-12 col-xl-7">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Laporan Terbaru</h6>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            @forelse ($terbaru as $item)
                <a href="{{ route('laporan.show', $item) }}" class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom text-decoration-none text-body">
                    <span class="min-w-0">{{ $item->judul_laporan }}<br><small class="text-muted">{{ $item->facility->room->kode_ruangan }} · {{ $item->facility->nama_fasilitas }}</small></span>
                    @include('partials.status', ['report' => $item])
                </a>
            @empty
                <p class="text-muted mb-0">Belum ada laporan masuk.</p>
            @endforelse
        </div></div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Data Master</h6>
            <div class="row g-2">
                @foreach ($jumlah as $label => $n)
                    <div class="col-6"><div class="border rounded p-3 h-100"><div class="text-muted small">{{ $label }}</div><div class="fs-4 fw-semibold">{{ $n }}</div></div></div>
                @endforeach
            </div>
        </div></div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusLabels = @json($status->keys()->values());
    const statusValues = @json($status->values()->values());
    const buildingLabels = @json($perGedung->pluck('nama_gedung'));
    const buildingValues = @json($perGedung->pluck('total'));
    const statusCanvas = document.getElementById('statusChart');
    const buildingCanvas = document.getElementById('buildingChart');
    if (statusCanvas) new Chart(statusCanvas, {
        type: 'doughnut',
        data: { labels: statusLabels, datasets: [{ data: statusValues, borderWidth: 2, hoverOffset: 7 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, cutout: '65%' }
    });
    if (buildingCanvas) new Chart(buildingCanvas, {
        type: 'bar',
        data: { labels: buildingLabels, datasets: [{ label: 'Jumlah laporan', data: buildingValues, borderRadius: 7 }] },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
});
</script>
@endpush
@endsection

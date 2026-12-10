@extends('layouts.app')
@section('title', 'Laporan Kerusakan')
@section('content')
<div class="card"><div class="card-body">
    <form class="row g-2 mb-3" method="GET">
        <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>
            @foreach (\App\Models\Report::STATUSES as $s)<option @selected(request('status') == $s)>{{ $s }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="prioritas" class="form-select"><option value="">Semua prioritas</option>
            @foreach (\App\Models\Report::PRIORITAS as $p)<option @selected(request('prioritas') == $p)>{{ $p }}</option>@endforeach</select></div>
        <div class="col-md-3"><select name="building_id" class="form-select"><option value="">Semua gedung</option>
            @foreach ($buildings as $b)<option value="{{ $b->id }}" @selected(request('building_id') == $b->id)>{{ $b->nama_gedung }}</option>@endforeach</select></div>
        <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Judul / nama / NIM"></div>
        <div class="col-md-1"><button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i></button></div>
    </form>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Tanggal</th><th>Laporan</th><th>Lokasi</th><th>Pelapor</th><th>Prioritas</th><th>Status</th><th>Petugas</th><th></th></tr></thead>
        <tbody>
        @forelse ($items as $r)
            <tr>
                <td class="text-nowrap">{{ $r->tanggal_laporan->format('d/m/Y') }}</td>
                <td>{{ $r->judul_laporan }}</td>
                <td>{{ $r->facility->room->building->kode_gedung }} / {{ $r->facility->room->nama_ruangan }}<br><small class="text-muted">{{ $r->facility->nama_fasilitas }}</small></td>
                <td>{{ $r->mahasiswa->nama }}</td>
                <td>@if ($r->prioritas)<span class="badge text-bg-{{ $r->prioritasColor() }}">{{ $r->prioritas }}</span>@else - @endif</td>
                <td>@include('partials.status', ['report' => $r])</td>
                <td>{{ $r->activeAssignment?->staff?->nama_petugas ?? '-' }}</td>
                <td class="text-end"><a href="{{ route('laporan.show', $r) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada laporan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

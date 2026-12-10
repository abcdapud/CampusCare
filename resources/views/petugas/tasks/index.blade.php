@extends('layouts.app')
@section('title', 'Tugas Saya')
@section('content')
<div class="card"><div class="card-body">
    <form class="d-flex gap-2 mb-3" method="GET">
        <select name="status" class="form-select w-auto"><option value="">Semua penugasan</option>
            @foreach (['Aktif', 'Selesai', 'Dibatalkan'] as $s)<option @selected(request('status') == $s)>{{ $s }}</option>@endforeach</select>
        <button class="btn btn-outline-primary"><i class="bi bi-funnel"></i></button>
    </form>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Ditugaskan</th><th>Laporan</th><th>Lokasi</th><th>Prioritas</th><th>Status Laporan</th><th>Penugasan</th><th></th></tr></thead>
        <tbody>
        @forelse ($items as $t)
            <tr>
                <td class="text-nowrap">{{ $t->tanggal_penugasan->format('d/m/Y') }}</td>
                <td>{{ $t->report->judul_laporan }}</td>
                <td>{{ $t->report->facility->room->building->nama_gedung }} / {{ $t->report->facility->room->nama_ruangan }}</td>
                <td>@if ($t->report->prioritas)<span class="badge text-bg-{{ $t->report->prioritasColor() }}">{{ $t->report->prioritas }}</span>@endif</td>
                <td>@include('partials.status', ['report' => $t->report])</td>
                <td><span class="badge text-bg-{{ ['Aktif' => 'primary', 'Selesai' => 'success', 'Dibatalkan' => 'secondary'][$t->status_penugasan] ?? 'secondary' }}">{{ $t->status_penugasan }}</span></td>
                <td class="text-end"><a href="{{ route('petugas.tugas.show', $t) }}" class="btn btn-sm btn-outline-primary">Buka</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada tugas.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

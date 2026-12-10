@extends('layouts.app')
@section('title', 'Laporan Saya')
@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <select name="status" class="form-select w-auto"><option value="">Semua status</option>
                @foreach (\App\Models\Report::STATUSES as $s)<option @selected(request('status') == $s)>{{ $s }}</option>@endforeach</select>
            <input name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari judul">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('mhs.laporan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Laporan</a>
    </div>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Tanggal</th><th>Judul</th><th>Lokasi</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($items as $r)
            <tr>
                <td class="text-nowrap">{{ $r->tanggal_laporan->format('d/m/Y') }}</td>
                <td>{{ $r->judul_laporan }}</td>
                <td>{{ $r->facility->room->building->kode_gedung }} / {{ $r->facility->room->nama_ruangan }}<br><small class="text-muted">{{ $r->facility->nama_fasilitas }}</small></td>
                <td>@include('partials.status', ['report' => $r])</td>
                <td class="text-end"><a href="{{ route('mhs.laporan.show', $r) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada laporan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links() }}
</div></div>
@endsection

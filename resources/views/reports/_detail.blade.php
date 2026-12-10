<div class="card mb-3"><div class="card-body">
    <div class="d-flex justify-content-between align-items-start">
        <h5 class="fw-bold">{{ $report->judul_laporan }}</h5>
        <div>@if ($report->prioritas)<span class="badge text-bg-{{ $report->prioritasColor() }}">Prioritas {{ $report->prioritas }}</span>@endif
            @include('partials.status', ['report' => $report])</div>
    </div>
    <p class="mb-3">{{ $report->deskripsi }}</p>
    <dl class="row mb-0 small">
        <dt class="col-sm-3">Pelapor</dt><dd class="col-sm-9">{{ $report->mahasiswa->nama }} ({{ $report->mahasiswa->nim }})</dd>
        <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9">{{ $report->tanggal_laporan->format('d F Y') }}</dd>
        <dt class="col-sm-3">Gedung</dt><dd class="col-sm-9">{{ $report->facility->room->building->nama_gedung }}</dd>
        <dt class="col-sm-3">Ruangan</dt><dd class="col-sm-9">{{ $report->facility->room->nama_ruangan }} (lantai {{ $report->facility->room->lantai }})</dd>
        <dt class="col-sm-3">Fasilitas</dt><dd class="col-sm-9">{{ $report->facility->nama_fasilitas }} - {{ $report->facility->kategori }}</dd>
        @if ($report->alasan_penolakan)<dt class="col-sm-3 text-danger">Alasan ditolak</dt><dd class="col-sm-9">{{ $report->alasan_penolakan }}</dd>@endif
    </dl>
    @if ($report->foto_kerusakan)
        <div class="mt-3"><div class="small text-muted mb-1">Foto kerusakan</div>
            <a href="{{ asset('storage/'.$report->foto_kerusakan) }}" target="_blank"><img src="{{ asset('storage/'.$report->foto_kerusakan) }}" class="img-thumbnail" style="max-height:220px" alt="Foto kerusakan"></a></div>
    @endif
</div></div>

@if ($report->assignments->isNotEmpty())
<div class="card mb-3"><div class="card-body">
    <h6 class="fw-bold">Riwayat Penugasan</h6>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Tanggal</th><th>Petugas</th><th>Status</th><th>Catatan</th></tr></thead>
        <tbody>@foreach ($report->assignments as $a)
            <tr><td>{{ $a->tanggal_penugasan->format('d/m/Y') }}</td><td>{{ $a->staff->nama_petugas }}</td>
                <td><span class="badge text-bg-{{ ['Aktif' => 'primary', 'Selesai' => 'success', 'Dibatalkan' => 'secondary'][$a->status_penugasan] ?? 'secondary' }}">{{ $a->status_penugasan }}</span></td>
                <td>{{ $a->catatan_perbaikan ?? $a->catatan_penugasan ?? '-' }}
                    @if ($a->foto_perbaikan)<br><a href="{{ asset('storage/'.$a->foto_perbaikan) }}" target="_blank">Foto perbaikan</a>@endif</td></tr>
        @endforeach</tbody>
    </table></div>
</div></div>
@endif

<div class="card"><div class="card-body">
    <h6 class="fw-bold mb-3">Riwayat Penanganan</h6>
    <ul class="list-unstyled mb-0">
    @foreach ($report->histories as $h)
        <li class="d-flex gap-3 pb-3">
            <div class="text-primary"><i class="bi bi-record-circle"></i></div>
            <div>
                <div>@if ($h->status_sebelumnya)<span class="text-muted">{{ $h->status_sebelumnya }} &rarr;</span> @endif<strong>{{ $h->status_baru }}</strong></div>
                @if ($h->catatan)<div class="small">{{ $h->catatan }}</div>@endif
                <div class="small text-muted">{{ $h->tanggal_perubahan->format('d/m/Y H:i') }} oleh {{ $h->user?->name ?? 'sistem' }}</div>
            </div>
        </li>
    @endforeach
    </ul>
</div></div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Laporan per Status</h6>
            @foreach (\App\Models\Report::STATUSES as $s)
                @php($n = $status[$s] ?? 0)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge text-bg-{{ (new \App\Models\Report(['status' => $s]))->statusColor() }}">{{ $s }}</span>
                    <div class="flex-grow-1 mx-3"><div class="progress" style="height:8px"><div class="progress-bar" style="width: {{ $totalLaporan ? round($n / $totalLaporan * 100) : 0 }}%"></div></div></div>
                    <strong>{{ $n }}</strong>
                </div>
            @endforeach
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Laporan per Gedung</h6>
            @forelse ($perGedung as $g)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $g->nama_gedung }}</span><strong>{{ $g->total }}</strong></div>
            @empty <div class="text-muted">Belum ada laporan.</div> @endforelse
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Beban Tugas Petugas</h6>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Petugas</th><th>Keahlian</th><th>Aktif</th><th>Selesai</th></tr></thead>
                <tbody>@forelse ($perPetugas as $p)
                    <tr><td>{{ $p->nama_petugas }}@unless($p->status_aktif) <span class="badge text-bg-secondary">nonaktif</span>@endunless</td><td>{{ $p->keahlian }}</td><td>{{ $p->aktif }}</td><td>{{ $p->selesai }}</td></tr>
                @empty <tr><td colspan="4" class="text-muted">Belum ada petugas.</td></tr> @endforelse</tbody>
            </table></div>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Laporan Terbaru</h6>
            @forelse ($terbaru as $r)
                <a href="{{ route('laporan.show', $r) }}" class="d-flex justify-content-between text-decoration-none text-body border-bottom py-2">
                    <span>{{ $r->judul_laporan }}<br><small class="text-muted">{{ $r->facility->room->building->nama_gedung }} - {{ $r->mahasiswa->nama }}</small></span>
                    @include('partials.status', ['report' => $r])
                </a>
            @empty <div class="text-muted">Belum ada laporan.</div> @endforelse
        </div></div>
    </div>
</div>

@extends('layouts.app')
@section('title', 'Detail Laporan #'.$report->id)
@section('content')
<a href="{{ $backRoute }}" class="btn btn-sm btn-light mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
@php($isAdmin = auth()->user()->hasRole('admin'))
<div class="row g-3">
    <div class="col-lg-{{ $isAdmin ? 7 : 12 }}">@include('reports._detail')</div>

    @if ($isAdmin)
    <div class="col-lg-5">
        @if ($report->status === 'Menunggu')
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold">Verifikasi Laporan</h6>
                <form method="POST" action="{{ route('laporan.verify', $report) }}">@csrf
                    <label class="form-label">Prioritas</label>
                    <select name="prioritas" class="form-select mb-2" required>
                        @foreach (\App\Models\Report::PRIORITAS as $p)<option @selected($p === 'Sedang')>{{ $p }}</option>@endforeach
                    </select>
                    <textarea name="catatan" class="form-control mb-2" rows="2" placeholder="Catatan (opsional)"></textarea>
                    <button class="btn btn-success w-100">Setujui &amp; Verifikasi</button>
                </form>
            </div></div>
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold text-danger">Tolak Laporan</h6>
                <form method="POST" action="{{ route('laporan.reject', $report) }}">@csrf
                    <textarea name="alasan_penolakan" class="form-control mb-2" rows="2" placeholder="Alasan penolakan (wajib)" required></textarea>
                    <button class="btn btn-outline-danger w-100">Tolak</button>
                </form>
            </div></div>
        @endif

        @if (in_array($report->status, ['Diverifikasi', 'Ditugaskan', 'Diproses']) && $rekomendasi)
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold">{{ $report->status === 'Diverifikasi' ? 'Tugaskan Petugas' : 'Penugasan Ulang' }}</h6>
                @if ($report->activeAssignment)
                    <div class="alert alert-info py-2 small">Saat ini: <strong>{{ $report->activeAssignment->staff->nama_petugas }}</strong></div>
                @endif
                <div class="small text-muted mb-2">Kategori fasilitas: <strong>{{ $report->facility->kategori }}</strong>. Rekomendasi berdasarkan kecocokan keahlian dan beban tugas.</div>
                <form method="POST" action="{{ route('laporan.assign', $report) }}">@csrf
                    @forelse ($rekomendasi as $i => $s)
                        <label class="d-flex align-items-center gap-2 border rounded p-2 mb-2" style="cursor:pointer">
                            <input type="radio" name="staff_id" value="{{ $s->id }}" class="form-check-input mt-0" @checked($i === 0) required>
                            <span class="flex-grow-1">{{ $s->nama_petugas }}
                                @if ($i === 0)<span class="badge text-bg-success">Rekomendasi</span>@endif<br>
                                <small class="text-muted">{{ $s->keahlian }}@if ($s->cocok) (cocok)@endif - {{ $s->tugas_aktif }} tugas aktif</small></span>
                            <span class="badge text-bg-light border">Skor {{ $s->skor }}</span>
                        </label>
                    @empty
                        <div class="text-muted">Tidak ada petugas aktif.</div>
                    @endforelse
                    <textarea name="catatan_penugasan" class="form-control mb-2" rows="2" placeholder="Catatan penugasan (opsional)"></textarea>
                    <button class="btn btn-primary w-100" @disabled($rekomendasi->isEmpty())>Simpan Penugasan</button>
                </form>
            </div></div>
        @endif

        @if ($report->status === 'Menunggu Pemeriksaan')
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold">Periksa Hasil Pengerjaan</h6>
                @if ($report->activeAssignment)
                    <div class="small mb-2"><strong>Catatan petugas:</strong> {{ $report->activeAssignment->catatan_perbaikan }}</div>
                    @if ($report->activeAssignment->foto_perbaikan)
                        <a href="{{ asset('storage/'.$report->activeAssignment->foto_perbaikan) }}" target="_blank"><img src="{{ asset('storage/'.$report->activeAssignment->foto_perbaikan) }}" class="img-thumbnail mb-2" style="max-height:180px" alt="Foto perbaikan"></a>
                    @endif
                @endif
                <form method="POST" action="{{ route('laporan.approve', $report) }}" class="mb-3">@csrf
                    <textarea name="catatan" class="form-control mb-2" rows="2" placeholder="Catatan (opsional)"></textarea>
                    <button class="btn btn-success w-100">Setujui &amp; Selesaikan</button>
                </form>
                <form method="POST" action="{{ route('laporan.sendback', $report) }}">@csrf
                    <textarea name="catatan" class="form-control mb-2" rows="2" placeholder="Alasan dikembalikan (wajib)" required></textarea>
                    <button class="btn btn-outline-warning w-100">Kembalikan ke Petugas</button>
                </form>
            </div></div>
        @endif
    </div>
    @endif
</div>
@endsection

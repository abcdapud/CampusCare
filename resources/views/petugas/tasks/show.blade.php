@extends('layouts.app')
@section('title', 'Detail Tugas')
@section('content')
<a href="{{ route('petugas.tugas.index') }}" class="btn btn-sm btn-light mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="alert alert-info small">Ditugaskan oleh <strong>{{ $assignment->coordinator->name }}</strong> pada {{ $assignment->tanggal_penugasan->format('d F Y') }}.
            @if ($assignment->catatan_penugasan)<br>Catatan: {{ $assignment->catatan_penugasan }}@endif</div>
        @include('reports._detail')
    </div>
    <div class="col-lg-5">
        @if ($assignment->status_penugasan !== 'Aktif')
            <div class="alert alert-secondary">Penugasan ini berstatus <strong>{{ $assignment->status_penugasan }}</strong>.</div>
        @elseif ($report->status === 'Ditugaskan')
            <div class="card"><div class="card-body">
                <h6 class="fw-bold">Mulai Pengerjaan</h6>
                <p class="small text-muted">Tekan tombol ini saat Anda mulai memperbaiki.</p>
                <form method="POST" action="{{ route('petugas.tugas.start', $assignment) }}">@csrf
                    <button class="btn btn-warning w-100"><i class="bi bi-play-fill"></i> Mulai Kerjakan</button></form>
            </div></div>
        @elseif ($report->status === 'Diproses')
            <div class="card"><div class="card-body">
                <h6 class="fw-bold">Kirim Hasil Pengerjaan</h6>
                <form method="POST" action="{{ route('petugas.tugas.submit', $assignment) }}" enctype="multipart/form-data">@csrf
                    <label class="form-label">Catatan tindakan perbaikan</label>
                    <textarea name="catatan_perbaikan" rows="3" class="form-control mb-2" required>{{ old('catatan_perbaikan') }}</textarea>
                    <label class="form-label">Foto hasil perbaikan <small class="text-muted">(opsional, maks 2 MB)</small></label>
                    <input type="file" name="foto_perbaikan" accept="image/*" class="form-control mb-3">
                    <button class="btn btn-success w-100">Kirim untuk Diperiksa</button>
                </form>
            </div></div>
        @elseif ($report->status === 'Menunggu Pemeriksaan')
            <div class="alert alert-warning">Hasil pengerjaan sudah dikirim dan menunggu pemeriksaan Admin.</div>
        @endif
    </div>
</div>
@endsection

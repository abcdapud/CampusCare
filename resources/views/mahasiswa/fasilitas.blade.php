@extends('layouts.app')
@section('title', 'Gedung, Ruangan & Fasilitas')
@section('content')
<div class="accordion" id="acc">
@forelse ($buildings as $b)
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#b{{ $b->id }}">
                <i class="bi bi-building me-2"></i> {{ $b->nama_gedung }} <span class="badge text-bg-light border ms-2">{{ $b->kode_gedung }}</span>
            </button>
        </h2>
        <div id="b{{ $b->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#acc">
            <div class="accordion-body">
                @forelse ($b->rooms as $r)
                    <div class="mb-3">
                        <strong>{{ $r->nama_ruangan }}</strong> <small class="text-muted">({{ $r->kode_ruangan }}, lantai {{ $r->lantai }})</small>
                        <ul class="mb-0">
                            @forelse ($r->facilities as $f)
                                <li>{{ $f->nama_fasilitas }} <small class="text-muted">- {{ $f->kategori }}</small>
                                    <span class="badge text-bg-{{ ['Baik' => 'success', 'Rusak' => 'danger', 'Dalam Perbaikan' => 'warning'][$f->kondisi] ?? 'secondary' }}">{{ $f->kondisi }}</span></li>
                            @empty <li class="text-muted">Belum ada fasilitas.</li> @endforelse
                        </ul>
                    </div>
                @empty <div class="text-muted">Belum ada ruangan.</div> @endforelse
            </div>
        </div>
    </div>
@empty
    <div class="text-muted">Belum ada data gedung.</div>
@endforelse
</div>
@endsection

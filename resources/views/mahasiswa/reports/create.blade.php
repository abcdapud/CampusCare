@extends('layouts.app')
@section('title', 'Buat Laporan Kerusakan')
@section('content')
@php
    $tree = $buildings->map(fn ($b) => [
        'id' => $b->id, 'nama' => $b->nama_gedung,
        'rooms' => $b->rooms->map(fn ($r) => [
            'id' => $r->id, 'nama' => $r->nama_ruangan.' (Lt. '.$r->lantai.')',
        ])->values(),
    ])->values();
@endphp
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('mhs.laporan.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">1. Gedung</label>
                <select id="building" class="form-select"><option value="">-- Pilih gedung --</option></select></div>
            <div class="col-md-4"><label class="form-label">2. Ruangan</label>
                <select id="room" name="room_id" class="form-select" required disabled><option value="">-- Pilih ruangan --</option></select></div>
            <div class="col-md-6"><label class="form-label">3. Fasilitas yang rusak</label>
                <input type="text" name="nama_fasilitas" class="form-control" value="{{ old('nama_fasilitas') }}" placeholder="Contoh: AC, lampu, kursi, proyektor" required></div>
            <div class="col-md-6"><label class="form-label">Kategori fasilitas</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih kategori --</option>
                    @foreach (\App\Models\Facility::KATEGORI as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select></div>
            <div class="col-12"><label class="form-label">Judul Laporan</label>
                <input name="judul_laporan" class="form-control" value="{{ old('judul_laporan') }}" required></div>
            <div class="col-12"><label class="form-label">Deskripsi Kerusakan</label>
                <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi') }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Foto Kerusakan <small class="text-muted">(maks 2 MB)</small></label>
                <input type="file" name="foto_kerusakan" accept="image/*" class="form-control"></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Kirim Laporan</button>
            <a href="{{ route('mhs.laporan.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
@endsection
@push('scripts')
<script>
    const tree = @json($tree);
    const oldRoom = @json(old('room_id'));
    const b = document.getElementById('building'), r = document.getElementById('room');

    const fill = (el, items, placeholder) => {
        el.innerHTML = '<option value="">' + placeholder + '</option>';
        items.forEach(i => el.add(new Option(i.nama, i.id)));
        el.disabled = items.length === 0;
    };
    fill(b, tree, '-- Pilih gedung --');
    b.disabled = false;

    b.addEventListener('change', () => {
        const g = tree.find(x => x.id == b.value);
        fill(r, g ? g.rooms : [], '-- Pilih ruangan --');
    });
    if (oldRoom) {
        const g = tree.find(x => x.rooms.some(room => room.id == oldRoom));
        if (g) {
            b.value = g.id;
            fill(r, g.rooms, '-- Pilih ruangan --');
            r.value = oldRoom;
        }
    }
</script>
@endpush
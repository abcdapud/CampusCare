@extends('layouts.app')
@section('title', $item ? 'Edit Akun' : 'Tambah Akun')
@section('content')
<div class="card"><div class="card-body">
    <form method="POST" action="{{ $item ? route('admin.users.update', $item) : route('admin.users.store') }}">
        @csrf @if ($item) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama</label>
                <input name="name" class="form-control" value="{{ old('name', $item?->name) }}" required></div>
            <div class="col-md-6"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $item?->email) }}" required></div>
            <div class="col-md-6"><label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" @selected(old('role', $item?->role) == 'admin')>Admin</option>
                </select></div>
            <div class="col-md-6"><label class="form-label">Password @if ($item)<small class="text-muted">(kosongkan jika tidak diubah)</small>@endif</label>
                <input type="password" name="password" class="form-control" @required(! $item)></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
@endsection

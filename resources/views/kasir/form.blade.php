@extends('layouts.app')
@section('title', $aksi . ' Akun Kasir')
@section('content')
<div class="container-fluid px-0"><div class="mb-4"><h3 class="fw-bold mb-1">{{ $aksi }} Akun Kasir</h3><p class="text-muted mb-0">Akun ini otomatis memiliki role Kasir.</p></div>
<div class="card border-0 shadow-sm"><div class="card-body"><form action="{{ $aksi === 'Tambah' ? route('admin.kasir.store') : route('admin.kasir.update', $kasir) }}" method="POST">
    @csrf @if ($aksi === 'Edit') @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Nama Lengkap</label><input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $kasir->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $kasir->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Password @if ($aksi === 'Edit')<small class="text-muted">(Kosongkan jika tidak diganti)</small>@endif</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $aksi === 'Tambah' ? 'required' : '' }}>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <a href="{{ route('admin.kasir.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan</button>
</form></div></div></div>
@endsection

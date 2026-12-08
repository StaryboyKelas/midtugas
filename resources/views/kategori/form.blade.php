@extends('layouts.app')
@section('title', $aksi . ' Kategori')
@section('content')
<div class="container-fluid px-0"><div class="mb-4"><h3 class="fw-bold mb-1">{{ $aksi }} Kategori</h3><p class="text-muted mb-0">Isi nama kategori barang.</p></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ $aksi === 'Tambah' ? route('admin.kategori.store') : route('admin.kategori.update', $kategori) }}" method="POST">
        @csrf @if ($aksi === 'Edit') @method('PUT') @endif
        <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>@error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan</button>
    </form>
</div></div></div>
@endsection

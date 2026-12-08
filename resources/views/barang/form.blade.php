@extends('layouts.app')
@section('title', $aksi . ' Barang')
@section('content')
<div class="container-fluid px-0"><div class="mb-4"><h3 class="fw-bold mb-1">{{ $aksi }} Barang</h3><p class="text-muted mb-0">Lengkapi informasi barang toko.</p></div>
<div class="card border-0 shadow-sm"><div class="card-body"><form action="{{ $aksi === 'Tambah' ? route('admin.barang.store') : route('admin.barang.update', $barang) }}" method="POST">
    @csrf @if ($aksi === 'Edit') @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Kode Barang</label><input name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror" value="{{ old('kode_barang', $barang->kode_barang) }}" required>@error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Nama Barang</label><input name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" value="{{ old('nama_barang', $barang->nama_barang) }}" required>@error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Kategori</label><select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required><option value="">Pilih kategori</option>@foreach ($kategoris as $kategori)<option value="{{ $kategori->id }}" @selected(old('kategori_id', $barang->kategori_id) == $kategori->id)>{{ $kategori->nama_kategori }}</option>@endforeach</select>@error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3"><label class="form-label">Harga (Rp)</label><input type="number" min="0" step="0.01" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $barang->harga) }}" required>@error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3"><label class="form-label">Stok</label><input type="number" min="0" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $barang->stok ?? 0) }}" required>@error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    </div>
    <div class="mt-4"><a href="{{ route('admin.barang.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan</button></div>
</form></div></div></div>
@endsection

@extends('layouts.app')
@section('title', 'Data Barang')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><h3 class="fw-bold mb-1">Data Barang</h3><p class="text-muted mb-0">Daftar barang dan stok yang tersedia di toko.</p></div>
        @if ($bisaKelola)<a href="{{ route('admin.barang.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a>@endif
    </div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th class="ps-3">No.</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th>@if ($bisaKelola)<th class="text-end pe-3">Aksi</th>@endif</tr></thead><tbody>
        @forelse ($data as $barang)
            <tr><td class="ps-3">{{ $loop->iteration }}</td><td>{{ $barang->kode_barang }}</td><td class="fw-semibold">{{ $barang->nama_barang }}</td><td>{{ $barang->kategori->nama_kategori }}</td><td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td><td><span class="badge {{ $barang->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $barang->stok }}</span></td>
            @if ($bisaKelola)<td class="text-end pe-3"><a href="{{ route('admin.barang.edit', $barang) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a><form action="{{ route('admin.barang.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form></td>@endif
            </tr>
        @empty<tr><td colspan="{{ $bisaKelola ? 7 : 6 }}" class="text-center text-muted py-4">Belum ada data barang.</td></tr>@endforelse
        </tbody></table></div></div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Kategori Barang')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div><h3 class="fw-bold mb-1">Kategori Barang</h3><p class="text-muted mb-0">Kelola kategori untuk mengelompokkan barang toko.</p></div>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">No.</th><th>Nama Kategori</th><th>Jumlah Barang</th><th class="text-end pe-3">Aksi</th></tr></thead><tbody>
        @forelse ($data as $kategori)
            <tr><td class="ps-3">{{ $loop->iteration }}</td><td class="fw-semibold">{{ $kategori->nama_kategori }}</td><td>{{ $kategori->barangs_count }} barang</td><td class="text-end pe-3">
                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
            </td></tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
        @endforelse
        </tbody></table>
    </div></div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Data Kasir')
@section('content')
<div class="container-fluid px-0"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><h3 class="fw-bold mb-1">Data Kasir</h3><p class="text-muted mb-0">Kelola akun pengguna dengan role kasir.</p></div><a href="{{ route('admin.kasir.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kasir</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">No.</th><th>Nama</th><th>Email</th><th>Role</th><th class="text-end pe-3">Aksi</th></tr></thead><tbody>
@forelse ($data as $kasir)<tr><td class="ps-3">{{ $loop->iteration }}</td><td class="fw-semibold">{{ $kasir->name }}</td><td>{{ $kasir->email }}</td><td><span class="badge bg-info text-dark">Kasir</span></td><td class="text-end pe-3"><a href="{{ route('admin.kasir.edit', $kasir) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a><form action="{{ route('admin.kasir.destroy', $kasir) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun kasir ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun kasir.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

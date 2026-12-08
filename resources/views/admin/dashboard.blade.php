@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Admin</h3>
        <p class="text-muted mb-0">Selamat datang, {{ session('nama') }}. Kamu login sebagai Admin.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1">Total Barang</p><h3 class="mb-0">{{ $totalBarang }}</h3></div><i class="bi bi-box-seam fs-1 text-primary"></i></div>
            <small class="text-muted">Data barang di database</small>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1">Total Kategori</p><h3 class="mb-0">{{ $totalKategori }}</h3></div><i class="bi bi-tags fs-1 text-success"></i></div>
            <small class="text-muted">Kategori barang tersimpan</small>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1">Total Kasir</p><h3 class="mb-0">{{ $totalKasir }}</h3></div><i class="bi bi-people fs-1 text-warning"></i></div>
            <small class="text-muted">Akun kasir terdaftar</small>
        </div></div></div>
    </div>

    <div class="card border-0 shadow-sm mt-4"><div class="card-body">
        <h5><i class="bi bi-info-circle text-primary me-2"></i>Informasi Admin</h5>
        <p class="text-muted mb-0">Admin dapat mengelola kategori, barang, dan akun kasir. Hak akses dibatasi menggunakan middleware berdasarkan role.</p>
    </div></div>
</div>
@endsection

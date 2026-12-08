@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Kasir</h3>
        <p class="text-muted mb-0">Selamat datang, {{ session('nama') }}. Kamu login sebagai Kasir.</p>
    </div>
    <div class="row g-3">
        <div class="col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1">Hak Akses</p><h4 class="mb-0">Kasir</h4></div><i class="bi bi-person-workspace fs-1 text-primary"></i></div>
            <small class="text-muted">Akses operasional kasir</small>
        </div></div></div>
        <div class="col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1">Total Barang</p><h3 class="mb-0">{{ $totalBarang }}</h3></div><i class="bi bi-box-seam fs-1 text-success"></i></div>
            <small class="text-muted">Barang yang tersedia di toko</small>
        </div></div></div>
    </div>
    <div class="card border-0 shadow-sm mt-4"><div class="card-body">
        <h5><i class="bi bi-info-circle text-primary me-2"></i>Informasi Kasir</h5>
        <p class="text-muted mb-0">Kasir dapat melihat barang, memproses pembayaran, dan melihat riwayat transaksi. Pengelolaan barang, kategori, serta akun kasir hanya dapat dilakukan Admin.</p>
        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-primary mt-3"><i class="bi bi-cart-check me-1"></i>Mulai Transaksi</a>
        <a href="{{ route('kasir.transaksi.history') }}" class="btn btn-outline-primary mt-3"><i class="bi bi-receipt me-1"></i>Riwayat Transaksi</a>
    </div></div>
</div>
@endsection

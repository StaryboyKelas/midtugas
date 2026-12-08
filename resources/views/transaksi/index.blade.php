@extends('layouts.app')
@section('title', 'Transaksi Penjualan')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Transaksi Penjualan</h3>
        <p class="text-muted mb-0">Pilih barang, masukkan ke keranjang, lalu selesaikan pembayaran.</p>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h5 class="mb-0">Daftar Barang</h5></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Barang</th><th>Harga</th><th>Stok</th><th style="min-width:150px">Jumlah</th></tr></thead>
                        <tbody>
                        @forelse ($barangs as $barang)
                            <tr>
                                <td class="ps-3"><div class="fw-semibold">{{ $barang->nama_barang }}</div><small class="text-muted">{{ $barang->kode_barang }} · {{ $barang->kategori->nama_kategori }}</small></td>
                                <td>Rp{{ number_format($barang->harga, 0, ',', '.') }}</td>
                                <td>{{ $barang->stok }}</td>
                                <td>
                                    <form action="{{ route('kasir.transaksi.add', $barang) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="number" name="jumlah" value="1" min="1" max="{{ $barang->stok }}" class="form-control form-control-sm" style="width:65px" required>
                                        <button class="btn btn-sm btn-primary" title="Tambah ke keranjang"><i class="bi bi-cart-plus"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada barang dengan stok tersedia.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Keranjang</h5><span class="badge bg-primary">{{ $cartItems->count() }} jenis barang</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Barang</th><th>Jumlah</th><th class="text-end pe-3">Subtotal</th></tr></thead>
                        <tbody>
                        @forelse ($cartItems as $item)
                            <tr>
                                <td class="ps-3"><div class="fw-semibold">{{ $item['barang']->nama_barang }}</div><small class="text-muted">Rp{{ number_format($item['barang']->harga, 0, ',', '.') }}</small></td>
                                <td>
                                    <form action="{{ route('kasir.transaksi.update', $item['barang']) }}" method="POST" class="d-flex gap-1">
                                        @csrf @method('PUT')
                                        <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" max="{{ $item['barang']->stok }}" class="form-control form-control-sm" style="width:65px" required>
                                        <button class="btn btn-sm btn-outline-primary" title="Ubah jumlah"><i class="bi bi-check2"></i></button>
                                    </form>
                                    <form action="{{ route('kasir.transaksi.remove', $item['barang']) }}" method="POST" class="mt-1">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-link btn-sm text-danger p-0">Hapus</button>
                                    </form>
                                </td>
                                <td class="text-end pe-3">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Keranjang masih kosong.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top">
                    <div class="d-flex justify-content-between fs-5 fw-bold mb-3"><span>Total</span><span>Rp{{ number_format($total, 0, ',', '.') }}</span></div>
                    @if ($cartItems->isNotEmpty())
                        <form action="{{ route('kasir.transaksi.checkout') }}" method="POST">
                            @csrf
                            <label class="form-label">Uang Dibayarkan</label>
                            <input type="number" name="bayar" min="{{ (int) $total }}" step="1" class="form-control @error('bayar') is-invalid @enderror" placeholder="Masukkan nominal pembayaran" required>
                            @error('bayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <button class="btn btn-success w-100 mt-3" onclick="return confirm('Selesaikan transaksi ini?')"><i class="bi bi-cash-coin me-1"></i>Bayar & Simpan Transaksi</button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>Belum ada barang</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

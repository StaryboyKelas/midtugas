@extends('layouts.app')
@section('title', 'Struk Transaksi')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div><h3 class="fw-bold mb-1">Struk Transaksi</h3><p class="text-muted mb-0">{{ $transaksi->kode_transaksi }}</p></div>
        <div class="d-flex gap-2">
            <a href="{{ route('kasir.transaksi.history') }}" class="btn btn-light">Riwayat</a>
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Cetak</button>
        </div>
    </div>

    <div class="card border-0 shadow-sm" id="receipt">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1">TOKOKU</h4>
                <div class="text-muted">Bukti Transaksi Penjualan</div>
            </div>
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                <div><small class="text-muted">Kode Transaksi</small><div class="fw-semibold">{{ $transaksi->kode_transaksi }}</div></div>
                <div class="text-end"><small class="text-muted">Tanggal</small><div>{{ $transaksi->created_at->format('d/m/Y H:i') }}</div></div>
            </div>
            <div class="mb-3"><small class="text-muted">Kasir</small><div>{{ session('nama') }}</div></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Barang</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($transaksi->details as $detail)
                        <tr>
                            <td>{{ $detail->nama_barang }}</td>
                            <td class="text-end">Rp{{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $detail->jumlah }}</td>
                            <td class="text-end">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="d-flex justify-content-between py-1"><span>Total</span><strong>Rp{{ number_format($transaksi->total, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between py-1"><span>Bayar</span><span>Rp{{ number_format($transaksi->bayar, 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between py-1 border-top mt-2 pt-2"><span>Kembalian</span><strong>Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}</strong></div>
                </div>
            </div>
            <p class="text-center text-muted mt-4 mb-0">Terima kasih telah berbelanja.</p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
@media print {
    body { background: #fff !important; }
    .sidebar-wrapper, .main-wrapper > header, .main-wrapper > footer, .btn, .main-wrapper main > .d-flex:first-child { display: none !important; }
    .main-wrapper { margin: 0 !important; }
    .main-wrapper main { padding: 0 !important; }
    #receipt { box-shadow: none !important; border: 0 !important; }
}
</style>
@endpush

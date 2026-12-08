@extends('layouts.app')
@section('title', 'Semua Transaksi')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Semua Transaksi</h3>
        <p class="text-muted mb-0">Daftar seluruh transaksi yang dilakukan oleh semua kasir.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No.</th>
                        <th>Kode Transaksi</th>
                        <th>Kasir</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($data as $transaksi)
                    <tr>
                        <td class="ps-3">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $transaksi->kode_transaksi }}</td>
                        <td>{{ $transaksi->kasir->name ?? 'Akun tidak ditemukan' }}</td>
                        <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                        <td>Rp{{ number_format($transaksi->total, 0, ',', '.') }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.transaksi.show', $transaksi) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

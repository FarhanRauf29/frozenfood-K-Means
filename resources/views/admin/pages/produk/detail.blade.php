@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">📦 Detail Produk</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-4">
                        <div class="page-body">
                            <div class="card">
                                <div class="card-header">Riwayat Barang Masuk</div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal Masuk</th>
                                                <th>Tanggal Kadaluarsa</th>
                                                <th>Jumlah</th>
                                                <th>Harga Beli</th>
                                                <th>Batch</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($produk->stok as $index => $stok)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $stok->tanggal_masuk }}</td>
                                                    <td>{{ $stok->tanggal_kadaluarsa ?? '-' }}</td>
                                                    <td>{{ $stok->jumlah }}</td>
                                                    <td>Rp {{ number_format($stok->harga_beli, 0, ',', '.') }}</td>
                                                    <td>{{ $stok->nomor_batch ?? '-' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">Belum ada data stok masuk.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <div class="text-end">
                                    <a href="{{ route('produk.index') }}" class="btn btn-outline-primary">
                                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar
                                    </a>
                                </div>
                            </div>
                        </div>
                </div>
            @endsection

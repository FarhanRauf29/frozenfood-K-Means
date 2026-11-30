@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-info text-white">
                <h5 class="mb-0">📦 Detail Stok</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <tbody class="align-middle text-start">
                        <tr>
                            <th class="bg-light" style="width: 30%;">Nama Produk</th>
                            <td>{{ $stok->produk->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nomor Batch</th>
                            <td>{{ $stok->nomor_batch ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal Kadaluarsa</th>
                            <td>{{ $stok->tanggal_kadaluarsa ? \Carbon\Carbon::parse($stok->tanggal_kadaluarsa)->format('d M Y') : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Jumlah</th>
                            <td>{{ $stok->jumlah }} {{ $stok->produk->satuan_kecil ?? 'PCS' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Harga Beli</th>
                            <td>Rp {{ number_format($stok->harga_beli, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal Masuk</th>
                            <td>{{ \Carbon\Carbon::parse($stok->tanggal_masuk)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Terakhir Diperbarui</th>
                            <td>{{ $stok->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="text-end mt-4">
                    <a href="{{ route('stok.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

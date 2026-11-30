@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">📦 Detail Barang Masuk</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-4">
                    <tbody class="align-middle">
                        <tr>
                            <th class="bg-light" style="width: 200px;">Nomor Transaksi</th>
                            <td>{{ $barangmasuk->nomor_transaksi }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal</th>
                            <td>{{ \Carbon\Carbon::parse($barangmasuk->tanggal)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Supplier</th>
                            <td>{{ optional($barangmasuk->supplier)->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Keterangan</th>
                            <td>{{ $barangmasuk->keterangan ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <h6 class="mt-4 fw-bold">📝 Detail Produk</h6>
                <table class="table table-bordered table-striped">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>#</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Beli</th>
                            <th>Nomor Batch</th>
                            <th>Tanggal Kadaluarsa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangmasuk->detail as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ optional($detail->produk)->nama ?? '-' }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                                <td>{{ $detail->nomor_batch ?? '-' }}</td>
                                <td>
                                    {{ $detail->tanggal_kadaluarsa ? \Carbon\Carbon::parse($detail->tanggal_kadaluarsa)->format('d-m-Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="text-end mt-3">
                    <a href="{{ route('barangmasuk.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">🧾 Detail Penjualan</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-4">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 200px;">Tanggal</th>
                            <td>{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Pelanggan</th>
                            <td>{{ optional($penjualan->pelanggan)->nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Pembayaran</th>
                            <td>{{ $penjualan->metode_pembayaran ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Total</th>
                            <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                <h6 class="mt-4 fw-bold">🛒 Produk Terjual</h6>
                <table class="table table-bordered table-striped">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>#</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Jual</th>
                            <th>Batch</th>
                            <th>Exp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualan->detailPenjualan ?? [] as $i => $detail)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $detail->produk->nama }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                                <td>{{ $detail->stok->nomor_batch ?? '-' }}</td>
                                <td>{{ $detail->stok->tanggal_kadaluarsa ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-end mt-3">
                    <a href="{{ route('penjualan.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

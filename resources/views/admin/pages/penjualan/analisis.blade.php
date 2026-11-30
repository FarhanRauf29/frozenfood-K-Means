@extends('admin.layouts.template')

@section('main')
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0 font-medium">📊 Hasil Analisis Penjualan</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-6">
            <div class="card m-2 p-4 shadow-sm rounded">
                <div class="mb-4">
                    <h4 class="mb-1">📌 Centroid Clustering (K-Means)</h4>
                    <small class="text-muted">Berikut nilai centroid akhir dari setiap cluster berdasarkan 3 fitur: total
                        jumlah, frekuensi, dan total penjualan</small>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-start align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Cluster</th>
                                <th>Total Jumlah</th>
                                <th>Frekuensi</th>
                                <th>Total Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($centroids as $index => $centroid)
                                <tr>
                                    <td>
                                        @switch($index)
                                            @case(0)
                                                🔥 High Demand
                                            @break

                                            @case(1)
                                                📦 Medium Demand
                                            @break

                                            @case(2)
                                                📉 Low Demand
                                            @break
                                        @endswitch
                                    </td>
                                    <td>{{ number_format($centroid['total_jumlah'], 2) }}</td>
                                    <td>{{ number_format($centroid['frekuensi'], 2) }}</td>
                                    <td>Rp{{ number_format($centroid['total_penjualan'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h4 class="mb-3">📈 Produk per Cluster</h4>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card border-success h-100">
                            <div class="card-header bg-success text-white">
                                <h3 class="mb-0 text-white">🔥 High Demand</h3>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover table-sm mb-0 text-start">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Kode</th>
                                            <th>Nama</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data->where('demand_label', 'High Demand') as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->kode_produk }}</td>
                                                <td>{{ $item->nama }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3">Tidak ada data</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card border-warning h-100">
                            <div class="card-header bg-warning text-dark">
                                <h3 class="mb-0 text-white">📦 Medium Demand</h3>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover table-sm mb-0 text-start">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Kode</th>
                                            <th>Nama</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data->where('demand_label', 'Medium Demand') as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->kode_produk }}</td>
                                                <td>{{ $item->nama }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3">Tidak ada data</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card border-secondary h-100">
                            <div class="card-header bg-secondary text-white">
                                <h3 class="mb-0 text-white">📉 Low Demand</h3>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover table-sm mb-0 text-start">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Kode</th>
                                            <th>Nama</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data->where('demand_label', 'Low Demand') as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->kode_produk }}</td>
                                                <td>{{ $item->nama }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3">Tidak ada data</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

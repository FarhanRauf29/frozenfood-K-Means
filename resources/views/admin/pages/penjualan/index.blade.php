@extends('admin.layouts.template')

@section('main')
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0 font-medium">Penjualan</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Penjualan</li>
                </ul>
            </div>
        </div>

        <div class="mt-6">
            <div class="card m-2 p-4 shadow-sm rounded">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4>Data Penjualan</h4>
                        <small class="text-muted">Riwayat transaksi penjualan ke pelanggan</small>
                    </div>
                    <div>
                        <a href="{{ route('penjualan.analisis') }}" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-plus me-1"></i> Analisis Data
                        </a>
                        <a href="{{ route('penjualan.create') }}" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </a>
                        <button type="button" class="btn btn-sm btn-success shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#importModal">
                            <i class="fas fa-file-import me-1"></i> Import Data Pelanggan
                        </button>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary text-center align-middle">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Metode Pembayaran</th>
                                <th>Total</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penjualans as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ $item->tanggal_penjualan }}</td>
                                    <td>{{ $item->pelanggan->nama }}</td>
                                    <td>{{ $item->metode_pembayaran ?? '-' }}</td>
                                    <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('penjualan.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <a href="{{ route('penjualan.detail', $item->id) }}"
                                                class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <form action="{{ route('penjualan.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data penjualan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Import Penjualan -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/admin/penjualan/import" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="importModalLabel">Import Data Penjualan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="file" class="form-label">Pilih file Excel atau CSV</label>
                            <input type="file" class="form-control" name="file" accept=".csv, .xlsx, .xls" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Import Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

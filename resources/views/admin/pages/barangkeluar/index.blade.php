@extends('admin.layouts.template')

@section('main')
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0 font-medium">Barang Keluar</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Barang Keluar</li>
                </ul>
            </div>
        </div>

        <div class="mt-6">
            <div class="card m-2 p-4 shadow-sm rounded">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h4 class="mb-0">Data Barang Keluar</h4>
                        <small class="text-muted">Riwayat barang keluar dari gudang</small>
                    </div>
                    <div class="d-flex gap-2">
                        <form action="" method="GET" class="d-flex">
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control form-control-sm me-2" placeholder="Cari transaksi...">
                            <button class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                        <a href="{{ route('barangkeluar.create') }}" class="btn btn-sm btn-success shadow-sm">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @elseif (session('failed'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-times-circle me-1"></i> {{ session('failed') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary text-center align-middle">
                            <tr>
                                <th>No</th>
                                <th>Nomor Transaksi</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Diproses Oleh</th>
                                <th>Keterangan</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangkeluar as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold text-center">{{ $item->nomor_transaksi }}</td>
                                    <td class="text-center">{{ $item->tanggal }}</td>
                                    <td class="text-center">{{ ucfirst($item->jenis_keluar) }}</td>
                                    <td>{{ $item->user_proses }}</td>
                                    <td>{{ $item->keterangan ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('barangkeluar.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <a href="{{ route('barangkeluar.detail', $item->id) }}"
                                                class="btn btn-sm btn-outline-info" title="Detail">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <form action="{{ route('barangkeluar.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

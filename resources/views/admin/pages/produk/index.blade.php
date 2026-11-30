@extends('admin.layouts.template')

@section('main')
    <div class="pc-content">
        <!-- [ Breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0 font-medium">Dashboard</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ul>
            </div>
        </div>
        <!-- [ Breadcrumb ] end -->

        <!-- [ Main Content ] start -->
        <div class="mt-6">
            <div class="card m-2 p-4 shadow-sm rounded">

                {{-- Header --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
                    <div>
                        <h4 class="mb-0">Data Produk</h4>
                        <small class="text-muted">Manajemen daftar produk barang frozen food</small>
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-2 align-items-start">
                        {{-- Tombol Tambah Produk --}}
                        <a href="{{ url('/admin/produk/create') }}" class="btn btn-sm btn-success shadow-sm">
                            <i class="fas fa-plus me-1"></i> Tambah Produk
                        </a>

                        {{-- Tombol Import Produk --}}
                        <form id="formImportProduk" action="{{ route('produk.import') }}" method="POST"
                            enctype="multipart/form-data" style="display: none;">
                            @csrf
                            <input type="file" name="file" id="fileInput" accept=".xlsx,.csv"
                                onchange="document.getElementById('formImportProduk').submit();">
                        </form>
                        <button type="button" class="btn btn-sm btn-primary shadow-sm"
                            onclick="document.getElementById('fileInput').click();">
                            <i class="fas fa-file-import me-1"></i> Import Produk
                        </button>
                    </div>
                </div>

                {{-- Form Pencarian --}}
                <form action="" method="GET" class="mb-3 d-flex">
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control form-control-sm me-2" placeholder="Cari produk...">
                    <button class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                {{-- Flash Message --}}
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @elseif (session()->has('failed'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-times-circle me-1"></i> {{ session('failed') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Data Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary text-center align-middle">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Merk</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th>Stok</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produks as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center fw-semibold">{{ $item->kode_produk }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->merk->nama ?? '-' }}</td>
                                    <td>{{ $item->kategori->nama ?? '-' }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>{{ $item->stok }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ url('/admin/produk/' . $item->id . '/edit') }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <a href="{{ url('/admin/produkdetail/' . $item->id) }}"
                                                class="btn btn-sm btn-outline-info" title="Detail">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <form action="{{ url('/admin/produk/' . $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus?')">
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
                                    <td colspan="8" class="text-center text-muted">Belum ada data produk</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

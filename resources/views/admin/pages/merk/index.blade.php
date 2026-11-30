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
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h4 class="mb-0">Data Merk</h4>
                        <small class="text-muted">Manajemen data merk produk</small>
                    </div>
                    <div class="d-flex gap-2">
                        <form action="" method="GET" class="d-flex">
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control form-control-sm me-2" placeholder="Cari merk...">
                            <button class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                        <a href="{{ url('/admin/merk/create') }}" class="btn btn-sm btn-success shadow-sm">
                            <i class="fas fa-plus me-1"></i> Tambah Merk
                        </a>
                    </div>
                </div>

                {{-- Flash Message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary text-center align-middle">
                            <tr>
                                <th>No</th>
                                <th>Kode Merk</th>
                                <th>Nama</th>
                                <th>Supplier</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($merks as $merk)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center fw-semibold">{{ $merk->kode_merk }}</td>
                                    <td>{{ $merk->nama }}</td>
                                    <td>{{ $merk->supplier->nama ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ url('/admin/merk/' . $merk->id . '/edit') }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <a href="{{ url('/admin/merkdetail/' . $merk->id) }}"
                                                class="btn btn-sm btn-outline-info" title="Detail">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <form action="{{ url('/admin/merk/' . $merk->id) }}" method="POST"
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
                                    <td colspan="5" class="text-center text-muted">Belum ada data merk</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endsection

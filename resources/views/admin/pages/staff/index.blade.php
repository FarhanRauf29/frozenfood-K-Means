@extends('admin.layouts.template')

@section('main')
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0 font-medium">Data Staff</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Staff</li>
                </ul>
            </div>
        </div>

        <div class="mt-6">
            <div class="card m-2 p-4 shadow-sm rounded">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h4 class="mb-0">Data Staff</h4>
                        <small class="text-muted">Manajemen informasi staf gudang</small>
                    </div>
                    <div>
                        <a href="{{ route('staff.create') }}" class="btn btn-sm btn-success shadow-sm">
                            <i class="fas fa-plus me-1"></i> Tambah Staff
                        </a>
                    </div>
                </div>

                @if (session()->has('success'))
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
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Jabatan</th>
                                <th width="25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($staff as $staff)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $staff->nama }}</td>
                                    <td>{{ $staff->email }}</td>
                                    <td class="text-center">
                                        @php
                                            $jabatanFormat = [
                                                'admin' => 'Admin',
                                                'stafgudang' => 'Staf Gudang',
                                                'kepalagudang' => 'Kepala Gudang',
                                            ];
                                        @endphp
                                        {{ $jabatanFormat[$staff->jabatan] ?? $staff->jabatan }}
                                    </td>


                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('staff.detail', $staff->id) }}"
                                                class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <a href="{{ route('staff.edit', $staff->id) }}"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <form action="{{ route('staff.destroy', $staff->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                                    <td colspan="5" class="text-center text-muted">Belum ada data staff</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

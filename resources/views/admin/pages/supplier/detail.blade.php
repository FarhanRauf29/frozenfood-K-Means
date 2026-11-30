@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">🧾 Detail Supplier</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-4">
                    <tbody class="align-middle">
                        <tr>
                            <th style="width: 200px;" class="bg-light">Kode Supplier</th>
                            <td>{{ $supplier->kode_supplier }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nama</th>
                            <td>{{ $supplier->nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Alamat</th>
                            <td>{{ $supplier->alamat }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Telepon</th>
                            <td>{{ $supplier->telepon }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Email</th>
                            <td>{{ $supplier->email ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="text-end">
                    <a href="{{ route('supplier.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

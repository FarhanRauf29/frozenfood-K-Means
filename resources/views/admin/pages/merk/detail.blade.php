@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">🏷️ Detail Merk</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-4">
                    <tbody class="align-middle text-start">
                        <tr>
                            <th style="width: 200px;" class="bg-light">Kode Merk</th>
                            <td>{{ $merk->kode_merk }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nama</th>
                            <td>{{ $merk->nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Keterangan</th>
                            <td>{{ $merk->keterangan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Supplier</th>
                            <td>{{ $merk->supplier->nama ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="text-end">
                    <a href="{{ route('merk.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

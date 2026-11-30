@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">👤 Detail Pelanggan</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-4">
                    <tbody class="align-middle">
                        <tr>
                            <th style="width: 200px;" class="bg-light">Nama Pelanggan</th>
                            <td>{{ $pelanggan->nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Alamat</th>
                            <td>{{ $pelanggan->alamat }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Telepon</th>
                            <td>{{ $pelanggan->telepon }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Status Keanggotaan</th>
                            <td>
                                @if ($pelanggan->anggota)
                                    <span class="text-success fw-semibold">Anggota</span>
                                @else
                                    <span class="text-orange fw-semibold" style="color: #ffc107;">Bukan Anggota</span>
                                @endif
                            </td>

                        </tr>
                    </tbody>
                </table>

                <div class="text-end">
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-primary text-white">
                <h5 class="mb-0">🧾 Detail Staff</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-4">
                    <tbody class="align-middle">
                        <tr>
                            <th style="width: 200px;" class="bg-light">Nama Lengkap</th>
                            <td>{{ $staff->nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Email</th>
                            <td>{{ $staff->email }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Jabatan</th>
                            <td>
                                @php
                                    $jabatanFormatted = match ($staff->jabatan) {
                                        'admin' => 'Admin',
                                        'stafgudang' => 'Staf Gudang',
                                        'kepalagudang' => 'Kepala Gudang',
                                        default => ucfirst($staff->jabatan),
                                    };
                                @endphp
                                {{ $jabatanFormatted }}
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Telepon</th>
                            <td>{{ $staff->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Foto</th>
                            <td>
                                @if ($staff->foto)
                                    <img src="{{ asset('storage/' . $staff->foto) }}" alt="Foto Staff"
                                        class="img-thumbnail rounded shadow-sm" style="max-width: 150px;">
                                @else
                                    <em class="text-muted">Tidak ada foto</em>
                                @endif
                            </td>
                        </tr>


                    </tbody>
                </table>

                <div class="text-end">
                    <a href="{{ route('staff.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

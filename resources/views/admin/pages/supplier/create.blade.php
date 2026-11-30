@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">

        <h4 class="mb-3">Tambah Supplier</h4>

        {{-- Validasi Error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ url('/admin/supplier/create') }}">
            @csrf

            <div class="mb-3">
                <label for="kode_supplier" class="form-label">Kode Supplier</label>
                <input type="text" name="kode_supplier" id="kode_supplier" class="form-control" required
                    value="{{ old('kode_supplier') }}">
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Supplier</label>
                <input type="text" name="nama" id="nama" class="form-control" required
                    value="{{ old('nama') }}">
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" name="alamat" id="alamat" class="form-control" required
                    value="{{ old('alamat') }}">
            </div>

            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" name="telepon" id="telepon" class="form-control" required
                    value="{{ old('telepon') }}">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email (Opsional)</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('/admin/supplier') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
@endsection

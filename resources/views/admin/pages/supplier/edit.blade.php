@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">

        <h4 class="mb-3">Edit Supplier</h4>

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

        {{-- Form Edit --}}
        <form method="POST" action="{{ url('/admin/supplier/' . $supplier->id . '/edit') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="kode_supplier" class="form-label">Kode Supplier</label>
                <input type="text" name="kode_supplier" id="kode_supplier" class="form-control"
                    value="{{ old('kode_supplier', $supplier->kode_supplier) }}" required>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Supplier</label>
                <input type="text" name="nama" id="nama" class="form-control"
                    value="{{ old('nama', $supplier->nama) }}" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" name="alamat" id="alamat" class="form-control"
                    value="{{ old('alamat', $supplier->alamat) }}" required>
            </div>

            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" name="telepon" id="telepon" class="form-control"
                    value="{{ old('telepon', $supplier->telepon) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email (Opsional)</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email', $supplier->email) }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('/admin/supplier') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

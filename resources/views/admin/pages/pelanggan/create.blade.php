@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">

        <h4 class="mb-3">Tambah Pelanggan</h4>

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
        <form method="POST" action="{{ url('/admin/pelanggan/create') }}">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Pelanggan</label>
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
                <label for="anggota" class="form-label">Status Keanggotaan</label>
                <select name="anggota" id="anggota" class="form-select" required>
                    <option value="" disabled selected>Pilih status</option>
                    <option value="1" {{ old('anggota') == '1' ? 'selected' : '' }}>Anggota</option>
                    <option value="0" {{ old('anggota') == '0' ? 'selected' : '' }}>Bukan Anggota</option>
                </select>
            </div>


            <div class="d-flex justify-content-between">
                <a href="{{ url('/admin/pelanggan') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
@endsection

@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">

        <h4 class="mb-3">Edit Staff</h4>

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
        <form method="POST" action="{{ route('staff.update', $staff->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control"
                    value="{{ old('nama', $staff->nama) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Staff</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email', $staff->email) }}" required>
            </div>

            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <select name="jabatan" id="jabatan" class="form-control" required>
                    <option value="admin" {{ $staff->jabatan == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="stafgudang" {{ $staff->jabatan == 'stafgudang' ? 'selected' : '' }}>Staf Gudang</option>
                    <option value="kepalagudang" {{ $staff->jabatan == 'kepalagudang' ? 'selected' : '' }}>Kepala Gudang
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" name="telepon" id="telepon" class="form-control"
                    value="{{ old('telepon', $staff->telepon) }}">
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto Staff</label>
                @if ($staff->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/staff/' . $staff->foto) }}" alt="Foto Staff" width="120"
                            class="img-thumbnail">
                    </div>
                @endif
                <input type="file" name="foto" id="foto" class="form-control">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('staff.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>

    </div>
@endsection

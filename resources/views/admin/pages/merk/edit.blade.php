@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">
        <h4 class="mb-3">Edit Merk</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/merk/' . $merk->id . '/edit') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Merk</label>
                <input type="text" name="kode_merk" class="form-control" value="{{ old('kode_merk', $merk->kode_merk) }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Nama Merk</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $merk->nama) }}" required>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control">{{ old('keterangan', $merk->keterangan) }}</textarea>
            </div>

            <div class="mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-select" required>
                    @foreach ($suppliers as $s)
                        <option value="{{ $s->id }}" {{ $merk->supplier_id == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('/admin/merk') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

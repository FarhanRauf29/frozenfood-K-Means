@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">
        <h4 class="mb-3">Edit Kategori</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/kategori/' . $kategori->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $kategori->nama) }}" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('/admin/kategori') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

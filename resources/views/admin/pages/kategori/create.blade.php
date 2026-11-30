@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">
        <h4 class="mb-3">Tambah Kategori</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/kategori') }}">
            @csrf
            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('/admin/kategori') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
@endsection

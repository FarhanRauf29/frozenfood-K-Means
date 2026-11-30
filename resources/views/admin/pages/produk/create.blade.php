@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">
        <h4 class="mb-3">Tambah Produk</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/produk/create') }}">
            @csrf

            <div class="mb-3">
                <label>Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Barcode</label>
                <input type="text" name="barcode" class="form-control">
            </div>

            <div class="mb-3">
                <label>Satuan </label>
                <input type="text" name="satuan" class="form-control" value="DUS">
            </div>
            <div class="mb-3">
                <label>Minimum Stok</label>
                <input type="number" name="min_stock" class="form-control">
            </div>
            <div class="mb-3">
                <label>Maksimum Stok</label>
                <input type="number" name="max_stock" class="form-control">
            </div>
            <div class="mb-3">
                <label>Merk</label>
                <select name="merk_id" class="form-select">
                    <option value="" disabled selected>Pilih Merk</option>
                    @foreach ($merks as $m)
                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-select">
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Subkategori</label>
                <select name="subkategori_id" class="form-select">
                    <option value="" disabled selected>Pilih Subkategori</option>
                    @foreach ($subkategoris as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ url('/admin/produk') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
@endsection

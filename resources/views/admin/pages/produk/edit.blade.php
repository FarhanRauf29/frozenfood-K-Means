@extends('admin.layouts.template')

@section('main')
    <div class="card m-2 p-4 shadow-sm rounded">
        <h4 class="mb-3">Edit Produk</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/produk/' . $produk->id . '/edit') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Produk</label>
                <input type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk) }}"
                    class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Barcode</label>
                <input type="text" name="barcode" value="{{ old('barcode', $produk->barcode) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label>Satuan </label>
                <input type="text" name="satuan" value="{{ old('satuan', $produk->satuan) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label>Minimum Stok</label>
                <input type="number" name="min_stock" value="{{ old('min_stock', $produk->min_stock) }}"
                    class="form-control">
            </div>
            <div class="mb-3">
                <label>Maksimum Stok</label>
                <input type="number" name="max_stock" value="{{ old('max_stock', $produk->max_stock) }}"
                    class="form-control">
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
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

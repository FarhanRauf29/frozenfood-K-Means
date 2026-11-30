@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card border-0 shadow rounded">
            <div class="card-header bg-gradient bg-warning text-white">
                <h5 class="mb-0">✏️ Edit Stok</h5>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('stok.update', $stok->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Produk</label>
                        <select name="produk_id" class="form-select" required>
                            @foreach ($produks as $p)
                                <option value="{{ $p->id }}" {{ $stok->produk_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Nomor Batch</label>
                        <input type="text" name="nomor_batch" value="{{ old('nomor_batch', $stok->nomor_batch) }}"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Kadaluarsa</label>
                        <input type="date" name="tanggal_kadaluarsa"
                            value="{{ old('tanggal_kadaluarsa', $stok->tanggal_kadaluarsa) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', $stok->jumlah) }}" class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Harga Beli</label>
                        <input type="number" step="0.01" name="harga_beli"
                            value="{{ old('harga_beli', $stok->harga_beli) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $stok->tanggal_masuk) }}"
                            class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('stok.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

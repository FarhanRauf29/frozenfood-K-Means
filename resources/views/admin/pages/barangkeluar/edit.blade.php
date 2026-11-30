@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h4 class="mb-4">Edit Barang Keluar</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('barangkeluar.update', $barangkeluar->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nomor Transaksi</label>
                    <input type="text" name="nomor_transaksi" class="form-control" required
                        value="{{ old('nomor_transaksi', $barangkeluar->nomor_transaksi) }}">
                </div>

                <div class="mb-3">
                    <label>Tanggal Keluar</label>
                    <input type="date" name="tanggal" class="form-control" required
                        value="{{ old('tanggal', $barangkeluar->tanggal) }}">
                </div>

                <div class="mb-3">
                    <label>Jenis Keluar</label>
                    <select name="jenis_keluar" class="form-select" required>
                        <option value="penjualan" {{ $barangkeluar->jenis_keluar == 'penjualan' ? 'selected' : '' }}>
                            Penjualan</option>
                        <option value="rusak" {{ $barangkeluar->jenis_keluar == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="kadaluarsa" {{ $barangkeluar->jenis_keluar == 'kadaluarsa' ? 'selected' : '' }}>
                            Kadaluarsa</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Diproses Oleh</label>
                    <input type="text" name="user_proses" class="form-control" required
                        value="{{ old('user_proses', $barangkeluar->user_proses) }}">
                </div>

                <hr>
                <h5>Detail Produk</h5>

                <div id="produk-items">
                    @foreach ($barangkeluar->detailBarangKeluars as $i => $d)
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <select name="produk_id[]" class="form-select" required>
                                    @foreach ($produk as $p)
                                        <option value="{{ $p->id }}" {{ $p->id == $d->produk_id ? 'selected' : '' }}>
                                            {{ $p->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="jumlah[]" class="form-control" required
                                    value="{{ $d->jumlah }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="keterangan[]" class="form-control"
                                    value="{{ $d->keterangan }}">
                            </div>
                            <div class="col-md-1 d-flex align-items-center">
                                <button type="button" class="btn btn-sm btn-danger remove-item">×</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-item" class="btn btn-outline-primary btn-sm mb-3">+ Tambah Produk</button>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control">{{ old('keterangan', $barangkeluar->keterangan) }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('barangkeluar.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('add-item').addEventListener('click', function() {
            const item = document.querySelector('#produk-items .row').cloneNode(true);
            item.querySelectorAll('input').forEach(i => i.value = '');
            document.getElementById('produk-items').appendChild(item);
        });
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                const rows = document.querySelectorAll('#produk-items .row');
                if (rows.length > 1) e.target.closest('.row').remove();
            }
        });
    </script>
@endsection

@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card shadow-sm p-4 border-0 rounded">
            <h4 class="mb-4">Tambah Barang Masuk</h4>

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

            <form method="POST" action="{{ route('barangmasuk.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="nomor_transaksi" class="form-label">Nomor Transaksi</label>
                    <input type="text" name="nomor_transaksi" id="nomor_transaksi" class="form-control" required
                        value="{{ old('nomor_transaksi') }}">
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" required
                        value="{{ old('tanggal') }}">
                </div>

                <div class="mb-3">
                    <label for="supplier_id" class="form-label">Supplier</label>
                    <select name="supplier_id" id="supplier_id" class="form-select" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <hr>
                <h5 class="mb-2">Detail Produk</h5>

                <div id="produk-items">
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <select name="produk_id[]" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="jumlah[]">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control" placeholder="Masukkan jumlah"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="harga_beli[]">Harga Beli</label>
                                <input type="number" name="harga_beli[]" class="form-control" step="0.01"
                                    placeholder="Masukkan harga" required>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="nomor_batch[]">Nomor Batch</label>
                                <input type="text" name="nomor_batch[]" class="form-control"
                                    placeholder="Contoh: B123 (Opsional)">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="tanggal_kadaluarsa[]">Tanggal Kadaluarsa</label>
                                <input type="date" name="tanggal_kadaluarsa[]" class="form-control"
                                    placeholder="Pilih tanggal">
                            </div>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-sm btn-danger remove-item mt-4">×</button>
                        </div>

                    </div>
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-item">+ Tambah Produk</button>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
                    <textarea name="keterangan" id="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('barangmasuk.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tambah row dinamis --}}
    <script>
        document.getElementById('add-item').addEventListener('click', function() {
            const item = document.querySelector('#produk-items .row').cloneNode(true);
            item.querySelectorAll('input').forEach(i => i.value = '');
            document.getElementById('produk-items').appendChild(item);
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                const rows = document.querySelectorAll('#produk-items .row');
                if (rows.length > 1) {
                    e.target.closest('.row').remove();
                }
            }
        });
    </script>
@endsection

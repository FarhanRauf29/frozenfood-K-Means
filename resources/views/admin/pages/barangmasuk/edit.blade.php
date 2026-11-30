@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h4 class="mb-4">Edit Barang Masuk</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('barangmasuk.update', $barangmasuk->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nomor Transaksi</label>
                    <input type="text" name="nomor_transaksi" class="form-control" required
                        value="{{ old('nomor_transaksi', $barangmasuk->nomor_transaksi) }}">
                </div>

                <div class="mb-3">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal" class="form-control" required
                        value="{{ old('tanggal', $barangmasuk->tanggal) }}">
                </div>

                <div class="mb-3">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-select" required>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" {{ $barangmasuk->supplier_id == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <hr>
                <h5>Detail Produk</h5>

                <div id="produk-items">
                    @foreach ($barangmasuk->detail as $i => $d)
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
                    @endforeach
                </div>

                <button type="button" id="add-item" class="btn btn-outline-primary btn-sm mb-3">+ Tambah Produk</button>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control">{{ old('keterangan', $barangmasuk->keterangan) }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ url('/admin/barangmasuk') }}" class="btn btn-secondary">Kembali</a>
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

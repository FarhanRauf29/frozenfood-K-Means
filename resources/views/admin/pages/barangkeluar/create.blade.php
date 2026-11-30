@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card shadow-sm p-4 border-0 rounded">
            <h4 class="mb-4">Tambah Barang Keluar</h4>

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

            <form method="POST" action="{{ route('barangkeluar.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="nomor_transaksi" class="form-label">Nomor Transaksi</label>
                    <input type="text" name="nomor_transaksi" id="nomor_transaksi" class="form-control" required
                        value="{{ old('nomor_transaksi') }}">
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal Keluar</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" required
                        value="{{ old('tanggal') }}">
                </div>

                <div class="mb-3">
                    <label for="jenis_keluar" class="form-label">Jenis Keluar</label>
                    <select name="jenis_keluar" id="jenis_keluar" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="penjualan">Penjualan</option>
                        <option value="rusak">Rusak</option>
                        <option value="kadaluarsa">Kadaluarsa</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="user_proses" class="form-label">Diproses Oleh</label>
                    <input type="text" name="user_proses" id="user_proses" class="form-control" required
                        value="{{ old('user_proses', auth()->user()->name ?? '') }}">
                </div>

                <hr>
                <h5 class="mb-2">Detail Produk</h5>

                <div id="produk-items">
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <select name="produk_id[]" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="jumlah[]">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control" placeholder="Masukkan jumlah"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="keterangan[]">Keterangan</label>
                                <input type="text" name="keterangan[]" class="form-control"
                                    placeholder="Contoh: Barang rusak, retur, dsb. (Opsional)">
                            </div>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-sm btn-danger remove-item mt-4">&times;</button>
                        </div>

                    </div>
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-item">+ Tambah Produk</button>
                </div>

                <div class="mb-3">
                    <label for="keterangan_global" class="form-label">Keterangan Umum (Opsional)</label>
                    <textarea name="keterangan_global" id="keterangan_global" class="form-control">{{ old('keterangan_global') }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('barangkeluar.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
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

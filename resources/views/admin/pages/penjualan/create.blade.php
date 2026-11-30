@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h4 class="mb-4">Tambah Penjualan</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('penjualan.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="pelanggan_id" class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" id="pelanggan_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggans as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal_penjualan" class="form-label">Tanggal Penjualan</label>
                    <input type="date" name="tanggal_penjualan" class="form-control" value="{{ date('Y-m-d') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                    <input type="text" name="metode_pembayaran" class="form-control" required>
                </div>

                <hr>
                <h5>Produk yang Dijual</h5>

                <div class="mb-3">
                    <label for="barcode_input" class="form-label">Scan Barcode Produk</label>
                    <input type="text" id="barcode_input" class="form-control" placeholder="Scan atau ketik barcode...">
                </div>

                <div id="produk-items">
                    <div class="row g-2 mb-3 produk-row">
                        <div class="col-md-3">
                            <label>Produk</label>
                            <select name="produk_id[]" class="form-control produk-select">
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id }}" data-barcode="{{ $p->barcode }}">
                                        {{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Stok (Batch)</label>
                            <select name="stok_id[]" class="form-control stok-select">
                                <option value="">-- Pilih Stok --</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah[]" class="form-control" min="1" placeholder="Jumlah"
                                required>
                        </div>
                        <div class="col-md-2">
                            <label>Harga Jual</label>
                            <input type="number" name="harga_jual[]" class="form-control" step="0.01"
                                placeholder="Harga Jual" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-sm btn-danger remove-item">×</button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-item" class="btn btn-outline-primary btn-sm mb-3">+ Tambah Produk</button>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Penjualan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tambah baris produk baru
        document.getElementById('add-item').addEventListener('click', function() {
            const row = document.querySelector('.produk-row').cloneNode(true);
            row.querySelectorAll('input').forEach(input => input.value = '');
            row.querySelector('.produk-select').selectedIndex = 0;
            row.querySelector('.stok-select').innerHTML = '<option value="">-- Pilih Stok --</option>';
            document.getElementById('produk-items').appendChild(row);
        });

        // Hapus baris produk
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                const rows = document.querySelectorAll('.produk-row');
                if (rows.length > 1) {
                    e.target.closest('.produk-row').remove();
                }
            }
        });

        // Fetch stok berdasarkan produk
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('produk-select')) {
                const produkId = e.target.value;
                const stokSelect = e.target.closest('.produk-row').querySelector('.stok-select');

                if (produkId) {
                    fetch(`/admin/stok-by-produk/${produkId}`)
                        .then(res => {
                            if (!res.ok) {
                                throw new Error(`HTTP error! status: ${res.status}`);
                            }
                            return res.json();
                        })
                        .then(response => {
                            let options = '<option value="">-- Pilih Stok --</option>';

                            if (response.success && Array.isArray(response.data)) {
                                response.data.forEach(stok => {
                                    const batch = stok.nomor_batch ?? 'Tidak ada nomor batch';
                                    const kadaluarsa = stok.tanggal_kadaluarsa ?? '-';
                                    const jumlah = stok.jumlah ?? 0;

                                    options +=
                                        `<option value="${stok.id}">${batch} | Exp: ${kadaluarsa}, Qty: ${jumlah}</option>`;
                                });
                            } else {
                                options = '<option value="">-- Tidak Ada Stok --</option>';
                            }

                            stokSelect.innerHTML = options;
                        })
                        .catch(err => {
                            console.error('Error fetching stok:', err);
                            stokSelect.innerHTML = '<option value="">-- Gagal Load --</option>';
                        });
                } else {
                    stokSelect.innerHTML = '<option value="">-- Pilih Stok --</option>';
                }

            }
        });

        // Scan barcode
        document.getElementById('barcode_input').addEventListener('change', function() {
            const scanned = this.value.trim();
            const produkOptions = document.querySelectorAll('.produk-select option');

            produkOptions.forEach(opt => {
                if (opt.dataset.barcode === scanned) {
                    const row = document.querySelector('.produk-row');
                    row.querySelector('.produk-select').value = opt.value;
                    row.querySelector('.produk-select').dispatchEvent(new Event('change'));
                    this.value = '';
                }
            });
        });
    </script>
@endsection

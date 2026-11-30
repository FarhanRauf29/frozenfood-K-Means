@extends('admin.layouts.template')

@section('main')
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h4 class="mb-4">Edit Penjualan</h4>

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

            <form method="POST" action="{{ route('penjualan.update', $penjualan->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="pelanggan_id" class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select" required>
                        @foreach ($pelanggans as $p)
                            <option value="{{ $p->id }}" {{ $p->id == $penjualan->pelanggan_id ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal_penjualan" class="form-label">Tanggal Penjualan</label>
                    <input type="date" name="tanggal_penjualan" class="form-control"
                        value="{{ $penjualan->tanggal_penjualan }}" required>
                </div>

                <div class="mb-3">
                    <label>Metode Pembayaran</label>
                    <input type="text" name="metode_pembayaran" class="form-control"
                        value="{{ $penjualan->metode_pembayaran }}">
                </div>

                <hr>
                <h5>Produk yang Dijual</h5>
                <div id="produk-items">
                    @foreach ($penjualan->detailPenjualan as $detail)
                        <div class="row g-2 mb-3 produk-row">
                            <div class="col-md-3">
                                <select name="produk_id[]" class="form-select produk-select" required>
                                    @foreach ($produk as $p)
                                        <option value="{{ $p->id }}"
                                            {{ $p->id == $detail->produk_id ? 'selected' : '' }}
                                            data-barcode="{{ $p->barcode }}">{{ $p->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="stok_id[]" class="form-select stok-select" required>
                                    <option value="{{ $detail->stok_id }}">{{ $detail->stok->nomor_batch ?? '-' }} | Exp:
                                        {{ $detail->stok->tanggal_kadaluarsa }} | Qty: {{ $detail->stok->jumlah }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="jumlah[]" class="form-control" value="{{ $detail->jumlah }}"
                                    required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="harga_jual[]" class="form-control"
                                    value="{{ $detail->harga_jual }}" required>
                            </div>
                            <div class="col-md-1 d-flex align-items-center">
                                <button type="button" class="btn btn-sm btn-danger remove-item">×</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-item" class="btn btn-outline-primary btn-sm mb-3">+ Tambah Produk</button>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update Penjualan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

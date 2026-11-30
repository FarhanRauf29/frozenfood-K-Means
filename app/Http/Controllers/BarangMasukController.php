<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Supplier;
use App\Models\Produk;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangmasuk = BarangMasuk::with('supplier')->get();
        return view('admin.pages.barangmasuk.index', compact('barangmasuk'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $produk = Produk::all();
        return view('admin.pages.barangmasuk.create', compact('suppliers', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'nomor_transaksi' => 'required|unique:barang_masuks,nomor_transaksi',
            'tanggal' => 'required|date',
            'produk_id.*' => 'required|exists:produks,id',
            'jumlah.*' => 'required|numeric|min:1',
            'harga_beli.*' => 'required|numeric|min:0',
            'nomor_batch.*' => 'nullable|string|max:100',
            'tanggal_kadaluarsa.*' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request) {
            $barangmasuk = BarangMasuk::create([
                'supplier_id' => $request->supplier_id,
                'nomor_transaksi' => $request->nomor_transaksi,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            foreach ($request->produk_id as $index => $produk_id) {
                // Simpan detail
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $barangmasuk->id,
                    'produk_id' => $produk_id,
                    'jumlah' => $request->jumlah[$index],
                    'harga_beli' => $request->harga_beli[$index],
                    'nomor_batch' => $request->nomor_batch[$index],
                    'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa[$index],
                ]);
                $produk = Produk::find($produk_id);
                if ($produk) {
                    // Tambah ke stok detail
                    Stok::create([
                        'produk_id' => $produk_id,
                        'jumlah' => $request->jumlah[$index],
                        'tanggal_masuk' => $request->tanggal,
                        'harga_beli' => $request->harga_beli[$index],
                        'nomor_batch' => $request->nomor_batch[$index],
                        'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa[$index],
                    ]);

                    // Sinkronisasi total stok
                    $produk->stok = Stok::where('produk_id', $produk_id)->sum('jumlah');
                    $produk->save();
                }
            }
        });

        return redirect()->route('barangmasuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    public function edit(BarangMasuk $barangmasuk)
    {
        $suppliers = Supplier::all();
        $produk = Produk::all();
        $barangmasuk->load('detail');
        return view('admin.pages.barangmasuk.edit', compact('barangmasuk', 'suppliers', 'produk'));
    }

    public function update(Request $request, BarangMasuk $barangmasuk)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'nomor_transaksi' => 'required|unique:barang_masuks,nomor_transaksi,' . $barangmasuk->id,
            'tanggal' => 'required|date',
            'produk_id.*' => 'required|exists:produks,id',
            'jumlah.*' => 'required|numeric|min:1',
            'harga_beli.*' => 'required|numeric|min:0',
            'nomor_batch.*' => 'nullable|string|max:100',
            'tanggal_kadaluarsa.*' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request, $barangmasuk) {
            $barangmasuk->update([
                'supplier_id' => $request->supplier_id,
                'nomor_transaksi' => $request->nomor_transaksi,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            // Hapus stok lama berdasarkan detail barang masuk
            foreach ($barangmasuk->detail as $oldDetail) {
                Stok::where([
                    'produk_id' => $oldDetail->produk_id,
                    'jumlah' => $oldDetail->jumlah,
                    'harga_beli' => $oldDetail->harga_beli,
                    'nomor_batch' => $oldDetail->nomor_batch,
                    'tanggal_kadaluarsa' => $oldDetail->tanggal_kadaluarsa,
                ])->first()?->delete();
            }

            // Hapus detail lama
            DetailBarangMasuk::where('barang_masuk_id', $barangmasuk->id)->delete();

            // Tambah ulang detail dan stok
            foreach ($request->produk_id as $index => $produk_id) {
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $barangmasuk->id,
                    'produk_id' => $produk_id,
                    'jumlah' => $request->jumlah[$index],
                    'harga_beli' => $request->harga_beli[$index],
                    'nomor_batch' => $request->nomor_batch[$index],
                    'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa[$index],
                ]);

                Stok::create([
                    'produk_id' => $produk_id,
                    'jumlah' => $request->jumlah[$index],
                    'tanggal_masuk' => $request->tanggal,
                    'harga_beli' => $request->harga_beli[$index],
                    'nomor_batch' => $request->nomor_batch[$index],
                    'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa[$index],
                ]);
            }
        });

        return redirect()->route('barangmasuk.index')->with('success', 'Barang masuk & stok berhasil diperbarui.');
    }

    public function destroy(BarangMasuk $barangmasuk)
    {
        DB::transaction(function () use ($barangmasuk) {
            // Hapus stok yang terkait juga
            foreach ($barangmasuk->detail as $detail) {
                Stok::where([
                    'produk_id' => $detail->produk_id,
                    'jumlah' => $detail->jumlah,
                    'harga_beli' => $detail->harga_beli,
                    'nomor_batch' => $detail->nomor_batch,
                    'tanggal_kadaluarsa' => $detail->tanggal_kadaluarsa,
                ])->first()?->delete();
            }

            $barangmasuk->detail()->delete();
            $barangmasuk->delete();
        });

        return redirect()->route('barangmasuk.index')->with('success', 'Barang masuk berhasil dihapus.');
    }

    public function detail($id)
    {
        $barangmasuk = BarangMasuk::with(['supplier', 'detail.produk'])->findOrFail($id);
        return view('admin.pages.barangmasuk.detail', compact('barangmasuk'));
    }
}

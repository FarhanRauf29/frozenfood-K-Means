<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index()
    {
        $stoks = Stok::with('produk')->orderBy('tanggal_masuk', 'desc')->get();
        return view('admin.pages.stok.index', compact('stoks'));
    }

    public function create()
    {
        $produks = Produk::orderBy('nama')->get();
        return view('admin.pages.stok.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_masuk',
            'nomor_batch' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request) {
            $stok = Stok::create([
                'produk_id' => $request->produk_id,
                'jumlah' => $request->jumlah,
                'tanggal_masuk' => $request->tanggal_masuk,
                'harga_beli' => $request->harga_beli,
                'nomor_batch' => $request->nomor_batch,
                'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            ]);

            $this->updateProdukStok($request->produk_id);
        });

        return redirect('/admin/stok')->with('success', 'Stok berhasil ditambahkan.');
    }

    public function edit(Stok $stok)
    {
        $produks = Produk::orderBy('nama')->get();
        return view('admin.pages.stok.edit', compact('stok', 'produks'));
    }

    public function update(Request $request, Stok $stok)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_masuk',
            'nomor_batch' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request, $stok) {
            $oldProdukId = $stok->produk_id;

            $stok->update([
                'produk_id' => $request->produk_id,
                'jumlah' => $request->jumlah,
                'tanggal_masuk' => $request->tanggal_masuk,
                'harga_beli' => $request->harga_beli,
                'nomor_batch' => $request->nomor_batch,
                'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            ]);

            // Update stok produk lama jika produk berubah
            if ($oldProdukId != $request->produk_id) {
                $this->updateProdukStok($oldProdukId);
            }

            // Update stok produk baru
            $this->updateProdukStok($request->produk_id);
        });

        return redirect('/admin/stok')->with('success', 'Stok berhasil diperbarui.');
    }

    public function destroy(Stok $stok)
    {
        DB::transaction(function () use ($stok) {
            $produkId = $stok->produk_id;
            $stok->delete();
            $this->updateProdukStok($produkId);
        });

        return redirect('/admin/stok')->with('success', 'Stok berhasil dihapus.');
    }

    public function detail($id)
    {
        $stok = Stok::with('produk')->findOrFail($id);
        return view('admin.pages.stok.detail', compact('stok'));
    }

    public function getByProduk($id)
    {
        $stok = Stok::where('produk_id', $id)
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        if ($stok->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Tidak ada stok'], 404);
        }

        return response()->json(['success' => true, 'data' => $stok]);
    }

    protected function updateProdukStok($produkId)
    {
        $totalStok = Stok::where('produk_id', $produkId)->sum('jumlah');
        Produk::where('id', $produkId)->update(['stok' => $totalStok]);
    }
}

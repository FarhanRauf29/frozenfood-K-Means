<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Produk;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangkeluar = BarangKeluar::latest()->get();
        return view('admin.pages.barangkeluar.index', compact('barangkeluar'));
    }

    public function create()
    {
        $produk = Produk::all();
        return view('admin.pages.barangkeluar.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_transaksi' => 'required|unique:barang_keluars,nomor_transaksi',
            'tanggal' => 'required|date',
            'jenis_keluar' => 'required|in:penjualan,rusak,kadaluarsa',
            'user_proses' => 'required|string|max:100',
            'produk_id.*' => 'required|exists:produks,id',
            'jumlah.*' => 'required|numeric|min:1',
            'keterangan.*' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $barangkeluar = BarangKeluar::create([
                'nomor_transaksi' => $request->nomor_transaksi,
                'jenis_keluar' => $request->jenis_keluar,
                'user_proses' => $request->user_proses,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan_global ?? null,
            ]);

            foreach ($request->produk_id as $index => $produk_id) {
                // Kurangi stok produk
                $produk = Produk::find($produk_id);

                if ($produk && $produk->stok >= $request->jumlah[$index]) {
                    $produk->stok -= $request->jumlah[$index];
                    $produk->save();
                } else {
                    abort(400, 'Stok tidak mencukupi untuk produk: ' . $produk->name);
                }

                DetailBarangKeluar::create([
                    'barang_keluar_id' => $barangkeluar->id,
                    'produk_id' => $produk_id,
                    'jumlah' => $request->jumlah[$index],
                    'keterangan' => $request->keterangan[$index] ?? null,
                ]);
            }
        });

        return redirect()->route('barangkeluar.index')->with('success', 'Barang keluar berhasil dicatat.');
    }

    public function edit(BarangKeluar $barangkeluar)
    {
        $produk = Produk::all();
        $barangkeluar->load('detailBarangKeluars');
        return view('admin.pages.barangkeluar.edit', compact('barangkeluar', 'produk'));
    }

    public function update(Request $request, BarangKeluar $barangkeluar)
    {
        $request->validate([
            'nomor_transaksi' => 'required|unique:barang_keluars,nomor_transaksi,' . $barangkeluar->id,
            'tanggal' => 'required|date',
            'jenis_keluar' => 'required|in:penjualan,rusak,kadaluarsa',
            'user_proses' => 'required|string|max:100',
            'produk_id.*' => 'required|exists:produks,id',
            'jumlah.*' => 'required|numeric|min:1',
            'keterangan.*' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $barangkeluar) {
            // Kembalikan stok sebelumnya
            foreach ($barangkeluar->detailBarangKeluars as $detail) {
                $produk = Produk::find($detail->produk_id);
                if ($produk) {
                    $produk->stok += $detail->jumlah;
                    $produk->save();
                }
            }

            // Hapus detail lama
            $barangkeluar->detailBarangKeluars()->delete();

            // Update barang keluar
            $barangkeluar->update([
                'nomor_transaksi' => $request->nomor_transaksi,
                'jenis_keluar' => $request->jenis_keluar,
                'user_proses' => $request->user_proses,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan_global ?? null,
            ]);

            // Input ulang detail dan kurangi stok baru
            foreach ($request->produk_id as $index => $produk_id) {
                $produk = Produk::find($produk_id);

                if ($produk && $produk->stok >= $request->jumlah[$index]) {
                    $produk->stok -= $request->jumlah[$index];
                    $produk->save();
                } else {
                    abort(400, 'Stok tidak mencukupi untuk produk: ' . $produk->name);
                }

                DetailBarangKeluar::create([
                    'barang_keluar_id' => $barangkeluar->id,
                    'produk_id' => $produk_id,
                    'jumlah' => $request->jumlah[$index],
                    'keterangan' => $request->keterangan[$index] ?? null,
                ]);
            }
        });

        return redirect()->route('barangkeluar.index')->with('success', 'Barang keluar berhasil diperbarui.');
    }

    public function detail($id)
    {
        $barangkeluar = BarangKeluar::with('detailBarangKeluars.produk')->findOrFail($id);
        return view('admin.pages.barangkeluar.detail', compact('barangkeluar'));
    }

    public function destroy(BarangKeluar $barangkeluar)
    {
        DB::transaction(function () use ($barangkeluar) {
            // Kembalikan stok
            foreach ($barangkeluar->detailBarangKeluars as $detail) {
                $produk = Produk::find($detail->produk_id);
                if ($produk) {
                    $produk->stok += $detail->jumlah;
                    $produk->save();
                }
            }

            $barangkeluar->detailBarangKeluars()->delete();
            $barangkeluar->delete();
        });

        return redirect()->route('barangkeluar.index')->with('success', 'Barang keluar berhasil dihapus dan stok dikembalikan.');
    }
}

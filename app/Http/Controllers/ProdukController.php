<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Merk;
use App\Models\Kategori;
use App\Models\Stok;
use App\Models\SubKategori;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with(['merk', 'kategori', 'subkategori', 'stok'])->get();
        return view('admin.pages.produk.index', compact('produks'));
    }

    public function create()
    {
        $merks = Merk::all();
        $kategoris = Kategori::all();
        $subkategoris = SubKategori::all();
        return view('admin.pages.produk.create', compact('merks', 'kategoris', 'subkategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => 'required|unique:produks,kode_produk',
            'nama' => 'required',
            'barcode' => 'nullable',
            'satuan' => 'required',
            'stok' => 'nullable|string',
            'min_stock' => 'nullable|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'merk_id' => 'required|exists:merks,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'subkategori_id' => 'required|exists:subkategoris,id',
        ]);

        Produk::create($request->all());

        return redirect('/admin/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $merks = Merk::all();
        $kategoris = Kategori::all();
        $subkategoris = SubKategori::all();
        return view('admin.pages.produk.edit', compact('produk', 'merks', 'kategoris', 'subkategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kode_produk' => 'required|unique:produks,kode_produk,' . $produk->id,
            'nama' => 'required',
            'barcode' => 'nullable',
            'satuan' => 'required',
            'stok' => 'nullable|string',
            'min_stock' => 'nullable|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'merk_id' => 'required|exists:merks,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'subkategori_id' => 'required|exists:subkategoris,id',
        ]);

        $produk->update($request->all());

        return redirect('/admin/produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect('/admin/produk')->with('success', 'Produk berhasil dihapus.');
    }

    public function detail($id)
    {
        $produk = Produk::with(['merk', 'kategori', 'subkategori'])->findOrFail($id);
        return view('admin.pages.produk.detail', compact('produk'));
    }


    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);

        try {
            $data = Excel::toArray([], $request->file('file'));
            $imported = 0;

            if (!empty($data) && count($data)) {
                foreach ($data[0] as $index => $row) {
                    if ($index === 0) continue;

                    $kode = trim($row[0] ?? '');
                    $nama = trim($row[1] ?? '');
                    $barcode = trim($row[2] ?? '');
                    $satuan = trim($row[3] ?? 'pcs');
                    $min_stock = is_numeric($row[4] ?? null) ? (int)$row[4] : 0;
                    $max_stock = is_numeric($row[5] ?? null) ? (int)$row[5] : 0;
                    $merk_id = is_numeric($row[6] ?? null) ? (int)$row[6] : null;
                    $kategori_id = is_numeric($row[7] ?? null) ? (int)$row[7] : null;
                    $subkategori_id = is_numeric($row[8] ?? null) ? (int)$row[8] : null;

                    if (!$kode || !$nama) continue;
                    if ($merk_id && !Merk::find($merk_id)) continue;
                    if ($kategori_id && !Kategori::find($kategori_id)) continue;
                    if ($subkategori_id && !SubKategori::find($subkategori_id)) continue;

                    $produk = Produk::updateOrCreate(
                        ['kode_produk' => $kode],
                        [
                            'nama' => $nama,
                            'barcode' => $barcode,
                            'satuan' => $satuan,
                            'stok' => 0,
                            'min_stock' => $min_stock,
                            'max_stock' => $max_stock,
                            'merk_id' => $merk_id,
                            'kategori_id' => $kategori_id,
                            'subkategori_id' => $subkategori_id,
                        ]
                    );

                    $produk->stok()->delete();

                    Stok::create([
                        'produk_id' => $produk->id,
                        'tanggal_kadaluarsa' => Carbon::now()->addDays(rand(30, 365))->format('Y-m-d'),
                        'jumlah' => rand(100, 500),
                        'harga_beli' => rand(100000, 500000),
                        'tanggal_masuk' => Carbon::now()->subDays(rand(0, 30)),
                    ]);

                    $imported++;
                }

                return $imported > 0
                    ? back()->with('success', "{$imported} data produk berhasil diimpor.")
                    : back()->with('failed', 'Tidak ada data yang berhasil diimpor.');
            } else {
                return back()->with('failed', 'File kosong atau tidak sesuai format.');
            }
        } catch (\Exception $e) {
            Log::error('Import Produk Error: ' . $e->getMessage());
            return back()->with('failed', 'Terjadi kesalahan saat impor data.');
        }
    }
}

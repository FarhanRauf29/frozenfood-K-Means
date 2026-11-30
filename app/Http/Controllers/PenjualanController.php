<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('pelanggan')->get();
        return view('admin.pages.penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $produk = Produk::with('stok')->get();
        $stok = Stok::with('produk')->get();
        return view('admin.pages.penjualan.create', compact('pelanggans', 'produk', 'stok'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_penjualan' => 'required|date',
            'metode_pembayaran' => 'nullable|string',
            'produk_id.*' => 'required|exists:produks,id',
            'stok_id.*' => 'required',
            'jumlah.*' => 'required|numeric|min:1',
            'harga_jual.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $penjualan = Penjualan::create([
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'total_harga' => 0,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            $total = 0;

            foreach ($request->produk_id as $index => $produk_id) {
                $stokId = $request->stok_id[$index];
                $jumlah = $request->jumlah[$index];
                $hargaJual = $request->harga_jual[$index];

                // Cek apakah stok tersedia, jika tidak, buat stok baru
                $stok = Stok::find($stokId);

                if (!$stok) {
                    $stok = Stok::create([
                        'produk_id' => $produk_id,
                        'jumlah' => 0, // default awal
                    ]);
                    $stokId = $stok->id; // perbarui ID
                }

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $produk_id,
                    'stok_id' => $stokId,
                    'jumlah' => $jumlah,
                    'harga_jual' => $hargaJual,
                ]);

                // Update jumlah stok
                $stok->jumlah -= $jumlah;
                $stok->save();

                $total += $jumlah * $hargaJual;
            }

            $penjualan->update(['total_harga' => $total]);
        });

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan.');
    }

    public function edit(Penjualan $penjualan)
    {
        $penjualan->load('detailPenjualan.produk', 'detailPenjualan.stok');
        $pelanggans = Pelanggan::all();
        $produk = Produk::with('stok')->get();
        $stok = Stok::with('produk')->get();
        return view('admin.pages.penjualan.edit', compact('penjualan', 'pelanggans', 'produk', 'stok'));
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_penjualan' => 'required|date',
            'metode_pembayaran' => 'nullable|string',
            'produk_id.*' => 'required|exists:produks,id',
            'stok_id.*' => 'required|exists:stoks,id',
            'jumlah.*' => 'required|numeric|min:1',
            'harga_jual.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $penjualan) {
            foreach ($penjualan->detailPenjualan as $detail) {
                $stok = Stok::find($detail->stok_id);
                if ($stok) {
                    $stok->jumlah += $detail->jumlah;
                    $stok->save();
                }
            }

            $penjualan->detailPenjualan()->delete();

            $penjualan->update([
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            $total = 0;

            foreach ($request->produk_id as $index => $produk_id) {
                $stokId = $request->stok_id[$index];
                $jumlah = $request->jumlah[$index];
                $hargaJual = $request->harga_jual[$index];

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $produk_id,
                    'stok_id' => $stokId,
                    'jumlah' => $jumlah,
                    'harga_jual' => $hargaJual,
                ]);

                $stok = Stok::find($stokId);
                $stok->jumlah -= $jumlah;
                $stok->save();

                $total += $jumlah * $hargaJual;
            }

            $penjualan->update(['total_harga' => $total]);
        });

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diperbarui.');
    }

    public function destroy(Penjualan $penjualan)
    {
        DB::transaction(function () use ($penjualan) {
            foreach ($penjualan->detailPenjualan as $detail) {
                $stok = Stok::find($detail->stok_id);
                if ($stok) {
                    $stok->jumlah += $detail->jumlah;
                    $stok->save();
                }
            }

            $penjualan->detailPenjualan()->delete();
            $penjualan->delete();
        });

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }

    public function detail($id)
    {
        $penjualan = Penjualan::with([
            'pelanggan',
            'detailPenjualan.produk',
            'detailPenjualan.stok'
        ])->findOrFail($id);

        return view('admin.pages.penjualan.detail', compact('penjualan'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $penjualan_id = null;

        foreach ($rows as $i => $row) {

            if ($i <= 5) continue;


            if (!empty($row[21])) {
                $cekpelanggan = Pelanggan::where('nama', $row[5])
                    ->orWhere('alamat', $row[6])
                    ->first();

                if (!$cekpelanggan) {

                    continue;
                }


                $newPenjualan = Penjualan::create([
                    'pelanggan_id'      => $cekpelanggan->id,
                    'tanggal_penjualan' => $row[0],
                    'total_harga'       => $row[21],
                    'metode_pembayaran' => 'Cash',
                ]);


                $penjualan_id = $newPenjualan->id;

                continue;
            }


            if (!$penjualan_id) continue;

            $cekbarang = Produk::where('kode_produk', $row[10])->first();
            if (!$cekbarang) continue;

            $cekstok = Stok::where('produk_id', $cekbarang->id)->first();
            if (!$cekstok) continue;


            if (!is_numeric($row[12]) || !is_numeric($row[19])) continue;

            DetailPenjualan::create([
                'penjualan_id' => $penjualan_id,
                'produk_id'    => $cekbarang->id,
                'stok_id'      => $cekstok->id,
                'jumlah'       => (int) $row[12],
                'harga_jual'   => (float) $row[19],
            ]);


            $cekstok->jumlah -= (int) $row[12];
            $cekstok->save();
        }

        return redirect('/admin/penjualan')->with('success', "Data berhasil diimpor.");
    }


    public function analisis()
    {
        $produkData = DetailPenjualan::with('produk')
            ->get()
            ->groupBy('produk_id')
            ->map(function ($items, $produkId) {
                return [
                    'produk_id'       => $produkId,
                    'total_jumlah'    => $items->sum('jumlah'),
                    'frekuensi'       => $items->count(),
                    'total_penjualan' => $items->sum(fn($d) => $d->jumlah * $d->harga_jual),
                ];
            })
            ->values();

        if ($produkData->isEmpty()) {
            return back()->with('failed', 'Data penjualan kosong.');
        }

        Produk::query()->update(['demand_label' => null]);

        $labels = ['High Demand', 'Medium Demand', 'Low Demand'];

        $dataClustered = $produkData->map(function ($item) use ($labels) {
            $penjualan = $item['total_penjualan'];

            if ($penjualan >= 100000000) {
                $label = $labels[0];
            } elseif ($penjualan >= 50000000) {
                $label = $labels[1];
            } else {
                $label = $labels[2];
            }

            Produk::where('id', $item['produk_id'])->update([
                'demand_label' => $label,
            ]);

            return [
                'produk_id' => $item['produk_id'],
                'total_jumlah' => $item['total_jumlah'],
                'frekuensi' => $item['frekuensi'],
                'total_penjualan' => $penjualan,
                'label' => $label
            ];
        });

        $centroids = collect($labels)->map(function ($label) use ($dataClustered) {
            $group = $dataClustered->where('label', $label);

            if ($group->isEmpty()) {
                return [
                    'label' => $label,
                    'total_jumlah' => 0,
                    'frekuensi' => 0,
                    'total_penjualan' => 0,
                ];
            }

            return [
                'label' => $label,
                'total_jumlah' => $group->avg('total_jumlah'),
                'frekuensi' => $group->avg('frekuensi'),
                'total_penjualan' => $group->avg('total_penjualan'),
            ];
        });

        $data = Produk::all();

        return view('admin.pages.penjualan.analisis', [
            'data'      => $data,
            'centroids' => $centroids,
            'clusters'  => $dataClustered->groupBy('label'),
        ])->with('success', 'Analisis berdasarkan range total penjualan berhasil dilakukan.');
    }
}

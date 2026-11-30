<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::all();
        return view('admin.pages.pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('admin.pages.pelanggan.create');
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


        foreach ($rows as $i => $row) {
            // Lewati baris pertama (header)
            if ($i <= 5) continue;

            $cek = Pelanggan::where('nama', $row[5])->first();
            if ($cek) {
                continue;
            }

            Pelanggan::create([
                'nama'    => $row[5],
                'alamat'  => $row[6] ?? '-',
                'telepon' => '-',
                'anggota' => 0,
            ]);
        }

        return redirect('/admin/pelanggan')->with('success', "Data berhasil diimpor.");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'anggota' => 'nullable|boolean',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'anggota' => $request->anggota ? 1 : 0,
        ]);

        return redirect('/admin/pelanggan')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pages.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'anggota' => 'nullable|boolean',
        ]);

        $pelanggan->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'anggota' => $request->anggota ? 1 : 0,
        ]);

        return redirect('/admin/pelanggan')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect('/admin/pelanggan')->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function detail($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('admin.pages.pelanggan.detail', compact('pelanggan'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Merk;
use App\Models\Supplier;
use Illuminate\Http\Request;

class MerkController extends Controller
{
    public function index()
    {
        $merks = Merk::with('supplier')->get();
        return view('admin.pages.merk.index', compact('merks'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('admin.pages.merk.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_merk' => 'required|unique:merks,kode_merk',
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        Merk::create([
            'kode_merk' => $request->kode_merk,
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
            'supplier_id' => $request->supplier_id,
        ]);

        return redirect('/admin/merk')->with('success', 'Merk berhasil ditambahkan.');
    }

    public function edit(Merk $merk)
    {
        $suppliers = Supplier::all();
        return view('admin.pages.merk.edit', compact('merk', 'suppliers'));
    }

    public function update(Request $request, Merk $merk)
    {
        $request->validate([
            'kode_merk' => 'required|unique:merks,kode_merk,' . $merk->id,
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        $merk->update([
            'kode_merk' => $request->kode_merk,
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
            'supplier_id' => $request->supplier_id,
        ]);

        return redirect('/admin/merk')->with('success', 'Merk berhasil diperbarui.');
    }

    public function destroy(Merk $merk)
    {
        $merk->delete();
        return redirect('/admin/merk')->with('success', 'Merk berhasil dihapus.');
    }

    public function detail($id)
    {
        $merk = Merk::with('supplier')->findOrFail($id);
        return view('admin.pages.merk.detail', compact('merk'));
    }
}

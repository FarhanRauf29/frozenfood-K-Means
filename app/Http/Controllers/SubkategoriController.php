<?php

namespace App\Http\Controllers;

use App\Models\SubKategori;
use App\Models\Kategori;
use Illuminate\Http\Request;

class SubKategoriController extends Controller
{
    public function index()
    {
        $subkategoris = SubKategori::with('kategori')->get();
        return view('admin.pages.subkategori.index', compact('subkategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.pages.subkategori.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required|exists:kategoris,id'
        ]);

        SubKategori::create($request->all());
        return redirect('/admin/subkategori')->with('success', 'Subkategori berhasil ditambahkan.');
    }

    public function edit(SubKategori $subkategori)
    {
        $kategoris = Kategori::all();
        return view('admin.pages.subkategori.edit', compact('subkategori', 'kategoris'));
    }

    public function update(Request $request, SubKategori $subkategori)
    {
        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required|exists:kategoris,id'
        ]);

        $subkategori->update($request->all());
        return redirect('/admin/subkategori')->with('success', 'Subkategori berhasil diperbarui.');
    }

    public function destroy(SubKategori $subkategori)
    {
        $subkategori->delete();
        return redirect('/admin/subkategori')->with('success', 'Subkategori berhasil dihapus.');
    }
}

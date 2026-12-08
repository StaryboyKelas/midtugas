<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $data = Kategori::withCount('barangs')->latest()->get();
        return view('kategori.index', compact('data'));
    }

    public function create()
    {
        return view('kategori.form', ['kategori' => new Kategori(), 'aksi' => 'Tambah']);
    }

    public function store(Request $request)
    {
        $request->validate(['nama_kategori' => ['required', 'string', 'max:100', 'unique:kategoris,nama_kategori']]);
        Kategori::create($request->only('nama_kategori'));
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.form', ['kategori' => $kategori, 'aksi' => 'Edit']);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate(['nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategoris', 'nama_kategori')->ignore($kategori->id)]]);
        $kategori->update($request->only('nama_kategori'));
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->barangs()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh barang.');
        }
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}

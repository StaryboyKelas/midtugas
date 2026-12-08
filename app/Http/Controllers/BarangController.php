<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index()
    {
        $data = Barang::with('kategori')->latest()->get();
        $bisaKelola = session('role') === 'admin';
        $routePrefix = $bisaKelola ? 'admin.barang' : 'kasir.barang';
        return view('barang.index', compact('data', 'bisaKelola', 'routePrefix'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('barang.form', ['barang' => new Barang(), 'kategoris' => $kategoris, 'aksi' => 'Tambah']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', 'unique:barangs,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
        Barang::create($request->only('kode_barang', 'nama_barang', 'kategori_id', 'harga', 'stok'));
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('barang.form', compact('barang', 'kategoris') + ['aksi' => 'Edit']);
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', Rule::unique('barangs', 'kode_barang')->ignore($barang->id)],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
        $barang->update($request->only('kode_barang', 'nama_barang', 'kategori_id', 'harga', 'stok'));
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return back()->with('success', 'Barang berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('created_at', 'desc')->get();
        return view('produk.index', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk'  => 'required|unique:produk,kode_produk',
            'nama_produk'  => 'required|string|max:100',
            'kategori'     => 'required|string|max:50',
            'harga'        => 'required|numeric',
            'stok'         => 'required|integer',
            'deskripsi'    => 'nullable|string',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'kode_produk'  => 'required|unique:produk,kode_produk,' . $id . ',id_produk',
            'nama_produk'  => 'required|string|max:100',
            'kategori'     => 'required|string|max:50',
            'harga'        => 'required|numeric',
            'stok'         => 'required|integer',
            'deskripsi'    => 'nullable|string',
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
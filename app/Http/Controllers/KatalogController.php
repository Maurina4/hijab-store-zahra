<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class KatalogController extends Controller
{
    public function index()
    {
        $produk = Produk::where('stok', '>', 0)->orderBy('nama_produk')->get();
        return view('katalog.index', compact('produk'));
    }
}
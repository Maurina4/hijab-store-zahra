<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\StokMovement;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('nama_produk')->get();
        $riwayat = StokMovement::with('produk')->orderBy('tanggal', 'desc')->get();

        return view('stok.index', compact('produk', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produk,id_produk',
            'jenis'     => 'required|in:masuk,keluar',
            'jumlah'    => 'required|integer|min:1',
            'tanggal'   => 'required|date',
        ]);

        $produk = Produk::findOrFail($request->id_produk);

        if ($request->jenis === 'masuk') {
            $produk->stok += $request->jumlah;
        } else {
            if ($produk->stok < $request->jumlah) {
                return back()->with('error', 'Stok tidak mencukupi untuk barang keluar.');
            }
            $produk->stok -= $request->jumlah;
        }
        $produk->save();

        StokMovement::create($request->all());

        return redirect()->route('stok.index')->with('success', 'Data stok berhasil disimpan.');
    }
}
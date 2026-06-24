<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
        $query = Transaksi::with('pelanggan', 'detail.produk');

        if ($request->filled('start') && $request->filled('end')) {
            $query->whereBetween('tanggal', [$request->start, $request->end]);
        }

        $transaksi = $query->orderBy('tanggal', 'desc')->get();

        $totalTransaksi = $transaksi->count();
        $totalPenjualan = $transaksi->sum('total_bayar');
        $rataRata = $totalTransaksi > 0 ? $totalPenjualan / $totalTransaksi : 0;

        return view('laporan.penjualan', compact('transaksi', 'totalTransaksi', 'totalPenjualan', 'rataRata'));
    }

    public function stok()
    {
        $produk = Produk::orderBy('nama_produk')->get();
        return view('laporan.stok', compact('produk'));
    }
}
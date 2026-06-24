<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('pelanggan', 'detail.produk')->orderBy('tanggal', 'desc')->get();
        $produk = Produk::where('stok', '>', 0)->get();
        $pelanggan = Pelanggan::orderBy('nama')->get();

        return view('transaksi.index', compact('transaksi', 'produk', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan'     => 'required|exists:pelanggan,id_pelanggan',
            'id_produk'        => 'required|array|min:1',
            'id_produk.*'      => 'exists:produk,id_produk',
            'jumlah'           => 'required|array',
            'jumlah.*'         => 'integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $totalBayar = 0;
            $detailItems = [];

            foreach ($request->id_produk as $i => $idProduk) {
                $produk = Produk::findOrFail($idProduk);
                $jumlah = $request->jumlah[$i];

                if ($produk->stok < $jumlah) {
                    throw new \Exception("Stok produk {$produk->nama_produk} tidak cukup.");
                }

                $subtotal = $produk->harga * $jumlah;
                $totalBayar += $subtotal;

                $detailItems[] = [
                    'id_produk' => $idProduk,
                    'jumlah'    => $jumlah,
                    'subtotal'  => $subtotal,
                ];

                $produk->stok -= $jumlah;
                $produk->save();
            }

            $transaksi = Transaksi::create([
                'tanggal'      => now()->format('Y-m-d'),
                'total_bayar'  => $totalBayar,
                'id_pelanggan' => $request->id_pelanggan,
            ]);

            foreach ($detailItems as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk'    => $item['id_produk'],
                    'jumlah'       => $item['jumlah'],
                    'subtotal'     => $item['subtotal'],
                ]);
            }

            DB::commit();

            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
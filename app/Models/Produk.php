<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = ['kode_produk', 'nama_produk', 'kategori', 'harga', 'stok', 'deskripsi'];

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_produk');
    }

    public function stokMovements()
    {
        return $this->hasMany(StokMovement::class, 'id_produk');
    }
}
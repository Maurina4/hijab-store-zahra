<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMovement extends Model
{
    protected $table = 'stok_movements';
    protected $fillable = ['id_produk', 'jenis', 'jumlah', 'tanggal'];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
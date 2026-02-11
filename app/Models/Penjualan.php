<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $primaryKey = 'id_penjualan';
    protected $guarded = [];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'no_pelanggan');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'kode_penjualan',
        'tanggal_penjualan',
        'barang_id',
        'jumlah_terjual',
        'harga_satuan',
        'total_harga',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}

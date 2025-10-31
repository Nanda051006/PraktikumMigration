<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'deskripsi',
    ];

    // Relasi: satu produk bisa muncul di banyak detail pesanan
    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}

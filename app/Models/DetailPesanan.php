<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesanans';

    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    // Relasi: satu detail pesanan milik satu pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    // Relasi: satu detail pesanan berhubungan dengan satu produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Hitung subtotal otomatis (opsional)
    public function hitungSubtotal()
    {
        return $this->jumlah * $this->harga_satuan;
    }
}

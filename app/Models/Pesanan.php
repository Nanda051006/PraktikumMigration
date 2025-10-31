<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'tanggal_pesanan',
        'pelanggan_id',
        'total_harga',
        'status',
    ];

    // Relasi: satu pesanan milik satu pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // Relasi: satu pesanan memiliki banyak detail pesanan
    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    // Hitung total harga otomatis (opsional)
    public function hitungTotal()
    {
        return $this->detailPesanans->sum('subtotal');
    }
}

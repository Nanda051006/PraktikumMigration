<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // Nama tabel (optional, Laravel otomatis pakai bentuk jamak)
    protected $table = 'pelanggans';

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'nama',
        'alamat',
        'email',
        'no_telepon',
    ];

    // Relasi: satu pelanggan memiliki banyak pesanan
    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}

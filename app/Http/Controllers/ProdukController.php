<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function Produk()
    {
        $data = Produk::all();
        return view('Produk', compact('data'));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPesanan;

class DetailPesananController extends Controller
{
    public function DetailPesanan()
    {
        $data = DetailPesanan::all();
        return view('Detail_Pesanan', compact('data'));
    }
}
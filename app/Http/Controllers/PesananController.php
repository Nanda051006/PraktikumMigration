<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class PesananController extends Controller
{
    public function Pesanan()
    {
        $data = Pesanan::all();
        return view('Pesanan', compact('data'));
    }
}
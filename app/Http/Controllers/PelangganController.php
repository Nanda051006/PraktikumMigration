<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function Pelanggan()
    {
        $data = Pelanggan::all();
        return view('pelanggan', compact('data'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;

class DetailPesananController extends Controller
{
    public function index()
    {
        $detailPesanans = DetailPesanan::with(['pesanan', 'produk'])->get();
        return view('detailpesanan.index', compact('detailPesanans'));
    }
}

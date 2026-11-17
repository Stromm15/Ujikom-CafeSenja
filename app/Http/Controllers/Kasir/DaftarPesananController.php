<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class DaftarPesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('details.menu')
            ->latest()
            ->get();

        return view('kasir.pages.DaftarPesanan', compact('pesanans'));
    }
}

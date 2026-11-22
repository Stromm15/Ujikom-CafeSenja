<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class DaftarMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('reseps.bahan')
            ->orderBy('nama')
            ->get()
            ->each->sinkronkanStatus();

        return view('kasir.pages.DaftarMenu', compact('menus'));
    }
}

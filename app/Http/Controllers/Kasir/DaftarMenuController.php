<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class DaftarMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('nama')->get();

        return view('kasir.pages.DaftarMenu', compact('menus'));
    }
}

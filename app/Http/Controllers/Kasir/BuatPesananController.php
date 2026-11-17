<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BuatPesananController extends Controller
{
    public function index()
    {
        $menus = Menu::where('is_aktif', true)->get();

        return view('kasir.pages.BuatPesanan', compact('menus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'integer', 'min:1', 'max:10'],
            'metode_bayar' => ['required', 'in:Tunai,QRIS'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $pesanan = DB::transaction(function () use ($data) {

            $subtotal = 0;
            $daftarMenu = [];

            foreach ($data['items'] as $item) {

                $menu = Menu::with('reseps.bahan')
                    ->where('is_aktif', true)
                    ->findOrFail($item['menu_id']);

                $harga = $menu->harga_jual;
                $jumlah = $item['jumlah'];

                $subtotal += $harga * $jumlah;

                $daftarMenu[] = [
                    'menu' => $menu,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                ];

                // Pastikan menu memiliki resep
                if ($menu->reseps->isEmpty()) {
                    throw ValidationException::withMessages([
                        'stok' => "Menu {$menu->nama} belum memiliki resep.",
                    ]);
                }

                // Periksa stok setiap bahan
                foreach ($menu->reseps as $resep) {

                    $bahan = $resep->bahan;
                    $dibutuhkan = $resep->takaran * $jumlah;

                    if (!$bahan || $bahan->stock < $dibutuhkan) {
                        throw ValidationException::withMessages([
                            'stok' => "Stok bahan tidak mencukupi untuk menu {$menu->nama}.",
                        ]);
                    }
                }
            }

            $service = round($subtotal * 0.05, 2);
            $pajak = round(($subtotal + $service) * 0.10, 2);
            $total = $subtotal + $service + $pajak;

            // Simpan pesanan
            $pesanan = Pesanan::create([
                'kasir_id' => Auth::id(),
                'pelanggan_id' => null,
                'nomor_meja' => $data['nomor_meja'],
                'kode_pesanan' => 'SENJA-' . str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT),
                'subtotal' => $subtotal,
                'service_charge' => $service,
                'pajak' => $pajak,
                'total' => $total,
                'metode_bayar' => $data['metode_bayar'],
                'status' => 'Baru',
            ]);

            // Simpan detail pesanan
            foreach ($daftarMenu as $item) {

                $pesanan->details()->create([
                    'menu_id' => $item['menu']->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                ]);
            }

            // Kurangi stok bahan baku
            foreach ($daftarMenu as $item) {

                foreach ($item['menu']->reseps as $resep) {

                    $bahan = $resep->bahan;
                    $dibutuhkan = $resep->takaran * $item['jumlah'];

                    $bahan->stock -= $dibutuhkan;
                    $bahan->save();
                }
            }

            return $pesanan;
        });

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'kode_pesanan' => $pesanan->kode_pesanan,
            'total' => $pesanan->total,
        ], 201);
    }
}

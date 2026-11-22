<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Pesanan;

class DaftarPesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanans = Pesanan::with(['details.menu', 'pelanggan'])
            ->when($request->kode, function ($query, $kode) {
                $query->where('kode_pesanan', 'like', "%{$kode}%");
            })
            ->latest()
            ->get();

        return view('kasir.pages.DaftarPesanan', compact('pesanans'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:proses,batal,selesai'],
        ]);

        DB::transaction(function () use ($pesanan, $data) {

            $pesanan = Pesanan::with('details.menu.reseps.bahan')
                ->lockForUpdate()
                ->findOrFail($pesanan->id);

            if ($data['aksi'] === 'proses' && $pesanan->status === 'Baru') {

                $pesanan->status = 'Diproses';

            } elseif ($data['aksi'] === 'batal' && $pesanan->status === 'Baru') {

                // Kembalikan stok bahan baku
                foreach ($pesanan->details as $detail) {

                    foreach ($detail->menu->reseps as $resep) {

                        $bahan = $resep->bahan;

                        if ($bahan) {
                            $bahan->increment(
                                'stock',
                                $resep->takaran * $detail->jumlah
                            );
                        }
                    }

                    if ($detail->menu) {
                        $detail->menu->load('reseps.bahan');

                        $bisaDipesan = $detail->menu->reseps->isNotEmpty()
                            && $detail->menu->reseps->every(function ($resep) {
                                return $resep->bahan
                                    && (float) $resep->bahan->stock >= (float) $resep->takaran;
                            });

                        $detail->menu->update([
                            'status' => $bisaDipesan ? 'tersedia' : 'habis',
                        ]);
                    }
                }

                $pesanan->status = 'Batal';

            } elseif ($data['aksi'] === 'selesai' && $pesanan->status === 'Diproses') {

                $pesanan->status = 'Selesai';

            } else {

                throw ValidationException::withMessages([
                    'aksi' => 'Perubahan status pesanan tidak valid.',
                ]);
            }

            $pesanan->save();
        });

        return redirect()
            ->route('kasir.daftar-pesanan')
            ->with('success', 'Status pesanan berhasil diperbarui.');
}
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MobileApiController extends Controller
{
    private function getAuthUser(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return null;
        }
        return User::where('remember_token', $token)->first();
    }

    // 1. Daftar Akun Pelanggan
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'required|digits_between:10,15|unique:users,no_hp',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nomor_hp.unique' => 'Nomor HP sudah terdaftar.',
            'nomor_hp.digits_between' => 'Nomor HP harus angka minimal 10 digit.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Ulangi password tidak sama.',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'no_hp' => $request->nomor_hp,
            'password' => $request->password,
            'role' => 'pelanggan',
            'wajib_ganti_pw' => false,
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user' => $user,
        ], 201);
    }

    // 2. Login Pelanggan
    public function login(Request $request)
    {
        $request->validate([
            'nomor_hp' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('no_hp', $request->nomor_hp)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Nomor HP atau password salah.'
            ], 401);
        }

        if ($user->role !== 'pelanggan') {
            return response()->json([
                'message' => 'Akun ini bukan akun pelanggan.'
            ], 403);
        }

        $token = Str::random(60);
        $user->update(['remember_token' => $token]);

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user,
        ]);
    }

    // 3. Ganti Password
    public function gantiPassword(Request $request)
    {
        $user = $this->getAuthUser($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->password_lama, $user->password)) {
            return response()->json([
                'message' => 'Password lama / sementara tidak sesuai.'
            ], 422);
        }

        $user->update([
            'password' => $request->password_baru,
            'wajib_ganti_pw' => false,
        ]);

        return response()->json(['message' => 'Password berhasil diperbarui']);
    }

    // 4. Ambil Daftar Menu (hanya menu aktif & sinkron stok resep)
    public function menus(Request $request)
    {
        $user = $this->getAuthUser($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $menus = Menu::with('reseps.bahan')
            ->where('is_aktif', true)
            ->get()
            ->each(function ($menu) {
                $this->sinkronkanStatusMenu($menu);
            });

        return response()->json(['data' => $menus]);
    }

    // 5. Buat Pesanan Baru + Potong Stok Bahan Baku
    public function storePesanan(Request $request)
    {
        $user = $this->getAuthUser($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->validate([
            'nomor_meja' => 'required|integer|min:1|max:10',
            'metode_bayar' => 'required|in:Tunai,QRIS',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $adaPesananBaru = Pesanan::where('pelanggan_id', $user->id)
            ->where('status', 'Baru')
            ->exists();

        if ($adaPesananBaru) {
            return response()->json([
                'message' => 'Kamu masih punya pesanan berstatus Baru. Tunggu diproses kasir dulu.'
            ], 422);
        }

        try {
            return DB::transaction(function () use ($request, $user) {
                $subtotal = 0;
                $daftarMenu = [];
                $kebutuhanGabungan = [];

                foreach ($request->items as $item) {
                    $menu = Menu::with('reseps.bahan')
                        ->where('is_aktif', true)
                        ->findOrFail($item['menu_id']);

                    if (strtolower($menu->status) === 'habis') {
                        throw ValidationException::withMessages([
                            'stok' => "Menu {$menu->nama} sedang habis.",
                        ]);
                    }

                    if ($menu->reseps->isEmpty()) {
                        throw ValidationException::withMessages([
                            'stok' => "Menu {$menu->nama} belum memiliki resep.",
                        ]);
                    }

                    $harga = $menu->harga_jual;
                    $jumlah = $item['jumlah'];
                    $subtotal += $harga * $jumlah;

                    $daftarMenu[] = [
                        'menu' => $menu,
                        'jumlah' => $jumlah,
                        'harga' => $harga,
                    ];

                    foreach ($menu->reseps as $resep) {
                        $kebutuhanGabungan[$resep->bahan_id] =
                            ($kebutuhanGabungan[$resep->bahan_id] ?? 0)
                            + ($resep->takaran * $jumlah);
                    }
                }

                // Cek kecukupan stok semua bahan baku
                foreach ($kebutuhanGabungan as $bahanId => $dibutuhkan) {
                    $bahan = BahanBaku::find($bahanId);

                    if (!$bahan || $bahan->stock < $dibutuhkan) {
                        throw ValidationException::withMessages([
                            'stok' => $bahan
                                ? "Stok {$bahan->nama} tidak cukup. Dibutuhkan {$dibutuhkan} {$bahan->satuan}, tersedia {$bahan->stock}."
                                : 'Stok bahan tidak mencukupi.',
                        ]);
                    }
                }

                // Samakan rumus Service 5% & Pajak 10% dengan kasir/BuatPesananController
                $serviceCharge = round($subtotal * 0.05, 2);
                $pajak = round(($subtotal + $serviceCharge) * 0.10, 2);
                $total = $subtotal + $serviceCharge + $pajak;

                $pesanan = Pesanan::forceCreate([
                    'kasir_id' => null,
                    'pelanggan_id' => $user->id,
                    'kode_pesanan' => 'SENJA-' . str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT),
                    'nomor_meja' => $request->nomor_meja,
                    'metode_bayar' => $request->metode_bayar,
                    'subtotal' => $subtotal,
                    'service_charge' => $serviceCharge,
                    'pajak' => $pajak,
                    'total' => $total,
                    'status' => 'Baru',
                ]);

                foreach ($daftarMenu as $item) {
                    DetailPesanan::forceCreate([
                        'pesanan_id' => $pesanan->id,
                        'menu_id' => $item['menu']->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga'],
                    ]);

                    // Potong stok bahan baku sesuai resep
                    foreach ($item['menu']->reseps as $resep) {
                        $bahan = $resep->bahan;
                        $dibutuhkan = $resep->takaran * $item['jumlah'];

                        $bahan->stock -= $dibutuhkan;
                        $bahan->save();
                    }

                    $this->sinkronkanStatusMenu($item['menu']);
                }

                return response()->json([
                    'message' => 'Pesanan berhasil dibuat',
                    'data' => $pesanan,
                ], 201);
            });
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Stok tidak mencukupi.';
            return response()->json(['message' => $firstError], 422);
        }
    }

    private function sinkronkanStatusMenu(Menu $menu): void
    {
        $menu->load('reseps.bahan');

        if ($menu->reseps->isEmpty()) {
            $menu->update(['status' => 'habis']);
            return;
        }

        $bisaDipesan = $menu->reseps->every(function ($resep) {
            return $resep->bahan
                && (float) $resep->bahan->stock >= (float) $resep->takaran;
        });

        $menu->update([
            'status' => $bisaDipesan ? 'tersedia' : 'habis',
        ]);
    }

    // 6. Riwayat & Status Pesanan Saya
    public function pesananSaya(Request $request)
    {
        $user = $this->getAuthUser($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $pesanans = Pesanan::where('pelanggan_id', $user->id)
            ->latest()
            ->get()
            ->map(function ($pesanan) {
                $details = DetailPesanan::where('pesanan_id', $pesanan->id)
                    ->get()
                    ->map(function ($detail) {
                        $detail->menu = Menu::find($detail->menu_id);
                        return $detail;
                    });
                $pesanan->detail_pesanans = $details;
                return $pesanan;
            });

        return response()->json(['data' => $pesanans]);
    }

    // 7. Logout
    public function logout(Request $request)
    {
        $user = $this->getAuthUser($request);
        if ($user) {
            $user->update(['remember_token' => null]);
        }

        return response()->json(['message' => 'Logout berhasil']);
    }
}

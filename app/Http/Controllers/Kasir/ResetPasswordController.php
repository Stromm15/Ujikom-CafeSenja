<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    // Menampilkan halaman reset password
    public function index(Request $request)
    {
        abort_unless(Auth::user()?->role === 'kasir', 403);

        $no_hp = $request->no_hp;

        $pelanggan = User::where('role', 'pelanggan')
            ->when($no_hp, function ($query) use ($no_hp) {
                $query->where('no_hp', 'like', '%' . $no_hp . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kasir.pages.ResetPassword', compact('pelanggan', 'no_hp'));
    }

    // Mereset password pelanggan
    public function reset(User $user)
    {
        abort_unless(Auth::user()?->role === 'kasir', 403);

        abort_unless($user->role === 'pelanggan', 404);

        $passwordSementara = 'kopisenja' . random_int(1000, 9999);

        $user->password = $passwordSementara;
        $user->wajib_ganti_pw = true;
        $user->save();

        return redirect()
            ->route('kasir.reset-password')
            ->with('passwordSementara', $passwordSementara)
            ->with('namaPelanggan', $user->nama)
            ->with('success', 'Password pelanggan berhasil direset.');
    }

    // Mengganti password akun kasir sendiri
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        abort_unless($user?->role === 'kasir', 403);

        $request->validate([
            'password_lama' => ['required'],
            'password_baru' => ['required', 'min:3', 'confirmed'],
        ]);

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->password = $request->password_baru;
        $user->wajib_ganti_pw = false;
        $user->save();

        return back()->with('passwordBerhasil', true);
    }
}

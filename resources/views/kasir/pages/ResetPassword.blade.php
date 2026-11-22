<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF9EB] font-poppins">

    @include('kasir.components.sidebar')


    <div id="modalPassword"
        class="hidden fixed inset-0 bg-black/50 items-center justify-center z-50">

        <div class="bg-white rounded-2xl border-2 border-black p-7 w-full max-w-md mx-4">

            <h2 class="text-xl font-bold mb-5">Ganti Password Saya</h2>

            <form action="{{ route('kasir.ganti-password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Password Lama</label>
                    <input type="password" name="password_lama" required
                        class="w-full border border-gray-700 rounded-lg px-3 py-2">
                    @error('password_lama')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Password Baru</label>
                    <input type="password" name="password_baru" required
                        class="w-full border border-gray-700 rounded-lg px-3 py-2">
                    @error('password_baru')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" required
                        class="w-full border border-gray-700 rounded-lg px-3 py-2">
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="tutupFormPassword()"
                        class="flex-1 bg-gray-200 py-2 rounded-lg font-bold">
                        Batal
                    </button>

                    <button type="submit"
                        class="flex-1 bg-[#FF9F38] py-2 rounded-lg font-bold border-2 border-black">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <main class="ml-64 min-h-screen px-10 py-8">

        <!-- Judul Halaman -->
        <div class="mb-6">
            <h1 class="text-3xl font-extrabold text-black tracking-tight">
                Reset password pelanggan
            </h1>
        </div>

        <div class="mb-6">
            <button type="button"
                onclick="bukaFormPassword()"
                class="bg-[#FF9F38] hover:opacity-90 text-black font-bold text-sm px-5 py-2 rounded-lg border-2 border-black">
                Ganti Password Saya
            </button>
        </div>

        <!-- Form Pencarian -->
        <form action="{{ route('kasir.reset-password') }}" method="GET" class="mb-4 max-w-xs">
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-800 mb-1.5">
                    Nomor HP
                </label>

                <input type="text"
                    name="no_hp"
                    value="{{ $no_hp }}"
                    placeholder="089912019210"
                    class="w-full bg-white border border-gray-800 rounded-lg px-3.5 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FF9F38]">
            </div>

            <button type="submit"
                class="w-full bg-white hover:bg-gray-100 text-black font-bold text-sm py-2 rounded-lg border-2 border-black transition cursor-pointer">
                Cari
            </button>
        </form>

        <!-- Tombol Kembali setelah pencarian -->
        @if ($no_hp)
            <a href="{{ route('kasir.reset-password') }}"
                class="inline-block mb-6 bg-white hover:bg-gray-100 text-black font-bold text-sm px-5 py-2 rounded-lg border-2 border-black transition">
                ← Kembali
            </a>
        @endif

        <!-- Card Utama Tabel -->
        <div class="bg-white border border-gray-800 rounded-2xl px-8 py-6">

            <!-- Tabel Pelanggan -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="border-b-2 border-gray-600 text-gray-700 text-lg">
                            <th class="px-4 py-3 font-normal w-1/3">Username</th>
                            <th class="px-4 py-3 font-normal w-1/3">No HP</th>
                            <th class="px-4 py-3 font-normal text-center w-1/3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-800 text-sm">

                        @forelse ($pelanggan as $user)
                            <tr class="border-b border-gray-400 hover:bg-[#FFFCF5]">

                                <td class="px-4 py-4 font-medium">
                                    {{ $user->nama }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $user->no_hp }}
                                </td>

                                <td class="px-4 py-4 text-center">

                                    <form action="{{ route('kasir.reset-password.reset', $user->id) }}"
                                        method="POST"
                                        class="form-reset inline">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            style="background-color: #FF9F38;"
                                            class="hover:opacity-90 text-black text-xs font-bold px-4 py-2 rounded-lg border-2 border-black transition cursor-pointer">
                                            Reset Password
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-12 text-center text-gray-400">
                                    @if ($no_hp)
                                        Pelanggan dengan nomor HP tersebut tidak ditemukan.
                                    @else
                                        Belum ada data pelanggan.
                                    @endif
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $pelanggan->links() }}
            </div>

        </div>

    </main>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        // Konfirmasi sebelum reset password
        document.querySelectorAll('.form-reset').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Reset Password?',
                    text: 'Password pelanggan akan diganti dengan password sementara.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#FF9F38',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Ya, Reset',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Menampilkan password sementara setelah berhasil reset
        const passwordSementara = @js(session('passwordSementara'));
        const namaPelanggan = @js(session('namaPelanggan'));

        if (passwordSementara) {
            Swal.fire({
                title: 'Password Berhasil Direset!',
                html: `
                    <div class="text-left">
                        <p class="mb-3">Password sementara untuk <b>${namaPelanggan}</b>:</p>
                        <div class="bg-gray-100 rounded-lg p-3 text-center">
                            <span class="font-bold text-lg tracking-wider">${passwordSementara}</span>
                        </div>
                        <p class="text-sm text-red-500 mt-3">
                            Simpan password ini dan berikan kepada pelanggan.
                        </p>
                    </div>
                `,
                icon: 'success',
                confirmButtonColor: '#FF9F38',
                confirmButtonText: 'Mengerti'
            });
        }


        function bukaFormPassword() {
            const modal = document.getElementById('modalPassword');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupFormPassword() {
            const modal = document.getElementById('modalPassword');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        @if (session('passwordBerhasil'))
            Swal.fire({
                title: 'Berhasil!',
                text: 'Password akun kasir berhasil diganti.',
                icon: 'success',
                confirmButtonColor: '#FF9F38'
            });
        @endif

        @if ($errors->has('password_lama') || $errors->has('password_baru'))
            bukaFormPassword();
        @endif
        
    </script>

</body>
</html>

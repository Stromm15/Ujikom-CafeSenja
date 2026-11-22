<aside class="w-64 h-screen bg-white border-r border-gray-200 flex flex-col justify-between p-6 fixed left-0 top-0 font-poppins">
    <!-- Bagian Atas: Logo & Menu Navigasi -->
    <div>
        <!-- Header / Brand -->
        <div class="pb-4 border-b-2 border-gray-800">
            <h1 class="text-3xl font-extrabold text-gray-900">
                Kopi <span class="text-[#FF9F38]">Senja</span>
            </h1>
            <p class="text-sm font-medium text-gray-600 mt-0.5">Masuk sebagai kasir</p>
        </div>

        <!-- Daftar Menu -->
        <nav class="mt-8 space-y-2">
            <!-- Menu: Buat pesanan -->
            <a href="{{ route('kasir.index') }}"
                class="block px-4 py-3 rounded-xl text-sm font-bold transition-colors {{ request()->routeIs('kasir.index') ? 'bg-[#FF9F38] text-white' : 'text-gray-800 hover:bg-[#FF9F38] hover:text-white' }}">
                Buat pesanan
            </a>

            <!-- Menu: Daftar pesanan -->
            <a href="{{ route('kasir.daftar-pesanan') }}"
                class="block px-4 py-3 rounded-xl text-sm font-bold transition-colors {{ request()->routeIs('kasir.daftar-pesanan*') ? 'bg-[#FF9F38] text-white' : 'text-gray-800 hover:bg-[#FF9F38] hover:text-white' }}">
                Daftar pesanan
            </a>

            <!-- Menu: Daftar menu -->
            <a href="{{ route('kasir.daftar-menu') }}"
                class="block px-4 py-3 rounded-xl text-sm font-bold transition-colors {{ request()->routeIs('kasir.daftar-menu*') ? 'bg-[#FF9F38] text-white' : 'text-gray-800 hover:bg-[#FF9F38] hover:text-white' }}">
                Daftar menu
            </a>

            <!-- Menu: Reset password -->
            <a href="{{ route('kasir.reset-password') }}"
                class="block px-4 py-3 rounded-xl text-sm font-bold transition-colors {{ request()->routeIs('kasir.reset-password*') ? 'bg-[#FF9F38] text-white' : 'text-gray-800 hover:bg-[#FF9F38] hover:text-white' }}">
                Reset password
            </a>
        </nav>
    </div>

    <!-- Bagian Bawah: Tombol Keluar -->
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
                class="w-full py-2.5 text-center text-sm font-bold text-gray-900 bg-white border-2 border-black rounded-xl hover:bg-gray-100 transition-colors cursor-pointer">
            Keluar
        </button>
    </form>
</aside>

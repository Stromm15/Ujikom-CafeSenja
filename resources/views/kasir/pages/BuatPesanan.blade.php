
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir - Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF9EB] font-poppins">

    @include('kasir.components.sidebar')

    <main class="ml-64 min-h-screen p-8">

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">
                Buat Pesanan
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Pilih menu untuk membuat pesanan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Daftar Menu -->
            <section class="xl:col-span-2">

                <!-- Filter Kategori -->
                <div class="mb-5 flex flex-wrap gap-3">

                    <button
                        type="button"
                        class="filter-kategori rounded-xl bg-[#FF9F38] px-5 py-2 text-sm font-semibold text-white border-2 border-black"
                        data-kategori="semua">
                        Semua
                    </button>

                    <button
                        type="button"
                        class="filter-kategori rounded-xl bg-white px-5 py-2 text-sm font-semibold text-black border-2 border-black"
                        data-kategori="minuman">
                        Minuman
                    </button>

                    <button
                        type="button"
                        class="filter-kategori rounded-xl bg-white px-5 py-2 text-sm font-semibold text-black border-2 border-black"
                        data-kategori="makanan">
                        Makanan
                    </button>

                </div>

                <!-- Daftar Menu -->
                <div id="daftarMenu" class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    @forelse ($menus as $menu)

                        <div
                            class="item-menu"
                            data-kategori="{{ strtolower($menu->kategori) }}">

                            @include('kasir.components.kartu-menu', [
                                'menu' => $menu
                            ])

                        </div>

                    @empty

                        <p class="text-gray-500">
                            Belum ada menu tersedia.
                        </p>

                    @endforelse

                </div>

            </section>

            <!-- Keranjang -->
            <section class="lg:sticky lg:top-8 lg:self-start">
                @include('kasir.components.keranjang')
            </section>

        </div>

    </main>

</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu - Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF9EB] font-poppins">

    @include('kasir.components.sidebar')

    <main class="ml-64 min-h-screen px-10 py-8">

        <!-- Judul Halaman -->
        <div class="mb-5">
            <h1 class="text-3xl font-extrabold text-black tracking-tight">Daftar menu</h1>
        </div>

        <!-- Card Tabel -->
        <div class="bg-white border border-gray-800 rounded-2xl px-8 pt-6 pb-20">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-gray-700 text-gray-700 text-lg">
                            <th class="px-4 py-3 font-medium">Menu</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium">Harga</th>
                            <th class="px-4 py-3 font-medium text-center">Ketersediaan</th>
                            <th class="px-4 py-3 font-medium text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-800 text-sm">
                        @forelse ($menus as $menu)
                            <tr class="border-b border-gray-500 hover:bg-[#FFFCF5] transition-colors">
                                <td class="px-4 py-4 font-medium">
                                    {{ $menu->nama }}
                                </td>

                                <td class="px-4 py-4">
                                    {{ $menu->kategori }}
                                </td>

                                <td class="px-4 py-4">
                                    Rp{{ number_format($menu->harga_jual, 0, ',', '.') }}
                                </td>

                                <!-- Kolom Ketersediaan -->
                                <td class="px-4 py-4 text-center">
                                    @if (strtolower($menu->status) === 'tersedia')
                                        <span class="inline-block w-24 py-1 rounded-md text-xs font-medium bg-white border border-green-500 text-green-500">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-block w-24 py-1 rounded-md text-xs font-medium bg-white border border-red-600 text-red-600">
                                            Habis
                                        </span>
                                    @endif
                                </td>

                                <!-- Kolom Status Aktif -->
                                <td class="px-4 py-4 text-center">
                                    @if ($menu->is_aktif)
                                        <span class="inline-block w-24 py-1 rounded-md text-xs font-medium bg-white border border-green-500 text-green-500">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-block w-24 py-1 rounded-md text-xs font-medium bg-white border border-red-600 text-red-600">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-gray-400">
                                    Belum ada menu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>

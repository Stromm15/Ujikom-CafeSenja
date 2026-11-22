
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FFF9EB] font-poppins">

    @include('kasir.components.sidebar')

    <main class="ml-64 min-h-screen p-8">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                Daftar pesanan
            </h1>

            <p class="text-sm text-gray-500">
                Pesanan dari APK pelanggan otomatis muncul di sini
            </p>
        </div>


        <!-- Pencarian -->
        <form action="{{ route('kasir.daftar-pesanan') }}"
            method="GET"
            class="mb-6 max-w-md">

            <label class="mb-2 block text-sm font-semibold">
                Kode Unik
            </label>

            <input
                type="text"
                name="kode"
                value="{{ request('kode') }}"
                placeholder="Masukkan kode pesanan..."
                class="mb-3 w-full rounded-lg border border-gray-400 bg-white px-4 py-3 outline-none">

            <div class="flex gap-2">

                <button
                    type="submit"
                    class="flex-1 rounded-lg border-2 border-black bg-white py-2 font-bold hover:bg-gray-100">
                    Cari
                </button>

                @if (request()->filled('kode'))
                    <a
                        href="{{ route('kasir.daftar-pesanan') }}"
                        class="flex-1 rounded-lg border-2 border-black bg-white py-2 text-center font-bold hover:bg-gray-100">
                        Kembali
                    </a>
                @endif

            </div>
        </form>


        <!-- Tabel Pesanan -->
        <div class="min-h-[470px] overflow-x-auto rounded-xl border border-gray-400 bg-white p-3">

            <table class="w-full min-w-[1050px] text-left text-sm">

                <thead>
                    <tr class="border-b-2 border-gray-700 text-gray-600">
                        <th class="px-3 py-4">No</th>
                        <th class="px-3 py-4">Kode Pesanan</th>
                        <th class="px-3 py-4">Jam</th>
                        <th class="px-3 py-4">Meja</th>
                        <th class="px-3 py-4">Pesanan</th>
                        <th class="px-3 py-4">Sumber</th>
                        <th class="px-3 py-4">Total</th>
                        <th class="px-3 py-4">Status</th>
                        <th class="px-3 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pesanans as $pesanan)

                        <tr class="border-b border-gray-300 align-top hover:bg-orange-50">

                            <!-- No -->
                            <td class="px-3 py-4">
                                {{ $loop->iteration }}
                            </td>

                            <!-- Kode Pesanan -->
                            <td class="px-3 py-4 whitespace-nowrap font-bold text-[#FF9F38]">
                                {{ $pesanan->kode_pesanan }}
                            </td>

                            <!-- Jam -->
                            <td class="px-3 py-4 whitespace-nowrap">
                                {{ $pesanan->created_at->format('H.i') }}
                            </td>

                            <!-- Meja -->
                            <td class="px-3 py-4">
                                {{ $pesanan->nomor_meja }}
                            </td>

                            <!-- Pesanan -->
                            <td class="px-3 py-4">
                                @foreach ($pesanan->details as $detail)
                                    <div class="mb-1 whitespace-nowrap">
                                        {{ $detail->menu->nama ?? 'Menu dihapus' }}
                                        x{{ $detail->jumlah }}
                                    </div>
                                @endforeach
                            </td>

                            <!-- Sumber -->
                            <td class="px-4 py-4">
                                @if ($pesanan->pelanggan_id)
                                    <div class="flex flex-col gap-1">
                                        <span class="font-medium">APK</span>
                                        <span class="text-gray-500 text-xs">
                                            {{ $pesanan->pelanggan?->no_hp ?? '-' }}
                                        </span>
                                    </div>
                                @else
                                    <span class="font-medium">Kasir</span>
                                @endif
                            </td>

                            <!-- Total -->
                            <td class="px-3 py-4 whitespace-nowrap">
                                Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                            </td>

                            <!-- Status -->
                            <td class="px-3 py-4">
                                @if ($pesanan->status === 'Baru')
                                    <span class="rounded border border-sky-400 px-3 py-2 text-sky-500">
                                        Baru
                                    </span>

                                @elseif ($pesanan->status === 'Diproses')
                                    <span class="rounded border border-[#FF9F38] px-3 py-2 text-[#FF9F38]">
                                        Diproses
                                    </span>

                                @elseif ($pesanan->status === 'Selesai')
                                    <span class="rounded border border-green-400 px-3 py-2 text-green-500">
                                        Selesai
                                    </span>

                                @else
                                    <span class="rounded border border-red-400 px-3 py-2 text-red-500">
                                        Batal
                                    </span>
                                @endif
                            </td>


                            <!-- Aksi -->
                            <td class="px-3 py-4">
                                <div class="flex flex-wrap gap-2">

                                    <!-- Tombol Struk -->
                                    <button
                                        type="button"
                                        onclick="document.getElementById('struk-{{ $pesanan->id }}').showModal()"
                                        class="rounded-lg border border-black bg-white px-3 py-2 hover:bg-gray-100">
                                        Struk
                                    </button>

                                    @if ($pesanan->status === 'Baru')

                                        <!-- Proses -->
                                        <form
                                            action="{{ route('kasir.pesanan.status', $pesanan->id) }}"
                                            method="POST"
                                            class="form-status"
                                            data-title="Proses pesanan?"
                                            data-text="Pesanan akan diubah menjadi Diproses.">

                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="aksi" value="proses">

                                            <button type="submit"
                                                class="rounded-lg bg-[#FF9F38] px-3 py-2 text-white hover:bg-orange-500">
                                                Proses
                                            </button>
                                        </form>

                                        <!-- Batalkan -->
                                        <form
                                            action="{{ route('kasir.pesanan.status', $pesanan->id) }}"
                                            method="POST"
                                            class="form-status"
                                            data-title="Batalkan pesanan?"
                                            data-text="Stok bahan baku akan dikembalikan.">

                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="aksi" value="batal">

                                            <button type="submit"
                                                class="rounded-lg bg-red-400 px-3 py-2 text-white hover:bg-red-500">
                                                Batalkan
                                            </button>
                                        </form>

                                    @elseif ($pesanan->status === 'Diproses')

                                        <!-- Selesaikan -->
                                        <form
                                            action="{{ route('kasir.pesanan.status', $pesanan->id) }}"
                                            method="POST"
                                            class="form-status"
                                            data-title="Selesaikan pesanan?"
                                            data-text="Pesanan akan ditandai sebagai Selesai.">

                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="aksi" value="selesai">

                                            <button type="submit"
                                                class="rounded-lg bg-[#FF9F38] px-3 py-2 text-white hover:bg-orange-500">
                                                Selesaikan
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                        <!-- Popup Struk -->
                        <dialog
                            id="struk-{{ $pesanan->id }}"
                            class="m-auto w-[90%] max-w-[420px] rounded-2xl p-0 backdrop:bg-black/50">

                            <div class="p-6 font-poppins">

                                <!-- Header Struk -->
                                <div class="mb-6 text-center">
                                    <h2 class="text-3xl font-extrabold text-gray-900">
                                        Kopi <span class="text-[#FF9F38]">Senja</span>
                                    </h2>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Struk Pesanan
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-[#FF9F38]">
                                        {{ $pesanan->kode_pesanan }}
                                    </p>
                                </div>

                                <!-- Informasi Pesanan -->
                                <div class="space-y-2 text-sm">

                                    <div class="flex justify-between">
                                        <span>Meja</span>
                                        <span>{{ $pesanan->nomor_meja }}</span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span>Sumber</span>
                                        <span>
                                            {{ $pesanan->pelanggan_id ? 'APK' : 'Kasir' }}
                                        </span>
                                    </div>

                                    @if ($pesanan->pelanggan_id)
                                        <div class="flex justify-between">
                                            <span>Pelanggan</span>
                                            <span class="font-semibold">{{ $pesanan->pelanggan?->nama ?? '-' }}</span>
                                        </div>
                                    @endif

                                    <div class="flex justify-between">
                                        <span>Metode bayar</span>
                                        <span>{{ $pesanan->metode_bayar }}</span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span>Waktu</span>
                                        <span>{{ $pesanan->created_at->format('d/m/Y H.i') }}</span>
                                    </div>

                                </div>

                                <hr class="my-4 border-gray-400">

                                <!-- Rincian Menu -->
                                <div class="space-y-3 text-sm">

                                    @foreach ($pesanan->details as $detail)

                                        <div class="flex justify-between gap-3">
                                            <span>
                                                {{ $detail->menu->nama ?? 'Menu dihapus' }}
                                                x{{ $detail->jumlah }}
                                            </span>

                                            <span class="whitespace-nowrap">
                                                Rp{{ number_format($detail->harga_satuan * $detail->jumlah, 0, ',', '.') }}
                                            </span>
                                        </div>

                                    @endforeach

                                </div>

                                <hr class="my-4 border-gray-400">

                                <!-- Pembayaran -->
                                <div class="space-y-2 text-sm">

                                    <div class="flex justify-between">
                                        <span>Subtotal</span>
                                        <span>
                                            Rp{{ number_format($pesanan->subtotal, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span>Service 5%</span>
                                        <span>
                                            Rp{{ number_format($pesanan->service_charge, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span>Pajak 10%</span>
                                        <span>
                                            Rp{{ number_format($pesanan->pajak, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between border-t border-gray-300 pt-3 text-base font-extrabold">
                                        <span>Total</span>
                                        <span>
                                            Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                                        </span>
                                    </div>

                                </div>

                                <!-- Tombol Tutup -->
                                <div class="mt-8 text-center">
                                    <form method="dialog">
                                        <button
                                            class="min-w-28 rounded-lg border border-black px-6 py-2 font-semibold hover:bg-gray-100">
                                            Tutup
                                        </button>
                                    </form>
                                </div>

                            </div>

                        </dialog>

                    @empty

                        <tr>
                            <td colspan="9" class="py-16 text-center text-gray-500">
                                Belum ada pesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

</body>
</html>

<div class="h-fit rounded-2xl border-2 border-black bg-white p-5 shadow-sm">

    <h2 class="mb-5 text-xl font-bold text-gray-800">
        Ringkasan Pesanan
    </h2>

    <!-- Nomor Meja -->
    <div class="mb-5">
        <label class="mb-2 block text-sm font-semibold text-gray-700">
            Nomor Meja
        </label>

        <select id="nomorMeja"
            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm">
            <option value="">Pilih meja...</option>

            @for ($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}">Meja {{ $i }}</option>
            @endfor
        </select>
    </div>

    <!-- Metode Pembayaran -->
    <div class="mb-5">
        <label class="mb-2 block text-sm font-semibold text-gray-700">
            Metode Pembayaran
        </label>

        <select id="metodeBayar"
            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm">
            <option value="">Pilih metode...</option>
            <option value="Tunai">Tunai</option>
            <option value="QRIS">QRIS</option>
        </select>
    </div>

    <!-- Daftar Keranjang -->
    <div class="mb-5">
        <h3 class="mb-3 text-sm font-bold text-gray-700">
            Daftar Pesanan
        </h3>

        <div id="daftarKeranjang">
            <p class="rounded-xl bg-gray-50 py-8 text-center text-sm text-gray-400">
                Belum ada menu dipilih.
            </p>
        </div>
    </div>

    <hr class="my-5">

    <!-- Rincian Harga -->
    <div class="space-y-3 text-sm">

        <div class="flex justify-between">
            <span class="text-gray-500">Subtotal</span>
            <span id="subtotal">Rp 0</span>
        </div>

        <div class="flex justify-between">
            <span class="text-gray-500">Service 5%</span>
            <span id="service">Rp 0</span>
        </div>

        <div class="flex justify-between">
            <span class="text-gray-500">Pajak 10%</span>
            <span id="pajak">Rp 0</span>
        </div>

        <hr>

        <div class="flex justify-between text-lg font-bold">
            <span>Total</span>
            <span id="total" class="text-[#FF9F38]">Rp 0</span>
        </div>

    </div>

    <button id="buatPesanan"
        data-url="{{ route('kasir.store') }}"
        class="mt-6 w-full rounded-xl bg-[#FF9F38] py-3 font-bold hover:bg-[#ec9333] transition border-2 border-black">
        Buat Pesanan
    </button>

</div>

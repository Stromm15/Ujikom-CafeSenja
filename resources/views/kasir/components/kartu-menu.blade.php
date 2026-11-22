@props(['menu'])

@php
    $bisaDipesan = strtolower($menu->status) !== 'habis'
        && $menu->reseps->isNotEmpty()
        && $menu->reseps->every(fn ($resep) => $resep->bahan
            && $resep->bahan->stock >= $resep->takaran);

    $alasanTidakBisa = $menu->reseps->isEmpty()
        ? 'Belum memiliki resep'
        : 'Habis';
@endphp

<div class="w-full max-w-62.5 rounded-2xl border-2 border-black p-3.5 shadow-sm flex flex-col justify-between {{ $bisaDipesan ? 'bg-white' : 'bg-gray-200 opacity-70' }}">

    <div>
        <h2 class="font-extrabold text-gray-800 text-lg leading-tight">
            {{ $menu->nama }}
        </h2>

        <p class="mt-1 text-xs text-gray-400">
            {{ $menu->kategori }}
        </p>

        <p class="mt-2.5 font-bold text-xl text-black">
            Rp {{ number_format($menu->harga_jual, 0, ',', '.') }}
        </p>
    </div>

    <div class="mt-3">
        @if (! $bisaDipesan)
            <span class="block w-full cursor-not-allowed text-center rounded-lg bg-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-600">
                {{ $alasanTidakBisa }}
            </span>
        @else
            <button
                type="button"
                class="tambah-menu w-full border-2 border-black text-black rounded-lg bg-[#FF9F38] px-3 py-2 text-sm font-semibold hover:bg-[#ec9333] transition"
                data-id="{{ $menu->id }}"
                data-nama="{{ $menu->nama }}"
                data-harga="{{ $menu->harga_jual }}"
            >
                + Tambah ke keranjang
            </button>
        @endif
    </div>

</div>

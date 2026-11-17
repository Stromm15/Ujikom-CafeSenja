
import Swal from 'sweetalert2';


// ==========================================
// 1. KERANJANG PESANAN
// ==========================================

const daftarKeranjang = document.getElementById('daftarKeranjang');

if (daftarKeranjang) {

    let keranjang = [];

    // Format Rupiah
    function rupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    // Menampilkan isi keranjang
    function tampilkanKeranjang() {

        if (keranjang.length === 0) {
            daftarKeranjang.innerHTML = `
                <p class="rounded-xl bg-gray-50 py-8 text-center text-sm text-gray-400">
                    Belum ada menu dipilih.
                </p>
            `;
        } else {
            daftarKeranjang.innerHTML = keranjang.map(item => `
                <div class="mb-3 flex items-center justify-between gap-3 border-b border-gray-100 pb-3">
                    <div>
                        <p class="font-semibold text-gray-800">${item.nama}</p>
                        <p class="text-sm text-gray-500">
                            ${rupiah(item.harga)} x ${item.jumlah}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" data-aksi="kurang" data-id="${item.id}"
                            class="rounded-lg bg-gray-100 px-2 py-1">-</button>

                        <span>${item.jumlah}</span>

                        <button type="button" data-aksi="tambah" data-id="${item.id}"
                            class="rounded-lg bg-gray-100 px-2 py-1">+</button>
                    </div>
                </div>
            `).join('');
        }

        hitungTotal();
    }

    // Menambahkan menu ke keranjang
    document.addEventListener('click', function (event) {

        const tombol = event.target.closest('.tambah-menu');

        if (!tombol) return;

        const id = tombol.dataset.id;
        const menu = keranjang.find(item => item.id === id);

        if (menu) {
            menu.jumlah++;
        } else {
            keranjang.push({
                id: id,
                nama: tombol.dataset.nama,
                harga: Number(tombol.dataset.harga),
                jumlah: 1
            });
        }

        tampilkanKeranjang();
    });

    // Menambah atau mengurangi jumlah menu
    daftarKeranjang.addEventListener('click', function (event) {

        const tombol = event.target.closest('button[data-aksi]');

        if (!tombol) return;

        const id = tombol.dataset.id;
        const menu = keranjang.find(item => item.id === id);

        if (!menu) return;

        if (tombol.dataset.aksi === 'tambah') {
            menu.jumlah++;
        }

        if (tombol.dataset.aksi === 'kurang') {
            menu.jumlah--;

            if (menu.jumlah <= 0) {
                keranjang = keranjang.filter(item => item.id !== id);
            }
        }

        tampilkanKeranjang();
    });

    // Menghitung subtotal dan total
    function hitungTotal() {

        const subtotal = keranjang.reduce(
            (total, item) => total + (item.harga * item.jumlah), 0
        );

        const service = subtotal * 0.05;
        const pajak = (subtotal + service) * 0.10;
        const total = subtotal + service + pajak;

        document.getElementById('subtotal').textContent = rupiah(subtotal);
        document.getElementById('service').textContent = rupiah(service);
        document.getElementById('pajak').textContent = rupiah(pajak);
        document.getElementById('total').textContent = rupiah(total);
    }


    // ==========================================
    // 2. MEMBUAT PESANAN
    // ==========================================

    const tombolPesanan = document.getElementById('buatPesanan');

    tombolPesanan.addEventListener('click', async function () {

        const nomorMeja = document.getElementById('nomorMeja').value;
        const metodeBayar = document.getElementById('metodeBayar').value;

        // Validasi keranjang
        if (keranjang.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Keranjang Kosong!',
                text: 'Pilih menu terlebih dahulu.'
            });
            return;
        }

        // Validasi nomor meja
        if (nomorMeja === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Nomor Meja Belum Dipilih',
                text: 'Silakan pilih nomor meja terlebih dahulu.'
            });
            return;
        }

        // Validasi pembayaran
        if (metodeBayar === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Pembayaran Belum Dipilih',
                text: 'Silakan pilih metode pembayaran.'
            });
            return;
        }

        // Data yang dikirim ke Laravel
        const dataPesanan = {
            nomor_meja: nomorMeja,
            metode_bayar: metodeBayar,
            items: keranjang.map(item => ({
                menu_id: item.id,
                jumlah: item.jumlah
            }))
        };

        // Konfirmasi pesanan
        const konfirmasi = await Swal.fire({
            title: 'Buat Pesanan?',
            text: 'Pastikan menu dan pembayaran sudah benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Buat Pesanan',
            cancelButtonText: 'Periksa Lagi',
            confirmButtonColor: '#FF9F38',
            cancelButtonColor: '#6b7280'
        });

        if (!konfirmasi.isConfirmed) return;

        try {

            tombolPesanan.disabled = true;

            Swal.fire({
                title: 'Menyimpan Pesanan...',
                text: 'Mohon tunggu sebentar.',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const response = await fetch(tombolPesanan.dataset.url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(dataPesanan)
            });

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(hasil.message || 'Pesanan gagal disimpan.');
            }

            // Kosongkan keranjang setelah berhasil
            keranjang = [];
            tampilkanKeranjang();

            document.getElementById('nomorMeja').value = '';
            document.getElementById('metodeBayar').value = '';

            await Swal.fire({
                icon: 'success',
                title: 'Pesanan Berhasil!',
                text: 'Pesanan berhasil disimpan.',
                confirmButtonText: 'Selesai',
                confirmButtonColor: '#FF9F38'
            });

        } catch (error) {

            Swal.fire({
                icon: 'error',
                title: 'Gagal Membuat Pesanan',
                text: error.message
            });

        } finally {
            tombolPesanan.disabled = false;
        }

    });

}


// ==========================================
// 3. FILTER KATEGORI MENU
// ==========================================

const tombolKategori = document.querySelectorAll('.filter-kategori');
const daftarMenu = document.querySelectorAll('.item-menu');

tombolKategori.forEach(tombol => {

    tombol.addEventListener('click', function () {

        const kategori = this.dataset.kategori;

        // Tampilkan menu sesuai kategori
        daftarMenu.forEach(menu => {

            const kategoriMenu = menu.dataset.kategori;

            if (kategori === 'semua' || kategoriMenu === kategori) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }

        });

        // Ubah tampilan tombol aktif
        tombolKategori.forEach(btn => {
            btn.classList.remove('bg-[#FF9F38]', 'text-white');
            btn.classList.add('bg-white', 'text-black');
        });

        this.classList.remove('bg-white', 'text-black');
        this.classList.add('bg-[#FF9F38]', 'text-white');

    });

});


// ==========================================
// 4. KONFIRMASI STATUS PESANAN
// ==========================================

document.querySelectorAll('.form-status').forEach(form => {

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        const konfirmasi = await Swal.fire({
            title: this.dataset.title,
            text: this.dataset.text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Kembali',
            confirmButtonColor: '#FF9F38',
            cancelButtonColor: '#6b7280'
        });

        if (konfirmasi.isConfirmed) {
            this.submit();
        }

    });

});

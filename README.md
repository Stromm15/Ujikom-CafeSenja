# Sistem Kedai Kopi Senja

## 1. Ringkasan

Kedai Kopi Senja adalah sistem manajemen kafe berbasis web dan aplikasi Android untuk Manajer, Kasir, dan Pelanggan.

Manajer mengelola menu, resep, bahan baku, stok masuk, batas minimum stok, serta laporan penjualan, bahan menipis, HPP, dan margin. Kasir membuat pesanan, mengubah status pesanan, membatalkan pesanan yang masih Baru, melihat daftar menu, dan mereset password pelanggan. Pelanggan menggunakan APK untuk mendaftar, login, mengganti password, memilih meja, membuat pesanan, memantau status, dan membuka struk pesanan miliknya.

## 2. Teknologi

### Server dan tampilan web

- PHP 8.3
- Laravel 13
- Filament 5
- Blade dan CSS/Vite
- MySQL/MariaDB
- Laravel HTTP Client untuk integrasi Supplier

### APK pelanggan

- Ionic React
- React 19
- TypeScript
- Vite
- Capacitor untuk Android

Laravel dan Filament dipilih untuk pengelolaan data Manajer dan tampilan Kasir. Ionic React digunakan untuk APK karena dapat dijalankan pada Android dan berkomunikasi dengan server melalui API.

## 3. Cara Menjalankan Server

Perangkat yang digunakan adalah Windows dengan Laragon.

```powershell
cd C:\laragon\www\cafesenja
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Buat database MySQL/MariaDB, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafesenja
DB_USERNAME=root
DB_PASSWORD=

SUPPLIER_URL=https://alamat-layanan-supplier
SUPPLIER_API_KEY=isi_api_key_supplier
```

Sesuaikan nama konfigurasi Supplier dengan `config/services.php` apabila perlu.

Jalankan migrasi dan seeder:

```powershell
php artisan migrate
php artisan db:seed
npm run build
php artisan serve --host=0.0.0.0 --port=8000
```

### Impor CSV

Data awal tersedia pada folder `data_awal/`:

- `data_awal/bahan.csv` — data bahan baku.
- `data_awal/menu.csv` — data menu.
- `data_awal/resep.csv` — data resep dan takaran bahan.

Impor CSV dilakukan dari panel Manajer:

1. Buka **Kelola Bahan Baku** untuk mengimpor bahan.
2. Buka **Kelola Menu** untuk mengimpor menu.
3. Buka **Kelola Resep** untuk mengimpor resep.

Lokasi layanan impor:

- `app/Services/ImportBahanBakuService.php`
- `app/Services/ImportMenuService.php`
- `app/Services/ImportResepService.php`

## 4. Cara Memasang APK

### Build APK untuk HP fisik

APK pelanggan harus memanggil alamat IPv4 laptop pada jaringan Wi-Fi, bukan `localhost`, `127.0.0.1`, atau alamat emulator. Pastikan laptop dan HP terhubung ke jaringan Wi-Fi yang sama. Cari IPv4 laptop melalui Command Prompt atau PowerShell dengan perintah:

```powershell
ipconfig
```

Catat alamat pada bagian `IPv4 Address` untuk koneksi Wi-Fi aktif, misalnya `192.168.1.6`. Buka berkas alamat API proyek:

```text
mobile/src/config/api.ts
```

Ubah nilai `API_URL` agar memakai IPv4 laptop:

```ts
export const API_URL = 'http://192.168.1.6:8000/api';
```

Selanjutnya, buka terminal pada folder proyek utama dan jalankan:

```powershell
cd C:\laragon\www\cafesenja\mobile
npm install
npm run build
npx cap sync android
npx cap open android
```

Tunggu proses Gradle Sync selesai di Android Studio, lalu pilih **Build > Build Bundle(s) / APK(s) > Build APK(s)**. APK debug yang dihasilkan ada pada:

```text
mobile/android/app/build/outputs/apk/debug/app-debug.apk
```

Untuk menyimpan salinan hasil build agar mudah ditemukan, buat folder `apk` dan salin APK dari folder `mobile`:

```powershell
cd C:\laragon\www\cafesenja
New-Item -ItemType Directory -Force apk
Copy-Item .\mobile\android\app\build\outputs\apk\debug\app-debug.apk .\apk\kopi-senja-debug.apk
```

### Instal dan jalankan

Pindahkan `apk/kopi-senja-debug.apk` ke HP Android, buka file tersebut, lalu izinkan pemasangan aplikasi dari sumber yang dipakai bila Android memintanya. Jalankan MySQL/MariaDB dan server Laravel dari folder proyek:

```powershell
cd C:\laragon\www\cafesenja
php artisan serve --host=0.0.0.0 --port=8000
```

Pastikan server dapat diakses dari jaringan lokal. Jika Windows Firewall memblokir, tambahkan izin untuk port `8000` pada jaringan privat/trusted. Uji dari browser HP dengan membuka:

```text
http://192.168.1.6:8000/up
```

Ganti `192.168.1.6` dengan IPv4 laptop yang sebenarnya. Browser HP harus menampilkan halaman status Laravel sebelum APK dicoba.

### Pembaruan alamat server

APK menyimpan alamat server pada saat proses build. Jika IPv4 laptop berubah, ubah kembali nilai `API_URL` di `mobile/src/config/api.ts`, lalu jalankan ulang:

```powershell
cd C:\laragon\www\cafesenja\mobile
npm run build
npx cap sync android
```

Bangun APK baru di Android Studio dan pasang ulang pada HP. Konfigurasi HTTP/cleartext ini digunakan untuk pengujian lokal. Pada deployment produksi, gunakan HTTPS dan hapus penggunaan HTTP yang tidak aman.

### Alat bantu

GitHub Copilot, ChatGPT, dan Gemini digunakan sebagai asisten untuk membantu membuat APK, debugging, penentuan solusi teknis, dan penyusunan dokumentasi. Semua saran diperiksa, disesuaikan dengan struktur proyek, dan diuji melalui build serta pengujian aplikasi yang tersedia.

## 5. Akun Uji

| Peran | Nomor HP | Password | Keterangan |
|---|---|---|---|
| Manajer | 0899007711 | 12345678 | Login melalui panel web Manager |
| Kasir | 0800007711 | 12345678 | Login melalui halaman web Kasir |
| Pelanggan | Daftar melalui APK | Minimal 8 karakter | Nomor HP unik dan minimal 10 digit |

Seeder juga membuat pelanggan Ezar dengan nomor `08993754765` dan password `12345678`. Untuk demo, sebaiknya pelanggan baru dibuat melalui APK karena nomor demo kurang dari 10 digit.

## 6. Letak Berkas Penting

- Migrasi: `database/migrations/`
- Seeder: `database/seeders/DatabaseSeeder.php`
- Panel Manajer: `app/Filament/`
- Route Kasir: `routes/web.php`
- Controller Kasir: `app/Http/Controllers/Kasir/`
- Controller API pelanggan: `app/Http/Controllers/Api/MobileApiController.php`
- Route API: `routes/api.php`
- APK: `mobile/`
- HPP dan margin: `app/Filament/Clusters/Laporan/Resources/HppMargins/Tables/HppMarginsTable.php`
- Integrasi Supplier: `app/Services/HargaService.php`
- Impor bahan/menu/resep: `app/Services/ImportBahanBakuService.php`, `app/Services/ImportMenuService.php`, `app/Services/ImportResepService.php`
- ERD dan UML: `docs/`
- Data awal(CSV): `data_awal/`

Jalankan ulang seeder:

```powershell
php artisan db:seed
```

## 7. Keputusan dan Aturan yang Ditentukan

### Nomor HP pelanggan

- Hanya angka, minimal 10 digit, maksimal 15 digit.
- Nomor HP tidak boleh dipakai lebih dari satu akun.

### Password pelanggan

- Pendaftaran memakai password minimal 8 karakter.
- Login menggunakan nomor HP dan password.
- Password sementara hasil reset Kasir wajib diganti saat login berikutnya.

### Meja dan pembayaran

- Nomor meja hanya 1 sampai 10.
- Metode pembayaran hanya `Tunai` atau `QRIS`.
- Sistem hanya mencatat metode pembayaran, sedangkan penerimaan uang dilakukan di luar sistem.

### Perhitungan pesanan

- Subtotal = Σ(harga satuan menu × jumlah porsi).
- Service charge = 5% dari subtotal.
- Pajak = 10% dari subtotal + service charge.
- Total = subtotal + service charge + pajak.

Nilai subtotal, service charge, pajak, dan total disimpan saat pesanan dibuat sehingga struk lama tidak berubah ketika harga menu diperbarui.

### HPP dan margin

- HPP = Σ(takaran resep × harga bahan per satuan dasar).
- Margin = harga jual menu − HPP.

### Stok dan menu

- Stok berkurang saat pesanan dibuat sesuai gabungan kebutuhan seluruh item.
- Pesanan ditolak jika bahan gabungan tidak mencukupi.
- Menu tanpa resep atau menu nonaktif tidak dapat dipesan.
- Menu otomatis Habis jika takaran satu porsi tidak tersedia.
- Pembatalan hanya saat status Baru dan hanya oleh Kasir.
- Stok dikembalikan ketika pesanan dibatalkan saat status Baru.
- Setelah Diproses, pesanan tidak dapat dibatalkan.
- Status hanya boleh berubah Baru → Diproses → Selesai.

### Batas minimum

Batas minimum awal setiap bahan hasil impor adalah 0. Bahan menipis jika stoknya kurang dari atau sama dengan batas minimum.

### Penanganan data awal CSV

- Header dan nama dibersihkan dari spasi serta BOM pada awal berkas.
- Satuan `kg` dikonversi ke `g` dengan pengali 1.000.
- Satuan `liter` dikonversi ke `ml` dengan pengali 1.000.
- Satuan `pcs` tetap `pcs`.
- Harga dibagi pengali konversi sehingga tersimpan sebagai harga per satuan dasar.
- Nama bahan dan kode diperiksa agar data ganda tidak masuk.
- Nama bahan salah ketik diresep dicocokkan
- Baris data tidak valid, duplikat, atau tidak lengkap dilewati.
- Nama bahan pada resep dicocokkan dengan bahan berdasarkan nama yang dinormalisasi dan satuan yang sama.
- Bahan yang tidak terdaftar pada CSV bahan tidak diimpor ke resep.

### Supplier

Supplier dipanggil dengan API key pada header `X-API-Key`. Harga lama tetap dipakai jika layanan Supplier gagal diakses. Tanggal pembaruan terakhir disimpan pada data bahan.

## 8. Lembar Self-Check

| No | Butir Penerimaan | Klaim | Langkah Uji Singkat |
|---|---|---|---|
| 1 | Kelola bahan, nama tidak ganda, menu aktif/nonaktif, resep multi-bahan dan takaran | Ya | Login Manajer; buat/edit bahan, menu, dan resep; aktifkan/nonaktifkan menu. |
| 2 | Stok masuk, batas minimum, dan daftar bahan menipis | Ya | Buat stok masuk; ubah batas minimum; buka laporan bahan menipis. |
| 3 | Pesanan beberapa item; stok berkurang sesuai resep × jumlah; menu tanpa resep/nonaktif ditolak | Ya | Buat pesanan dua item; bandingkan stok; coba menu tanpa resep dan menu nonaktif. |
| 4 | Pesanan ditolak bila gabungan kebutuhan bahan tidak cukup | Ya | Buat pesanan yang memakai bahan sama pada beberapa item dengan jumlah melebihi stok gabungan. |
| 5 | Menu otomatis berstatus Habis | Ya | Kurangi stok sampai satu porsi tidak tersedia; cek status dan coba pesan menu. |
| 6 | Status berjenjang; loncat ditolak; batal hanya saat Baru oleh Kasir; stok kembali | Ya | Uji Baru → Diproses → Selesai dan loncatan status; batalkan pesanan Baru. |
| 7 | Struk service 5%, pajak 10%, total; struk lama tidak berubah | Ya | Buat pesanan; cek rincian struk; ubah harga menu; buka struk lama. |
| 8 | HPP dan margin per menu | Ya | Buka menu HPP & Margin; bandingkan perhitungan dengan rumus resep. |
| 9 | Laporan dan hak akses peran; Kasir tidak melihat HPP/resep/laporan; Manajer tidak mengubah pesanan | Ya | Login setiap peran; coba halaman lewat alamat langsung. |
| 10 | Impor CSV; satuan dinormalisasi; typo dicocokkan; bahan tidak dikenal dilewati; batas awal 0 | Sebagian | Import CSV; cek satuan, bahan, resep, dan laporan baris dilewati. |
| 11 | Integrasi Supplier API key, fallback harga lama dan tanggal | Sebagian | Uji API berhasil dan API gagal; cek harga lama tetap dipakai. |
| 12 | Akun pelanggan APK lengkap | Ya | Daftar; login; ganti password; reset oleh Kasir; login dengan password sementara. |
| 13 | Pelanggan APK memesan dengan nomor meja dan aturan stok; satu pesanan Baru | Ya | Buat pesanan APK; coba pesanan kedua saat pesanan Baru masih ada; bandingkan stok. |
| 14 | Pelanggan hanya melihat status dan struk miliknya sendiri | Ya | Login dua akun pelanggan; cek riwayat dan struk masing-masing. |

### Fitur Opsional

Belum ada klaim fitur opsional O1 sampai O5 pada dokumentasi ini.

## 9. Belum Selesai / Keterbatasan

- APK saat ini memakai token yang disimpan pada kolom `remember_token`. Integrasi autentikasi Laravel Sanctum belum dipastikan digunakan.
- Pembatasan akses untuk semua halaman web masih perlu dicoba lewat alamat langsung, terutama untuk memastikan Manajer dan Pelanggan tidak bisa membuka halaman Kasir.

## 10. Referensi dan Bantuan Alat

- Dokumentasi Laravel dan Filament.
- Dokumentasi Ionic React, React, TypeScript, Vite, dan Capacitor.
- ChatGPT,GitHub Copilot,Gemini digunakan untuk membantu membuat APK pelanggan, logika JavaScript/TypeScript, rumus perhitungan HPP dan margin, integrasi API, debugging, penentuan solusi teknis, penyesuaian style UI, dan sistem Import data CSV.
- Hasil bantuan AI diperiksa dan disesuaikan dengan kebutuhan aplikasi serta aturan Kedai Kopi Senja.

## 11. Perintah Pengujian

```powershell
php artisan test
npm --prefix mobile run test:unit
npm --prefix mobile run build
```

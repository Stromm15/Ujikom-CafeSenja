<?php

namespace App\Services;

use App\Models\Menu;
use RuntimeException;
use Throwable;

class ImportMenuService
{
    public function import(string $path): array
    {
        $file = fopen($path, 'r');

        if (!$file) {
            throw new RuntimeException('File CSV tidak dapat dibuka.');
        }

        $hasil = [
            'berhasil' => 0,
            'diperbarui' => 0,
            'dilewati' => 0,
            'errors' => [],
        ];

        try {
            $header = fgetcsv($file, 0, ',', '"', '');

            if (!$header) {
                throw new RuntimeException('File CSV kosong.');
            }

            // Menghapus BOM jika CSV berasal dari Excel
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

            $header = array_map('trim', $header);

            $kolomWajib = ['kode', 'nama_menu', 'kategori', 'harga_jual'];

            foreach ($kolomWajib as $kolom) {
                if (!in_array($kolom, $header)) {
                    throw new RuntimeException(
                        "Kolom {$kolom} tidak ditemukan di CSV."
                    );
                }
            }

            $index = array_flip($header);
            $baris = 1;
            $kodeTerpakai = [];

            while (($data = fgetcsv($file, 0, ',', '"', '')) !== false) {
                $baris++;

                // Lewati baris kosong
                if (count(array_filter($data, fn ($value) => trim((string) $value) !== '')) === 0) {
                    continue;
                }

                try {
                    $kode = trim($data[$index['kode']] ?? '');
                    $nama = trim($data[$index['nama_menu']] ?? '');
                    $kategori = strtolower(trim($data[$index['kategori']] ?? ''));
                    $harga = trim($data[$index['harga_jual']] ?? '');

                    // Validasi data
                    if (!$kode || !$nama || !$kategori || $harga === '') {
                        throw new RuntimeException('Ada data yang masih kosong.');
                    }

                    if (!is_numeric($harga) || $harga < 0) {
                        throw new RuntimeException('Harga jual harus berupa angka positif.');
                    }

                    if (!in_array($kategori, ['makanan', 'minuman'])) {
                        throw new RuntimeException('Kategori harus makanan atau minuman.');
                    }

                    // Cegah kode duplikat dalam satu file CSV
                    if (in_array($kode, $kodeTerpakai)) {
                        throw new RuntimeException("Kode {$kode} duplikat di CSV.");
                    }

                    $kodeTerpakai[] = $kode;

                    $menu = Menu::where('kode', $kode)->first();

                    if ($menu) {
                        // Perbarui data tanpa mengubah status dan is_aktif
                        $menu->update([
                            'nama' => $nama,
                            'kategori' => $kategori,
                            'harga_jual' => $harga,
                        ]);

                        $hasil['diperbarui']++;
                    } else {
                        // Buat menu baru
                        Menu::create([
                            'kode' => $kode,
                            'nama' => $nama,
                            'kategori' => $kategori,
                            'harga_jual' => $harga,
                            'status' => 'tersedia',
                            'is_aktif' => true,
                        ]);

                        $hasil['berhasil']++;
                    }
                } catch (Throwable $e) {
                    $hasil['dilewati']++;

                    $hasil['errors'][] = [
                        'baris' => $baris,
                        'pesan' => $e->getMessage(),
                    ];
                }
            }
        } finally {
            fclose($file);
        }

        return $hasil;
    }
}

<?php

namespace App\Services;

use App\Models\BahanBaku;

class ImportBahanBakuService
{
    public function import(string $path): array
    {
        $file = fopen($path, 'r');

        if (!$file) {
            throw new \Exception('File CSV tidak bisa dibaca.');
        }

        // Membaca header CSV
        $header = fgetcsv($file);

        if (!$header) {
            fclose($file);
            throw new \Exception('File CSV kosong.');
        }

        // Menghilangkan BOM jika ada
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

        $header = array_map('trim', $header);

        $kolomWajib = [
            'kode',
            'nama_bahan',
            'stok_awal',
            'satuan',
            'harga_per_satuan',
        ];

        if (array_diff($kolomWajib, $header)) {
            fclose($file);
            throw new \Exception('Format kolom CSV tidak sesuai.');
        }

        $berhasil = 0;
        $dilewati = 0;
        $laporan = []; 
        $kodeDitemukan = [];

        $nomorBaris = 1;

        while (($data = fgetcsv($file)) !== false) {
            $nomorBaris++;

            if (count($data) !== count($header)) {
                $dilewati++;
                $laporan[] = "Baris $nomorBaris: Jumlah kolom tidak sesuai.";
                continue;
            }

            $item = array_combine($header, array_map('trim', $data));

            $kode = $item['kode'];
            $nama = $item['nama_bahan'];
            $stok = $item['stok_awal'];
            $satuan = strtolower($item['satuan']);
            $harga = $item['harga_per_satuan'];

            // Memeriksa data wajib
            if (
                $kode === '' ||
                $nama === '' ||
                !is_numeric($stok) ||
                !is_numeric($harga) ||
                $stok < 0 ||
                $harga < 0
            ) {
                $dilewati++;
                $laporan[] = "Baris $nomorBaris: Data tidak valid.";
                continue;
            }

            // Memeriksa satuan
            if (!in_array($satuan, ['kg', 'liter', 'g', 'ml', 'pcs'])) {
                $dilewati++;
                $laporan[] = "Baris $nomorBaris: Satuan tidak dikenali.";
                continue;
            }

            // Memeriksa kode ganda dalam CSV
            if (in_array($kode, $kodeDitemukan)) {
                $dilewati++;
                $laporan[] = "Baris $nomorBaris: Kode $kode duplikat.";
                continue;
            }

            $kodeDitemukan[] = $kode;

            // Konversi ke satuan dasar
            $pengali = match ($satuan) {
                'kg', 'liter' => 1000,
                default => 1,
            };

            $satuanDasar = match ($satuan) {
                'kg', 'g' => 'g',
                'liter', 'ml' => 'ml',
                'pcs' => 'pcs',
            };

            $stokAkhir = $stok * $pengali;
            $hargaDasar = $harga / $pengali;

            // Cari bahan berdasarkan kode
            $bahan = BahanBaku::where('kode', $kode)->first();

            if ($bahan) {
                // Update nama dan harga, stok lama tetap dipertahankan
                $bahan->update([
                    'nama' => $nama,
                    'satuan' => $satuanDasar,
                    'harga' => $hargaDasar,
                ]);
            } else {
                BahanBaku::create([
                    'kode' => $kode,
                    'nama' => $nama,
                    'satuan' => $satuanDasar,
                    'stock' => $stokAkhir,
                    'harga' => $hargaDasar,
                    'batas_min' => 0,
                ]);
            }

            $berhasil++;
        }

        fclose($file);

        return [
            'berhasil' => $berhasil,
            'dilewati' => $dilewati,
            'laporan' => $laporan,
        ];
    }
}

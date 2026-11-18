<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ImportResepService
{
    public function import(string $path): array
    {
        if (! file_exists($path)) {
            throw new RuntimeException('File CSV tidak ditemukan.');
        }

        $file = fopen($path, 'r');

        if (! $file) {
            throw new RuntimeException('File CSV gagal dibuka.');
        }

        try {
            $header = fgetcsv($file);

            if (! $header) {
                throw new RuntimeException('File CSV kosong.');
            }

            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

            $header = array_map(
                fn ($item) => strtolower(trim($item)),
                $header
            );

            $kolomWajib = [
                'kode_menu',
                'nama_bahan',
                'takaran',
                'satuan',
            ];

            if (array_diff($kolomWajib, $header)) {
                throw new RuntimeException('Format kolom CSV tidak sesuai.');
            }

            $berhasil = 0;
            $dilewati = 0;

            while (($row = fgetcsv($file)) !== false) {
                if (count($row) !== count($header)) {
                    $dilewati++;
                    continue;
                }

                $data = array_combine($header, $row);

                $kodeMenu = trim($data['kode_menu']);
                $namaBahan = trim($data['nama_bahan']);
                $takaran = trim($data['takaran']);
                $satuan = strtolower(trim($data['satuan']));

                if (
                    $kodeMenu === '' ||
                    $namaBahan === '' ||
                    ! is_numeric($takaran) ||
                    (float) $takaran <= 0
                ) {
                    $dilewati++;
                    continue;
                }

                $menu = Menu::where('kode', $kodeMenu)->first();

                // Nama bahan dicocokkan persis sesuai CSV.
                $bahan = BahanBaku::where('nama', $namaBahan)->first();

                if (
                    ! $menu ||
                    ! $bahan ||
                    $bahan->satuan !== $satuan
                ) {
                    $dilewati++;
                    continue;
                }

                DB::transaction(function () use ($menu, $bahan, $takaran) {
                    Resep::updateOrCreate(
                        [
                            'menu_id' => $menu->id,
                            'bahan_id' => $bahan->id,
                        ],
                        [
                            'takaran' => $takaran,
                        ]
                    );
                });

                $berhasil++;
            }

            return [
                'berhasil' => $berhasil,
                'dilewati' => $dilewati,
            ];
        } finally {
            fclose($file);
        }
    }
}

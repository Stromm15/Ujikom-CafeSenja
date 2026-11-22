<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Support\Collection;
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

            $daftarBahan = BahanBaku::all();

            $berhasil = 0;
            $dilewati = 0;

            while (($row = fgetcsv($file)) !== false) {
                if (count($row) !== count($header)) {
                    $dilewati++;
                    continue;
                }

                $data = array_combine($header, $row);

                $kodeMenu = strtoupper(trim($data['kode_menu']));
                $namaBahan = trim($data['nama_bahan']);
                $takaran = trim($data['takaran']);
                $satuan = $this->normalisasiSatuan($data['satuan']);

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
                $bahan = $this->cocokkanBahan($namaBahan, $daftarBahan);

                if (
                    ! $menu ||
                    ! $bahan ||
                    $this->normalisasiSatuan($bahan->satuan) !== $satuan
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

    private function normalisasiSatuan(string $satuan): string
    {
        $satuan = strtolower(trim($satuan));

        return match ($satuan) {
            'gram', 'gr', 'grams' => 'g',
            'mililiter', 'milliliter', 'cc' => 'ml',
            'buah', 'cup', 'lembar', 'pc', 'piece', 'pieces' => 'pcs',
            default => $satuan,
        };
    }

    private function cocokkanBahan(string $namaCsv, Collection $daftarBahan): ?BahanBaku
    {
        $target = strtolower(preg_replace('/\s+/', ' ', trim($namaCsv)));

        // 1. Cek kecocokan persis (case-insensitive)
        $exact = $daftarBahan->first(
            fn (BahanBaku $b) => strtolower(trim($b->nama)) === $target
        );

        if ($exact) {
            return $exact;
        }

        // 2. Cek kemiripan typo ringan (misal: "Biji kopi arabica" -> "Biji kopi arabika")
        $kandidatTerbaik = null;
        $persenTertinggi = 0.0;

        foreach ($daftarBahan as $bahan) {
            $namaDb = strtolower(preg_replace('/\s+/', ' ', trim($bahan->nama)));
            similar_text($target, $namaDb, $persen);

            if ($persen > $persenTertinggi) {
                $persenTertinggi = $persen;
                $kandidatTerbaik = $bahan;
            }
        }

        // Ambang batas 85% cukup untuk menangkap typo 1-2 huruf tanpa salah mencocokkan bahan asing
        if ($kandidatTerbaik && $persenTertinggi >= 85.0) {
            return $kandidatTerbaik;
        }

        return null;
    }
}

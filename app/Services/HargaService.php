<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HargaService
{
    /**
     * Create a new class instance.
     */
    public function ambilHarga(): array{
        $response = Http::withHeaders([
            'X-API-Key' => config('services.harga.key'),
        ])
            ->timeout(15)
            ->get(config('services.harga.url'));

        $response->throw();

        return $response->json();
    }

    public function updateHarga(): int{
        $response = $this->ambilHarga();

        $jumlahUpdate = 0;

        foreach ($response['data'] as $item) {
            $bahan = \App\Models\BahanBaku::where('kode', $item['kode'])->first();

            if ($bahan) {
                $bahan->update([
                    'harga' => $item['harga_per_satuan'],
                ]);

                $jumlahUpdate++;
            }
        }

        return $jumlahUpdate;
    }
}

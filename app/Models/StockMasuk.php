<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['bahan_id', 'jumlah', 'tanggal','harga'])]
class StockMasuk extends Model
{
    public function bahan(): BelongsTo{
        return $this->belongsTo(BahanBaku::class);
    }

    // Sinkronkan stok bahan saat pencatatan pembelian berubah.
    protected static function booted()
    {
        static::created(function (StockMasuk $pembelian) {
            $pembelian->bahan?->increment('stock', $pembelian->jumlah);
        });

        static::updated(function (StockMasuk $pembelian) {
            if (! $pembelian->wasChanged(['bahan_id', 'jumlah'])) {
                return;
            }

            $bahanLamaId = $pembelian->getOriginal('bahan_id');
            $jumlahLama = (float) $pembelian->getOriginal('jumlah');

            $bahanLama = BahanBaku::find($bahanLamaId);
            $bahanBaru = $pembelian->bahan;

            if ($bahanLama && $bahanLamaId == $pembelian->bahan_id) {
                $selisih = (float) $pembelian->jumlah - $jumlahLama;

                if ($selisih > 0) {
                    $bahanLama->increment('stock', $selisih);
                } elseif ($selisih < 0) {
                    $bahanLama->decrement('stock', abs($selisih));
                }
            } else {
                $bahanLama?->decrement('stock', $jumlahLama);
                $bahanBaru?->increment('stock', $pembelian->jumlah);
            }
        });

        static::deleted(function (StockMasuk $pembelian) {
            $pembelian->bahan?->decrement('stock', $pembelian->jumlah);
        });
    }
}

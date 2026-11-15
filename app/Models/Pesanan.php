<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kasir_id', 'pelanggan_id', 'nomor_meja', 'kode_pesanan', 'subtotal', 'service_charge', 'pajak', 'total', 'metode_bayar', 'status'])]
class Pesanan extends Model
{
    public function details(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }
}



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
}

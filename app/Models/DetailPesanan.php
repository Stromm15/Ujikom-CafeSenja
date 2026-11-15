<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pesanan_id', 'menu_id', 'jumlah', 'harga_satuan'])]
class DetailPesanan extends Model
{
    public function pesanan(): BelongsTo{
        return $this->belongsTo(Pesanan::class);
    }

    public function menu(): BelongsTo{
        return $this->belongsTo(Menu::class);
    }
}

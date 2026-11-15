<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


#[Fillable(['menu_id', 'bahan_id', 'takaran'])]
class Resep extends Model
{
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }


    public function bahan(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class);
    }
}

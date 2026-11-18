<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'satuan', 'harga', 'stock', 'batas_min', 'diperbarui'])]
class BahanBaku extends Model
{
    public function reseps(): HasMany{
        return $this->hasMany(Resep::class);
    }
}

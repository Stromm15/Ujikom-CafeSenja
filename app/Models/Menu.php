<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'harga_jual', 'kategori', 'status', 'is_aktif'])]
class Menu extends Model
{

    public function reseps(): HasMany{
        return $this->hasMany(Resep::class);
    }


    public function detailPesanans(): HasMany{
        return $this->hasMany(DetailPesanan::class);
    }
}

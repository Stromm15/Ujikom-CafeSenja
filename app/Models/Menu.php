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

    public function sinkronkanStatus(): void
    {
        $this->loadMissing('reseps.bahan');

        $cukup = $this->reseps->isNotEmpty()
            && $this->reseps->every(fn ($r) => $r->bahan && $r->bahan->stock >= $r->takaran);

        $statusBaru = $cukup ? 'tersedia' : 'habis';

        if (strtolower($this->status) !== $statusBaru) {
            $this->update(['status' => $statusBaru]);
        }
    }
}

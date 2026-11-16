<?php

namespace App\Filament\Resources\StockMasuks\Pages;

use App\Filament\Resources\StockMasuks\StockMasukResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStockMasuk extends CreateRecord
{
    protected static string $resource = StockMasukResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

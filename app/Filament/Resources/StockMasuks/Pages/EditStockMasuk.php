<?php

namespace App\Filament\Resources\StockMasuks\Pages;

use App\Filament\Resources\StockMasuks\StockMasukResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStockMasuk extends EditRecord
{
    protected static string $resource = StockMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

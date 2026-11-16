<?php

namespace App\Filament\Clusters\Laporan\Resources\BahanMenipis\Pages;

use App\Filament\Clusters\Laporan\Resources\BahanMenipis\BahanMenipisResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBahanMenipis extends ListRecords
{
    protected static string $resource = BahanMenipisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Clusters\Laporan\Resources\BahanMenipis\Pages;

use App\Filament\Clusters\Laporan\Resources\BahanMenipis\BahanMenipisResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBahanMenipis extends ViewRecord
{
    protected static string $resource = BahanMenipisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

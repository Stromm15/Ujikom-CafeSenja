<?php

namespace App\Filament\Clusters\Laporan\Resources\BahanMenipis\Pages;

use App\Filament\Clusters\Laporan\Resources\BahanMenipis\BahanMenipisResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBahanMenipis extends EditRecord
{
    protected static string $resource = BahanMenipisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}

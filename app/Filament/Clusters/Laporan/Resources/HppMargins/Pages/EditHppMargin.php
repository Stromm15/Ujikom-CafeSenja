<?php

namespace App\Filament\Clusters\Laporan\Resources\HppMargins\Pages;

use App\Filament\Clusters\Laporan\Resources\HppMargins\HppMarginResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditHppMargin extends EditRecord
{
    protected static string $resource = HppMarginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Clusters\Laporan\Resources\HppMargins\Pages;

use App\Filament\Clusters\Laporan\Resources\HppMargins\HppMarginResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHppMargin extends ViewRecord
{
    protected static string $resource = HppMarginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Clusters\Laporan\Resources\HppMargins\Pages;

use App\Filament\Clusters\Laporan\Resources\HppMargins\HppMarginResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHppMargins extends ListRecords
{
    protected static string $resource = HppMarginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}

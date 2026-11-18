<?php

namespace App\Filament\Resources\Reseps;

use App\Filament\Resources\Reseps\Pages\ListReseps;
use App\Filament\Resources\Reseps\Tables\ResepsTable;
use App\Models\Menu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ResepResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
        protected static ?string $pluralLabel = 'Kelola Resep';

    public static function table(Table $table): Table
    {
        return ResepsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReseps::route('/'),
        ];
    }
}

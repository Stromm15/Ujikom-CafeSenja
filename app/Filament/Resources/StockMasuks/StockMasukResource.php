<?php

namespace App\Filament\Resources\StockMasuks;

use App\Filament\Resources\StockMasuks\Pages\CreateStockMasuk;
use App\Filament\Resources\StockMasuks\Pages\EditStockMasuk;
use App\Filament\Resources\StockMasuks\Pages\ListStockMasuks;
use App\Filament\Resources\StockMasuks\Schemas\StockMasukForm;
use App\Filament\Resources\StockMasuks\Tables\StockMasuksTable;
use App\Models\StockMasuk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StockMasukResource extends Resource
{
    protected static ?string $model = StockMasuk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Kelola Stock Masuk';

    public static function form(Schema $schema): Schema
    {
        return StockMasukForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StockMasuksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStockMasuks::route('/'),
            'create' => CreateStockMasuk::route('/create'),
            'edit' => EditStockMasuk::route('/{record}/edit'),
        ];
    }
}

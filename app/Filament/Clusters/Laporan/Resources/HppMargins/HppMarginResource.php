<?php

namespace App\Filament\Clusters\Laporan\Resources\HppMargins;

use App\Filament\Clusters\Laporan\LaporanCluster;
use App\Filament\Clusters\Laporan\Resources\HppMargins\Pages\CreateHppMargin;
use App\Filament\Clusters\Laporan\Resources\HppMargins\Pages\EditHppMargin;
use App\Filament\Clusters\Laporan\Resources\HppMargins\Pages\ListHppMargins;
use App\Filament\Clusters\Laporan\Resources\HppMargins\Pages\ViewHppMargin;
use App\Filament\Clusters\Laporan\Resources\HppMargins\Schemas\HppMarginForm;
use App\Filament\Clusters\Laporan\Resources\HppMargins\Schemas\HppMarginInfolist;
use App\Filament\Clusters\Laporan\Resources\HppMargins\Tables\HppMarginsTable;
use App\Models\HppMargin;
use App\Models\Menu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HppMarginResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    protected static ?string $cluster = LaporanCluster::class;

    protected static ?string $navigationLabel = 'HPP & Margin';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return HppMarginForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HppMarginInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HppMarginsTable::configure($table);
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
            'index' => ListHppMargins::route('/'),
            // 'create' => CreateHppMargin::route('/create'),
            // 'view' => ViewHppMargin::route('/{record}'),
            // 'edit' => EditHppMargin::route('/{record}/edit'),
        ];
    }
}

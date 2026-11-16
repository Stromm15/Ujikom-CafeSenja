<?php

namespace App\Filament\Clusters\Laporan\Resources\BahanMenipis;

use App\Filament\Clusters\Laporan\LaporanCluster;
use App\Filament\Clusters\Laporan\Resources\BahanMenipis\Pages\CreateBahanMenipis;
use App\Filament\Clusters\Laporan\Resources\BahanMenipis\Pages\EditBahanMenipis;
use App\Filament\Clusters\Laporan\Resources\BahanMenipis\Pages\ListBahanMenipis;
use App\Filament\Clusters\Laporan\Resources\BahanMenipis\Pages\ViewBahanMenipis;
use App\Filament\Clusters\Laporan\Resources\BahanMenipis\Schemas\BahanMenipisForm;
use App\Filament\Clusters\Laporan\Resources\BahanMenipis\Schemas\BahanMenipisInfolist;
use App\Filament\Clusters\Laporan\Resources\BahanMenipis\Tables\BahanMenipisTable;
use App\Models\BahanBaku;
use App\Models\BahanMenipis;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BahanMenipisResource extends Resource
{
    protected static ?string $model = BahanBaku::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $cluster = LaporanCluster::class;

    protected static ?string $recordTitleAttribute = 'nama';
    protected static ?string $navigationLabel = 'Bahan Menipis';
    protected static ?string $modelLabel = 'Bahan Menipis';
    protected static ?string $pluralModelLabel = 'Bahan Menipis';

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
        return BahanMenipisForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BahanMenipisInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BahanMenipisTable::configure($table);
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
            'index' => ListBahanMenipis::route('/'),
            // 'create' => CreateBahanMenipis::route('/create'),
            // 'view' => ViewBahanMenipis::route('/{record}'),
            // 'edit' => EditBahanMenipis::route('/{record}/edit'),
        ];
    }
}

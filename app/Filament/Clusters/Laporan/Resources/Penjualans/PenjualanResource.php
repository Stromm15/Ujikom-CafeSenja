<?php

namespace App\Filament\Clusters\Laporan\Resources\Penjualans;

use App\Filament\Clusters\Laporan\LaporanCluster;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Pages\CreatePenjualan;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Pages\EditPenjualan;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Pages\ListPenjualans;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Pages\ViewPenjualan;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Schemas\PenjualanForm;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Schemas\PenjualanInfolist;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Tables\PenjualansTable;
use App\Models\Penjualan;
use App\Models\Pesanan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PenjualanResource extends Resource
{
    protected static ?string $model = Pesanan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $cluster = LaporanCluster::class;

    protected static ?string $recordTitleAttribute = 'kode_pesanan';

    protected static ?string $navigationLabel = 'Penjualan';
    protected static ?string $modelLabel = 'Penjualan';
    protected static ?string $pluralModelLabel = 'Laporan Penjualan';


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
        return PenjualanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PenjualanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PenjualansTable::configure($table);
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
            'index' => ListPenjualans::route('/'),
            // 'create' => CreatePenjualan::route('/create'),
            // 'view' => ViewPenjualan::route('/{record}'),
            // 'edit' => EditPenjualan::route('/{record}/edit'),
        ];
    }
}

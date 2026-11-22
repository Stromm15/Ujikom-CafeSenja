<?php

namespace App\Filament\Resources\BahanBakus\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BahanBakuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Bahan Baku'),
                Select::make('satuan')
                    ->options(['g' => 'G', 'ml' => 'Ml', 'pcs' => 'Pcs'])
                    ->required()
                    ->native(false)
                    ->label('Satuan Bahan'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0.0)
                    ->label('Stock'),
                TextInput::make('harga')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->label('Harga Satuan'),
                TextInput::make('batas_min')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(10)
                    ->label('Batas Minimum Stok'),
            ]);
    }
}

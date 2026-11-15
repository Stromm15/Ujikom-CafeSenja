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
                    ->required(),
                Select::make('satuan')
                    ->options(['g' => 'G', 'ml' => 'Ml', 'pcs' => 'Pcs'])
                    ->required(),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('harga')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('batas_min')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}

<?php

namespace App\Filament\Resources\StockMasuks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('bahan_id')
                    ->relationship('bahan', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Bahan Baku'),
                TextInput::make('jumlah')
                    ->required()
                    ->numeric()
                    ->label('Jumlah'),
                DateTimePicker::make('tanggal')
                    ->required()
                    ->default(now())
                    ->label('Tanggal & Jam Masuk'),
                TextInput::make('harga')
                    ->required()
                    ->numeric()
                    ->label('Harga Beli')
                    ->prefix('Rp'),
            ]);
    }
}

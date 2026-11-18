<?php

namespace App\Filament\Resources\Reseps\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('menu_id')
                    ->label('Menu')
                    ->relationship('menu', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('bahan_id')
                    ->label('Bahan Baku')
                    ->relationship('bahan', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('takaran')
                    ->label('Takaran')
                    ->numeric()
                    ->minValue(0.01)
                    ->required(),
            ]);
    }
}

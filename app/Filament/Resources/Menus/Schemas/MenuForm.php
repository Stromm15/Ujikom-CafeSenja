<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Menu'),
                Select::make('kategori')
                    ->options(['makanan' => 'Makanan', 'minuman' => 'Minuman'])
                    ->required(),
                Select::make('status')
                    ->options(['habis' => 'Habis', 'tersedia' => 'Tersedia'])
                    ->required(),
                TextInput::make('harga_jual')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga Jual'),
                Toggle::make('is_aktif')
                    ->required()
                    ->label('Status Menu (aktif/nonaktif)'),

                // Untuk Membuat Resep
                Repeater::make('reseps')
                    ->relationship() 
                    ->schema([
                        Select::make('bahan_id')
                            ->relationship('bahan', 'nama')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Pilih Bahan Baku'),

                        TextInput::make('takaran')
                            ->required()
                            ->numeric()
                            ->label('Takaran / Jumlah')
                            ->helperText('Contoh: Masukkan 15 jika butuh 15 gram/ml untuk 1 porsi menu.'),
                    ])
                    ->columns(2)
                    ->addActionLabel('+ Tambah Bahan Baku')
                    ->columnSpanFull(),
            ]);
    }
}

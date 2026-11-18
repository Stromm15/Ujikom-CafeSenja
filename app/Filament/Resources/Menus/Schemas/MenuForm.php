<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Models\Menu;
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
                TextInput::make('kode')
                    ->label('Kode Menu')
                    ->default(function () {
                        $nomorTerbesar = Menu::query()
                            ->pluck('kode')
                            ->map(function ($kode) {
                                return (int) substr($kode, 4);
                            })
                            ->max() ?? 0;

                        return 'MNU-' . str_pad($nomorTerbesar + 1, 3, '0', STR_PAD_LEFT);
                    })
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('nama')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Menu'),

                Select::make('kategori')
                    ->options([
                        'makanan' => 'Makanan',
                        'minuman' => 'Minuman',
                    ])
                    ->required(),

                Select::make('status')
                    ->options([
                        'habis' => 'Habis',
                        'tersedia' => 'Tersedia',
                    ])
                    ->required(),

                TextInput::make('harga_jual')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga Jual'),

                Toggle::make('is_aktif')
                    ->required()
                    ->label('Status Menu (aktif/nonaktif)'),

                // Resep / Bahan Baku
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
                            ->minValue(0.01)
                            ->label('Takaran / Jumlah')
                            ->helperText('Masukkan jumlah sesuai satuan bahan baku.'),
                    ])
                    ->columns(2)
                    ->addActionLabel('+ Tambah Bahan Baku')
                    ->reorderable(false)
                    ->columnSpanFull(),
            ]);
    }
}

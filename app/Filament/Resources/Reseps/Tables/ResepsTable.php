<?php

namespace App\Filament\Resources\Reseps\Tables;

use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResepsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode Menu')
                    ->searchable(),

                TextColumn::make('nama')
                    ->label('Menu')
                    ->searchable(),

                TextColumn::make('reseps_count')
                    ->label('Jumlah Bahan')
                    ->counts('reseps'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('View')
                    ->schema([
                        TextEntry::make('nama')
                            ->label('Nama Menu'),

                        RepeatableEntry::make('reseps')
                            ->label('Daftar Bahan Baku')
                            ->schema([
                                TextEntry::make('bahan.nama')
                                    ->label('Bahan Baku'),

                                TextEntry::make('takaran')
                                    ->label('Takaran'),

                                TextEntry::make('bahan.satuan')
                                    ->label('Satuan'),
                            ])
                            ->columns(3),
                    ]),
            ]);
    }
}

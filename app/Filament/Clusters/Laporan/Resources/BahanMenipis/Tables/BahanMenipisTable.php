<?php

namespace App\Filament\Clusters\Laporan\Resources\BahanMenipis\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BahanMenipisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Bahan Baku')
                    ->searchable(),

                TextColumn::make('satuan')
                    ->label('Satuan')
                    ->badge(),

                TextColumn::make('stock')
                    ->label('Stok Saat Ini')
                    ->color(fn ($record): string => $record->stock <= $record->batas_min ? 'danger' : 'success'),

                TextColumn::make('batas_min')
                    ->label('Batas Minimum'),

                TextColumn::make('status_stok')
                    ->label('Kondisi')
                    ->state(fn ($record) =>
                        $record->stock <= $record->batas_min ? 'Menipis' : 'Aman'
                    )
                    ->badge()
                    ->color(fn ($state) =>
                        $state === 'Menipis' ? 'danger' : 'success'
                    ),
            ])
            ->filters([
                SelectFilter::make('kondisi')
                    ->label('Kondisi Stok')
                    ->options([
                        'menipis' => 'Menipis',
                        'aman' => 'Aman',
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['value'] === 'menipis') {
                            $query->whereColumn('stock', '<=', 'batas_min');
                        }

                        if ($data['value'] === 'aman') {
                            $query->whereColumn('stock', '>', 'batas_min');
                        }
                    }),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }
}

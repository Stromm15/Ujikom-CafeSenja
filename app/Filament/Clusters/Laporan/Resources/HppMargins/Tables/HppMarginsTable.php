<?php

namespace App\Filament\Clusters\Laporan\Resources\HppMargins\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HppMarginsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('reseps.bahan'))
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Menu')
                    ->searchable(),

                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->money('IDR', locale: 'id'),

                TextColumn::make('hpp')
                    ->label('HPP')
                    ->state(fn ($record) =>
                        $record->reseps->sum(function ($resep) {
                            return $resep->takaran * $resep->bahan->harga;
                        })
                    )
                    ->money('IDR', locale: 'id'),

                TextColumn::make('margin')
                    ->label('Margin')
                    ->state(fn ($record) =>
                        $record->harga_jual - $record->reseps->sum(function ($resep) {
                            return $resep->takaran * $resep->bahan->harga;
                        })
                    )
                    ->money('IDR', locale: 'id')
                    ->color(fn ($state) => $state < 0 ? 'danger' : 'success'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

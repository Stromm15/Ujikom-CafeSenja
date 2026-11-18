<?php

namespace App\Filament\Resources\BahanBakus\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BahanBakusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Bahan Baku'),
                TextColumn::make('satuan')
                    ->badge()
                    ->label('Satuan'),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->color(fn ($record): string => $record->stock <= $record->batas_minimum ? 'danger' : 'success')
                    ->label('Jumlah Stock'),
                TextColumn::make('harga')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->label('Harga Satuan'),
                TextColumn::make('batas_min')
                    ->numeric()
                    ->sortable()
                    ->label('Batas Minimum'),
                TextColumn::make('diperbarui')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->label('Tanggal Pembaruan Harga'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

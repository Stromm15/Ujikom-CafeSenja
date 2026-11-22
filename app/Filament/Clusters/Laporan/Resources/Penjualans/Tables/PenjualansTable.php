<?php

namespace App\Filament\Clusters\Laporan\Resources\Penjualans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PenjualansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query
                    ->with(['pelanggan', 'kasir'])
                    ->where('status', '!=', 'Batal')
                    ->latest()
            )
            ->columns([
                TextColumn::make('kode_pesanan')
                    ->label('Kode Pesanan'),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d/m/Y H:i'),

                TextColumn::make('pelanggan.nama')
                    ->label('Pelanggan')
                    ->placeholder('-'),

                TextColumn::make('kasir.nama')
                    ->label('Kasir')
                    ->placeholder('-'),

                TextColumn::make('nomor_meja')
                    ->label('Nomor Meja'),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('IDR', locale: 'id'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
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

<?php

namespace App\Filament\Resources\BahanBakus\Pages;

use App\Filament\Resources\BahanBakus\BahanBakuResource;
use App\Services\HargaService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Throwable;

class ListBahanBakus extends ListRecords
{
    protected static string $resource = BahanBakuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('updateHarga')
                ->label('Update Harga API')
                ->icon('heroicon-o-arrow-path')
                ->action(function () {
                    try {
                        $jumlah = app(HargaService::class)->updateHarga();

                        Notification::make()
                            ->title('Harga berhasil diperbarui')
                            ->body("$jumlah bahan baku berhasil diperbarui dari API.")
                            ->success()
                            ->send();

                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Update harga gagal')
                            ->body('Terjadi kesalahan saat mengambil data API.')
                            ->danger()
                            ->send();
                    }
                }),

            CreateAction::make(),
        ];
    }
}

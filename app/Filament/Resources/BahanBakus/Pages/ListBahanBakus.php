<?php

namespace App\Filament\Resources\BahanBakus\Pages;

use App\Filament\Resources\BahanBakus\BahanBakuResource;
use App\Services\HargaService;
use App\Services\ImportBahanBakuService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ListBahanBakus extends ListRecords
{
    protected static string $resource = BahanBakuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importCsv')
                ->label('Import CSV')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('file')
                        ->label('File CSV Bahan Baku')
                        ->acceptedFileTypes([
                            'text/csv',
                            'text/plain',
                            'application/vnd.ms-excel',
                        ])
                        ->disk('local')
                        ->directory('imports')
                        ->required(),
                ])
                ->action(function (array $data) {
                    try {
                        $path = Storage::disk('local')->path($data['file']);

                        $hasil = app(ImportBahanBakuService::class)
                            ->import($path);

                        $pesan = "{$hasil['berhasil']} bahan baku berhasil diimport. "
                            . "{$hasil['dilewati']} baris dilewati.";

                        if (!empty($hasil['laporan'])) {
                            $pesan .= "\n\n" . implode(
                                "\n",
                                array_slice($hasil['laporan'], 0, 5)
                            );

                            if (count($hasil['laporan']) > 5) {
                                $pesan .= "\nDan beberapa kesalahan lainnya.";
                            }
                        }

                        Notification::make()
                            ->title('Import CSV selesai')
                            ->body($pesan)
                            ->success()
                            ->persistent()
                            ->send();

                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Import CSV gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    } finally {
                        if (isset($data['file'])) {
                            Storage::disk('local')->delete($data['file']);
                        }
                    }
                }),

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

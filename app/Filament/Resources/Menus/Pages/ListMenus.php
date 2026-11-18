<?php

namespace App\Filament\Resources\Menus\Pages;

use App\Filament\Resources\Menus\MenuResource;
use App\Services\ImportMenuService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('import')
                ->label('Import CSV')
                ->icon('heroicon-o-arrow-up-tray')
                ->schema([
                    FileUpload::make('file')
                        ->label('File CSV Menu')
                        ->required()
                        ->acceptedFileTypes([
                            'text/csv',
                            'text/plain',
                            'application/vnd.ms-excel',
                        ])
                        ->disk('local')
                        ->directory('imports')
                        ->visibility('private')
                        ->storeFileNamesIn('file_name'),
                ])
                ->action(function (array $data) {
                    $path = $data['file'];

                    try {
                        $hasil = app(ImportMenuService::class)->import(
                            Storage::disk('local')->path($path)
                        );

                        Notification::make()
                            ->title('Import menu berhasil')
                            ->body(
                                "Berhasil diproses: {$hasil['berhasil']} menu. " .
                                "Dilewati: {$hasil['dilewati']} baris."
                            )
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Import menu gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    } finally {
                        Storage::disk('local')->delete($path);
                    }
                }),

            CreateAction::make(),
        ];
    }
}

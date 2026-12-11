<?php

namespace App\Filament\Resources\BackupLogs\Pages;

use App\Filament\Resources\BackupLogs\BackupLogResource;
use App\Services\BackupService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Throwable;

class ListBackupLogs extends ListRecords
{
    protected static string $resource = BackupLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createBackup')
                ->label('Buat Backup Sekarang')
                ->icon('heroicon-o-arrow-down-tray')
                ->requiresConfirmation()
                ->modalHeading('Buat backup database')
                ->modalDescription('Seluruh tabel pada database aplikasi akan diekspor ke penyimpanan privat (JSON).')
                ->action(function (BackupService $service): void {
                    try {
                        $log = $service->createBackup(
                            auth()->user(),
                            'manual',
                            'Backup manual dibuat dari panel admin.',
                        );

                        Notification::make()
                            ->title('Backup berhasil dibuat')
                            ->body($log->file_name)
                            ->success()
                            ->send();
                    } catch (Throwable $exception) {
                        report($exception);

                        Notification::make()
                            ->title('Backup gagal dibuat')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}

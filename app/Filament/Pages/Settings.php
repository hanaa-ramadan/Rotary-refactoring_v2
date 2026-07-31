<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Services\Backup\LocalBackupService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use UnitEnum;

class Settings extends Page
{
    protected string $view = 'filament.pages.settings';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $title = 'Settings';

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backup')
                ->label('Create Backup')
                ->icon('heroicon-o-archive-box-arrow-down')
                ->color('primary')
                ->requiresConfirmation()
                ->modalDescription('This will create a ZIP backup containing your database and all X-Ray images.')
                ->action(function () {
                    $service = app(LocalBackupService::class);
                    $backup = $service->createBackup();

                    Notification::make()
                        ->title('Backup Created Successfully')
                        ->body("Path: {$backup['path']}\nSize: {$backup['size']} bytes")
                        ->success()
                        ->send();
                }),
        ];
    }
}
<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\ToothDisplaySystem;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

class ToothDisplayPreference extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.tooth-display-preference';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $title = 'My Tooth Display';

    public ?array $data = [];

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        /** @var User $user */
        $user = auth()->user();

        $this->form->fill([
            'tooth_display_system' => $user->tooth_display_system?->value,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Admin Override')
                    ->description('Leave this blank to inherit the clinic-wide numbering system.')
                    ->components([
                        Select::make('tooth_display_system')
                            ->label('Personal numbering override')
                            ->options(ToothDisplaySystem::options())
                            ->placeholder('Use clinic default')
                            ->native(false),
                    ]),
            ]);
    }

    public function save(): void
    {
        /** @var User $user */
        $user = auth()->user();

        abort_unless($user->canOverrideToothDisplaySystem(), 403);

        $user->update([
            'tooth_display_system' => $this->data['tooth_display_system'] ?: null,
        ]);

        Notification::make()
            ->title('Display preference saved')
            ->success()
            ->send();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->canOverrideToothDisplaySystem() ?? false;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->canOverrideToothDisplaySystem() ?? false;
    }
}
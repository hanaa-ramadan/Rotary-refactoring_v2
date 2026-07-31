<?php

declare(strict_types=1);

namespace App\Filament\Resources\Patients\Pages;

use App\Filament\Forms\Components\OdontogramField;
use App\Filament\Resources\Patients\PatientResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\Enums\ContentTabPosition;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class ViewPatient extends ViewRecord
{
    protected static string $resource = PatientResource::class;

    public function getMaxContentWidth(): \Filament\Support\Enums\Width | string | null
    {
        return \Filament\Support\Enums\Width::FiveExtraLarge;
    }

    public function getHeading(): string | \Illuminate\Contracts\Support\Htmlable
    {
        return new \Illuminate\Support\HtmlString(
            '<style>
                .fi-header { flex-direction: column !important; align-items: center !important; }
                .fi-header-actions-ctn { justify-content: center !important; width: 100% !important; margin-top: 1rem !important; }
            </style>' . parent::getHeading()
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('طباعة التقرير')
                ->icon('heroicon-o-printer')
                ->url(fn (): string => route('patients.export', $this->record))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    public function getContentTabPosition(): ?ContentTabPosition
    {
        return ContentTabPosition::Before;
    }

    public function getContentTabLabel(): ?string
    {
        return 'Clinical Chart';
    }

    public function getContentTabIcon(): string | \BackedEnum | \Illuminate\Contracts\Support\Htmlable | null
    {
        return 'heroicon-o-heart';
    }

    public function getContentTabComponent(): Tab
    {
        return Tab::make($this->getContentTabLabel())
            ->icon($this->getContentTabIcon())
            ->schema([
                Section::make('Patient Information')
                    ->icon('heroicon-o-user')
                    ->columns(3)
                    ->components([
                        TextEntry::make('full_name')
                            ->label('Full Name')
                            ->size('lg')
                            ->weight('bold')
                            ->color('primary'),
                        TextEntry::make('record_number')
                            ->label('Record Number')
                            ->placeholder('Auto'),
                        TextEntry::make('chart_preference')
                            ->label('Chart Type')
                            ->badge(),
                    ]),

                Section::make('Odontogram')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        OdontogramField::make('tooth_status_map')
                            ->label(false)
                            ->patient($this->getRecord())
                            ->disabled(),
                    ]),
            ]);
    }
}
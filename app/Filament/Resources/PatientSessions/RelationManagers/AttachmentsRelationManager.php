<?php

declare(strict_types=1);

namespace App\Filament\Resources\PatientSessions\RelationManagers;

use App\Models\SessionAttachment;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class AttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    protected static ?string $title = 'X-rays';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('original_name')
            ->columns([
                TextColumn::make('original_name')
                    ->label('File')
                    ->searchable(),
                TextColumn::make('mime_type')
                    ->placeholder('Unknown'),
                TextColumn::make('size_bytes')
                    ->label('Size')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 1024, 1).' KB'),
                TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->headerActions([
                Action::make('upload')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        FileUpload::make('files')
                            ->multiple()
                            ->required()
                            ->image()
                            ->maxFiles(10)
                            ->disk('xrays')
                            ->preserveFilenames()
                            ->directory(fn (): string => 'patients/'.$this->getOwnerRecord()->patient_id.'/sessions/'.$this->getOwnerRecord()->getKey()),
                    ])
                    ->action(function (array $data): void {
                        foreach ($data['files'] ?? [] as $index => $path) {
                            SessionAttachment::create([
                                'patient_session_id' => $this->getOwnerRecord()->getKey(),
                                'disk' => 'xrays',
                                'path' => $path,
                                'original_name' => basename($path),
                                'mime_type' => Storage::disk('xrays')->mimeType($path),
                                'size_bytes' => Storage::disk('xrays')->size($path),
                                'sha256' => hash_file('sha256', Storage::disk('xrays')->path($path)),
                                'sort_order' => $index,
                            ]);
                        }
                    }),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}

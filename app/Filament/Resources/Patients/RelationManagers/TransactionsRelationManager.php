<?php

declare(strict_types=1);

namespace App\Filament\Resources\Patients\RelationManagers;

use App\Enums\TransactionSource;
use App\Enums\TransactionType;
use App\Filament\Resources\Transactions\TransactionResource;
use App\Models\Transaction;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';

    protected static ?string $title = 'Ledger';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->options(TransactionType::options())
                ->required()
                ->default(TransactionType::Credit->value),
            Select::make('source_type')
                ->options(TransactionSource::manualOptions())
                ->required()
                ->default(TransactionSource::Payment->value),
            TextInput::make('amount_minor')
                ->label('Amount')
                ->numeric()
                ->prefix('USD')
                ->required(),
            DateTimePicker::make('occurred_at')
                ->default(now())
                ->required(),
            TextInput::make('reference')
                ->maxLength(255),
            Textarea::make('notes')
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference')
            ->defaultSort('occurred_at', 'desc')
            ->columns([
                TextColumn::make('occurred_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'credit' ? 'success' : 'danger'),
                TextColumn::make('source_type')
                    ->badge(),
                TextColumn::make('amount_minor')
                    ->label('Amount')
                    ->formatStateUsing(fn ($state): string => Money::format($state))
                    ->color(fn (string $state): string => $state >= 0 ? 'success' : 'danger'),
                TextColumn::make('running_balance')
                    ->label('Running Balance')
                    ->getStateUsing(function (Transaction $record): string {
                        $balance = $this->getOwnerRecord()->transactions()
                            ->where('occurred_at', '<=', $record->occurred_at)
                            ->selectRaw("
                                COALESCE(SUM(CASE WHEN type = 'debit' THEN amount_minor ELSE 0 END), 0) -
                                COALESCE(SUM(CASE WHEN type = 'credit' THEN amount_minor ELSE 0 END), 0) as balance
                            ")
                            ->value('balance');

                        return Money::format((int) $balance);
                    })
                    ->color(fn (string $state): string => (int) $state >= 0 ? 'success' : 'danger'),
                TextColumn::make('reference')
                    ->placeholder('N/A'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->using(function (array $data): Transaction {
                        $data['patient_id'] = $this->getOwnerRecord()->getKey();
                        $data['created_by'] = Auth::id();

                        return Transaction::create($data);
                    }),
            ])
            ->recordActions([
                Action::make('open')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Transaction $record): string => TransactionResource::getUrl('view', ['record' => $record])),
                Action::make('print_invoice')
                    ->label('Print Invoice')
                    ->icon('heroicon-o-printer')
                    ->modal()
                    ->modalWidth('sm')
                    ->modalHeading(fn (Transaction $record): string => __('Print Invoice: ').$record->reference)
                    ->modalContent(fn (Transaction $record): \Illuminate\View\View => view('print.invoice', [
                        'transaction' => $record,
                        'patient' => $this->getOwnerRecord(),
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->extraModalActions([
                        Action::make('print')
                            ->label('Print')
                            ->icon('heroicon-o-printer')
                            ->alpineClick("window.print()"),
                    ]),
            ]);
    }
}
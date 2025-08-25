<?php

namespace App\Filament\Resources\PaymentConfirmations\Tables;

use App\Models\PaymentConfirmation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class PaymentConfirmationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice.id')
                    ->label('Invoice ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('invoice.merchant.business_name')
                    ->label('Merchant')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('submitted_by')
                    ->label('Submitted By')
                    ->searchable(),
                TextColumn::make('amount_cents')
                    ->label('Amount')
                    ->money('IDR', divideBy: 100)
                    ->sortable(),
                TextColumn::make('bank_name')
                    ->label('Bank')
                    ->searchable(),
                TextColumn::make('reference_no')
                    ->label('Reference')
                    ->searchable(),
                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),
                TextColumn::make('reviewed_by')
                    ->label('Reviewed By')
                    ->sortable(),
                TextColumn::make('reviewed_at')
                    ->label('Reviewed At')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Submitted At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function (PaymentConfirmation $record) {
                        $record->update([
                            'status' => 'approved',
                            'reviewed_by' => Filament::auth()->user()->id,
                            'reviewed_at' => now(),
                        ]);
                    })
                    ->visible(
                        fn(PaymentConfirmation $record) =>
                        $record->status === 'pending' && Gate::allows('approve', $record)
                    )
                    ->requiresConfirmation(),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->action(function (PaymentConfirmation $record) {
                        $record->update([
                            'status' => 'rejected',
                            'reviewed_by' => Filament::auth()->user()->id,
                            'reviewed_at' => now(),
                        ]);
                    })
                    ->visible(
                        fn(PaymentConfirmation $record) =>
                        $record->status === 'pending' && Gate::allows('reject', $record)
                    )
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

<?php

namespace App\Filament\Resources\PaymentConfirmations\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PaymentConfirmationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('invoice_id')
                    ->relationship('invoice', 'id')
                    ->required(),
                TextInput::make('submitted_by')
                    ->default(null),
                TextInput::make('amount_cents')
                    ->required()
                    ->numeric(),
                TextInput::make('bank_name')
                    ->default(null),
                TextInput::make('reference_no')
                    ->default(null),
                TextInput::make('evidence_path')
                    ->default(null),
                Select::make('status')
                    ->options(['submitted' => 'Submitted', 'approved' => 'Approved', 'rejected' => 'Rejected'])
                    ->default('submitted')
                    ->required(),
                TextInput::make('reviewed_by')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('reviewed_at'),
                Textarea::make('admin_note')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}

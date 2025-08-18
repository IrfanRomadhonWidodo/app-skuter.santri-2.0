<?php

namespace App\Filament\Resources\Installments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InstallmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('bill_id')
                    ->required()
                    ->numeric(),
                DatePicker::make('due_date')
                    ->required(),
                TextInput::make('amount_due')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(['paid' => 'Paid', 'unpaid' => 'Unpaid', 'overdue' => 'Overdue'])
                    ->required(),
            ]);
    }
}

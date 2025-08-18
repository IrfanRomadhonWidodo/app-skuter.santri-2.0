<?php

namespace App\Filament\Resources\Receipts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReceiptInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('payment_id')
                    ->numeric(),
                TextEntry::make('receipt_number'),
                TextEntry::make('issued_date')
                    ->date(),
                TextEntry::make('amount')
                    ->numeric(),
                TextEntry::make('file_url'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}

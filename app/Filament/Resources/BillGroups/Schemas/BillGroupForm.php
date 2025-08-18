<?php

namespace App\Filament\Resources\BillGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BillGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('academic_year')
                    ->label('Tahun Akademik')
                    ->required(),
                TextInput::make('semester')
                    ->label('Semester')
                    ->required()
                    ->numeric(),
                TextInput::make('description')
                    ->label('Deskripsi')
                    ->required(),
            ]);
    }
}

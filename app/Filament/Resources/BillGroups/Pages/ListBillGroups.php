<?php

namespace App\Filament\Resources\BillGroups\Pages;

use App\Filament\Resources\BillGroups\BillGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBillGroups extends ListRecords
{
    protected static string $resource = BillGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

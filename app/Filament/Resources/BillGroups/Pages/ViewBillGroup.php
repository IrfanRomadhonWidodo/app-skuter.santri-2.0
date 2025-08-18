<?php

namespace App\Filament\Resources\BillGroups\Pages;

use App\Filament\Resources\BillGroups\BillGroupResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBillGroup extends ViewRecord
{
    protected static string $resource = BillGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

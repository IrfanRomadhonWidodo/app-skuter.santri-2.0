<?php

namespace App\Filament\Resources\BillGroups;

use App\Filament\Resources\BillGroups\Pages\CreateBillGroup;
use App\Filament\Resources\BillGroups\Pages\EditBillGroup;
use App\Filament\Resources\BillGroups\Pages\ListBillGroups;
use App\Filament\Resources\BillGroups\Pages\ViewBillGroup;
use App\Filament\Resources\BillGroups\Schemas\BillGroupForm;
use App\Filament\Resources\BillGroups\Schemas\BillGroupInfolist;
use App\Filament\Resources\BillGroups\Tables\BillGroupsTable;
use App\Models\BillGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BillGroupResource extends Resource
{
    protected static ?string $model = BillGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::RectangleGroup;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BillGroupForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BillGroupInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BillGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBillGroups::route('/'),
            'create' => CreateBillGroup::route('/create'),
            'view' => ViewBillGroup::route('/{record}'),
            'edit' => EditBillGroup::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}

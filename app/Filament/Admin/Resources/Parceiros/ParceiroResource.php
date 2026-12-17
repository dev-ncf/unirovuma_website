<?php

namespace App\Filament\Admin\Resources\Parceiros;

use App\Filament\Admin\Resources\Parceiros\Pages\CreateParceiro;
use App\Filament\Admin\Resources\Parceiros\Pages\EditParceiro;
use App\Filament\Admin\Resources\Parceiros\Pages\ListParceiros;
use App\Filament\Admin\Resources\Parceiros\Schemas\ParceiroForm;
use App\Filament\Admin\Resources\Parceiros\Tables\ParceirosTable;
use App\Filament\Resources\Parceiros\Schemas\ParceiroForm as SchemasParceiroForm;
use App\Filament\Resources\Parceiros\Tables\ParceirosTable as TablesParceirosTable;
use App\Models\Parceiro;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ParceiroResource extends Resource
{
    protected static ?string $model = Parceiro::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    
    protected static string|UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?string $recordTitleAttribute = 'admin';

    public static function form(Schema $schema): Schema
    {
        return SchemasParceiroForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesParceirosTable::configure($table);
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
            'index' => ListParceiros::route('/'),
            'create' => CreateParceiro::route('/create'),
            'edit' => EditParceiro::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Admin\Resources\InstitucionalIdentidades;

use App\Filament\Admin\Resources\InstitucionalIdentidades\Pages\CreateInstitucionalIdentidade;
use App\Filament\Admin\Resources\InstitucionalIdentidades\Pages\EditInstitucionalIdentidade;
use App\Filament\Admin\Resources\InstitucionalIdentidades\Pages\ListInstitucionalIdentidades;
use App\Filament\Admin\Resources\InstitucionalIdentidades\Schemas\InstitucionalIdentidadeForm;
use App\Filament\Admin\Resources\InstitucionalIdentidades\Tables\InstitucionalIdentidadesTable;
use App\Filament\Resources\InstitucionalIdentidades\Schemas\InstitucionalIdentidadeForm as SchemasInstitucionalIdentidadeForm;
use App\Filament\Resources\InstitucionalIdentidades\Tables\InstitucionalIdentidadesTable as TablesInstitucionalIdentidadesTable;
use App\Models\InstitucionalIdentidade;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class InstitucionalIdentidadeResource extends Resource
{
    protected static ?string $model = InstitucionalIdentidade::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     protected static string|UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?string $recordTitleAttribute = 'admin';

    public static function form(Schema $schema): Schema
    {
        return SchemasInstitucionalIdentidadeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesInstitucionalIdentidadesTable::configure($table);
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
            'index' => ListInstitucionalIdentidades::route('/'),
            'create' => CreateInstitucionalIdentidade::route('/create'),
            'edit' => EditInstitucionalIdentidade::route('/{record}/edit'),
        ];
    }
}

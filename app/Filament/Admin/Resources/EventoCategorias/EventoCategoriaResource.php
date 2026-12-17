<?php

namespace App\Filament\Admin\Resources\EventoCategorias;

use App\Filament\Admin\Resources\EventoCategorias\Pages\CreateEventoCategoria;
use App\Filament\Admin\Resources\EventoCategorias\Pages\EditEventoCategoria;
use App\Filament\Admin\Resources\EventoCategorias\Pages\ListEventoCategorias;
use App\Filament\Admin\Resources\EventoCategorias\Schemas\EventoCategoriaForm;
use App\Filament\Admin\Resources\EventoCategorias\Tables\EventoCategoriasTable;
use App\Filament\Resources\EventoCategorias\Schemas\EventoCategoriaForm as SchemasEventoCategoriaForm;
use App\Filament\Resources\EventoCategorias\Tables\EventoCategoriasTable as TablesEventoCategoriasTable;
use App\Models\EventoCategoria;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EventoCategoriaResource extends Resource
{
    protected static ?string $model = EventoCategoria::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     protected static string|UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?string $recordTitleAttribute = 'admin';

    public static function form(Schema $schema): Schema
    {
        return SchemasEventoCategoriaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesEventoCategoriasTable::configure($table);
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
            'index' => ListEventoCategorias::route('/'),
            'create' => CreateEventoCategoria::route('/create'),
            'edit' => EditEventoCategoria::route('/{record}/edit'),
        ];
    }
}

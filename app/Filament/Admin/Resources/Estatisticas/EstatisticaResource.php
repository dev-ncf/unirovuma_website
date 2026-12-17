<?php

namespace App\Filament\Admin\Resources\Estatisticas;

use App\Filament\Admin\Resources\Estatisticas\Pages\CreateEstatistica;
use App\Filament\Admin\Resources\Estatisticas\Pages\EditEstatistica;
use App\Filament\Admin\Resources\Estatisticas\Pages\ListEstatisticas;
use App\Filament\Admin\Resources\Estatisticas\Schemas\EstatisticaForm;
use App\Filament\Admin\Resources\Estatisticas\Tables\EstatisticasTable;
use App\Filament\Resources\Estatisticas\Schemas\EstatisticaForm as SchemasEstatisticaForm;
use App\Filament\Resources\Estatisticas\Tables\EstatisticasTable as TablesEstatisticasTable;
use App\Models\Estatistica;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EstatisticaResource extends Resource
{
    protected static ?string $model = Estatistica::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     protected static string|UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?string $recordTitleAttribute = 'admin';

    public static function form(Schema $schema): Schema
    {
        return SchemasEstatisticaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesEstatisticasTable::configure($table);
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
            'index' => ListEstatisticas::route('/'),
            'create' => CreateEstatistica::route('/create'),
            'edit' => EditEstatistica::route('/{record}/edit'),
        ];
    }
}

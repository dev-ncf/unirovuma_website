<?php

namespace App\Filament\Admin\Resources\UnidadeNoticias;

use App\Filament\Admin\Resources\UnidadeNoticias\Pages\CreateUnidadeNoticia;
use App\Filament\Admin\Resources\UnidadeNoticias\Pages\EditUnidadeNoticia;
use App\Filament\Admin\Resources\UnidadeNoticias\Pages\ListUnidadeNoticias;
use App\Filament\Admin\Resources\UnidadeNoticias\Schemas\UnidadeNoticiaForm;
use App\Filament\Admin\Resources\UnidadeNoticias\Tables\UnidadeNoticiasTable;
use App\Filament\Resources\UnidadeNoticias\Schemas\UnidadeNoticiaForm as SchemasUnidadeNoticiaForm;
use App\Filament\Resources\UnidadeNoticias\Tables\UnidadeNoticiasTable as TablesUnidadeNoticiasTable;
use App\Models\UnidadeNoticia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class UnidadeNoticiaResource extends Resource
{
    protected static ?string $model = UnidadeNoticia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     protected static string|UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?string $recordTitleAttribute = 'admin';

    public static function form(Schema $schema): Schema
    {
        return SchemasUnidadeNoticiaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesUnidadeNoticiasTable::configure($table);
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
            'index' => ListUnidadeNoticias::route('/'),
            'create' => CreateUnidadeNoticia::route('/create'),
            'edit' => EditUnidadeNoticia::route('/{record}/edit'),
        ];
    }
}

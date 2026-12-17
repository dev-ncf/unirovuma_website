<?php

namespace App\Filament\Admin\Resources\QuickLinks;

use App\Filament\Admin\Resources\QuickLinks\Pages\CreateQuickLink;
use App\Filament\Admin\Resources\QuickLinks\Pages\EditQuickLink;
use App\Filament\Admin\Resources\QuickLinks\Pages\ListQuickLinks;
use App\Filament\Admin\Resources\QuickLinks\Schemas\QuickLinkForm;
use App\Filament\Admin\Resources\QuickLinks\Tables\QuickLinksTable;
use App\Filament\Resources\QuickLinks\Schemas\QuickLinkForm as SchemasQuickLinkForm;
use App\Filament\Resources\QuickLinks\Tables\QuickLinksTable as TablesQuickLinksTable;
use App\Models\QuickLink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class QuickLinkResource extends Resource
{
    protected static ?string $model = QuickLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    
    protected static string|UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?string $recordTitleAttribute = 'admin';

    public static function form(Schema $schema): Schema
    {
        return SchemasQuickLinkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesQuickLinksTable::configure($table);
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
            'index' => ListQuickLinks::route('/'),
            'create' => CreateQuickLink::route('/create'),
            'edit' => EditQuickLink::route('/{record}/edit'),
        ];
    }
}

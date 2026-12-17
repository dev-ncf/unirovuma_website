<?php

namespace App\Filament\Admin\Resources\Slides;

use App\Filament\Admin\Resources\Slides\Pages\CreateSlide;
use App\Filament\Admin\Resources\Slides\Pages\EditSlide;
use App\Filament\Admin\Resources\Slides\Pages\ListSlides;
use App\Filament\Admin\Resources\Slides\Schemas\SlideForm;
use App\Filament\Admin\Resources\Slides\Tables\SlidesTable;
use App\Filament\Resources\Slides\Schemas\SlideForm as SchemasSlideForm;
use App\Filament\Resources\Slides\Tables\SlidesTable as TablesSlidesTable;
use App\Models\Slide;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SlideResource extends Resource
{
    protected static ?string $model = Slide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static string|UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?string $recordTitleAttribute = 'admin';

    public static function form(Schema $schema): Schema
    {
        return SchemasSlideForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesSlidesTable::configure($table);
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
            'index' => ListSlides::route('/'),
            'create' => CreateSlide::route('/create'),
            'edit' => EditSlide::route('/{record}/edit'),
        ];
    }
}

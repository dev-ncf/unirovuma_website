<?php

namespace App\Filament\Resources\Slides\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SlidesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('imagem')->disk('public')->label('Imagem'),
                TextColumn::make('titulo')->label('Título')->searchable(),
                TextColumn::make('subtitulo_destaque')->label('Subtítulo'),
                TextColumn::make('ordem')->sortable(),
                IconColumn::make('ativo')->boolean(),
            ])
            ->defaultSort('ordem')
            ->reorderable('ordem')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
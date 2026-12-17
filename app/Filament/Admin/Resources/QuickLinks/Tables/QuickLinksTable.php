<?php

namespace App\Filament\Resources\QuickLinks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuickLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titulo')->searchable(),
                TextColumn::make('subtitulo'),
                TextColumn::make('tema_cor')->badge(),
                TextColumn::make('ordem')->sortable(),
                IconColumn::make('ativo')->boolean(),
            ])
            ->defaultSort('ordem')
            ->reorderable('ordem')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
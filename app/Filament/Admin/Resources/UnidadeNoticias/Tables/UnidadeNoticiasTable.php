<?php

namespace App\Filament\Resources\UnidadeNoticias\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UnidadeNoticiasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('imagens')
                    ->label('Fotos')
                    ->disk('public')
                    ->circular()
                    ->stacked()
                    ->limit(3),
                TextColumn::make('titulo')->label('Título')->searchable()->limit(45),
                TextColumn::make('unidade.nome')->label('Unidade')->badge(),
                TextColumn::make('data')->label('Data')->date('d/m/Y')->sortable(),
                IconColumn::make('destaque')->boolean(),
                IconColumn::make('ativo')->boolean(),
            ])
            ->defaultSort('data', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
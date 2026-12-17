<?php

namespace App\Filament\Resources\InstitucionalIdentidades\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InstitucionalIdentidadesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('missao')->label('Missão')->limit(50),
                TextColumn::make('visao')->label('Visão')->limit(50),
            ])
            ->recordActions([EditAction::make()]);
    }
}
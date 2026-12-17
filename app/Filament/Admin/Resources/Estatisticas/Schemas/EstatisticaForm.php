<?php

namespace App\Filament\Resources\Estatisticas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EstatisticaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Indicador')
                ->columns(2)
                ->schema([
                    TextInput::make('valor')->label('Número / Valor')->placeholder('Ex: 16k+')->required(),
                    TextInput::make('label')->label('Descrição')->placeholder('Ex: Estudantes Efectivos')->required(),
                    Select::make('cor')
                        ->options(['orange' => 'Laranja', 'cyan' => 'Ciano', 'white' => 'Branco'])
                        ->default('white'),
                    TextInput::make('ordem')->numeric()->default(0),
                    Toggle::make('ativo')->default(true),
                ]),
        ]);
    }
}
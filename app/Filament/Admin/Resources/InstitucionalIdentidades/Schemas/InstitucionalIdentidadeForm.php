<?php

namespace App\Filament\Resources\InstitucionalIdentidades\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InstitucionalIdentidadeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Missão e Visão')
                ->schema([
                    Textarea::make('missao')->label('Missão')->rows(3)->required(),
                    Textarea::make('visao')->label('Visão')->rows(3)->required(),
                ]),

            Section::make('Valores')
                ->schema([
                    Repeater::make('valores')
                        ->schema([
                            TextInput::make('nome')->required(),
                            Toggle::make('destaque')->label('Destacar em Laranja')->default(false),
                        ])
                        ->columns(2),
                ]),
        ]);
    }
}
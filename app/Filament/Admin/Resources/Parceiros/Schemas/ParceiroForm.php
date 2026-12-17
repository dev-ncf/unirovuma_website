<?php

namespace App\Filament\Resources\Parceiros\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ParceiroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Parceiro Institucional')
                ->columns(2)
                ->schema([
                    TextInput::make('nome')->required(),
                    TextInput::make('url')->label('Site (opcional)')->url(),
                    FileUpload::make('logo')
                        ->label('Logotipo')
                        ->disk('public')
                        ->directory('parceiros')
                        ->image()
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('ordem')->numeric()->default(0),
                    Toggle::make('ativo')->default(true),
                ]),
        ]);
    }
}
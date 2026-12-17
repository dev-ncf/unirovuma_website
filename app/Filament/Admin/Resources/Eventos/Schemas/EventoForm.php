<?php

namespace App\Filament\Resources\Eventos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detalhes do Evento')
                ->columns(2)
                ->schema([
                    Select::make('categoria_id')
                        ->relationship('categoria', 'nome')
                        ->label('Categoria')
                        ->preload()
                        ->required(),
                    DatePicker::make('data_evento')->label('Data do Evento'),
                    TextInput::make('titulo')->required()->columnSpanFull(),
                    TextInput::make('url')->label('Link (opcional)'),
                    TextInput::make('ordem')->numeric()->default(0),
                    FileUpload::make('imagem')
                        ->disk('public')
                        ->directory('eventos')
                        ->image()
                        ->required()
                        ->columnSpanFull(),
                    Toggle::make('ativo')->default(true),
                ]),
        ]);
    }
}
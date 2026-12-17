<?php

namespace App\Filament\Resources\UnidadeNoticias\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UnidadeNoticiaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informações da Notícia')
                ->columns(2)
                ->schema([
                    Select::make('unidade_academica_id')
                        ->relationship('unidade', 'nome')
                        ->label('Unidade Académica')
                        ->searchable()
                        ->preload()
                        ->required(),

                    DatePicker::make('data')
                        ->label('Data de Publicação')
                        ->default(now())
                        ->required(),

                    TextInput::make('titulo')
                        ->label('Título')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    TextInput::make('categoria')
                        ->label('Categoria / Tag')
                        ->placeholder('Ex: Matemática, Governação'),

                    TextInput::make('autor')
                        ->label('Autor / Fonte')
                        ->placeholder("Ex: DTIC's"),

                    Textarea::make('resumo')
                        ->label('Resumo')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),

                    RichEditor::make('conteudo')
                        ->label('Conteúdo Completo (Detalhes)')
                        ->columnSpanFull(),

                    Toggle::make('destaque')
                        ->label('Exibir em Notícias Dinâmicas')
                        ->default(true),

                    Toggle::make('ativo')
                        ->label('Publicado')
                        ->default(true),
                ]),

            Section::make('Galeria de Imagens')
                ->schema([
                    FileUpload::make('imagens')
                        ->label('Imagens (a 1ª será a capa)')
                        ->disk('public')
                        ->directory('noticias')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->appendFiles()
                        ->panelLayout('grid')
                        ->maxFiles(10)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
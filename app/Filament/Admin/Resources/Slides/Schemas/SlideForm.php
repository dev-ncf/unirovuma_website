<?php

namespace App\Filament\Resources\Slides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Conteúdo do Slide')
                ->columns(2)
                ->schema([
                    TextInput::make('titulo')->label('Título')->required(),
                    TextInput::make('subtitulo_destaque')->label('Subtítulo em Destaque'),
                    Textarea::make('descricao')->label('Descrição')->rows(3)->columnSpanFull(),
                    TextInput::make('destaque_texto')->label('Texto de Destaque (ex: Prazo / Data)'),
                    TextInput::make('destaque_icone')->label('Ícone Lucide do Destaque')->placeholder('calendar, book-open'),
                ]),

            Section::make('Visual & Tag')
                ->columns(3)
                ->schema([
                    FileUpload::make('imagem')
                        ->label('Imagem de Fundo')
                        ->disk('public')
                        ->directory('slides')
                        ->image()
                        ->columnSpanFull(),
                    TextInput::make('badge_texto')->label('Texto da Tag'),
                    TextInput::make('badge_icone')->label('Ícone Lucide da Tag')->placeholder('file-text, mic-2'),
                    Select::make('badge_cor')
                        ->label('Cor da Tag')
                        ->options(['orange' => 'Laranja', 'yellow' => 'Amarelo', 'blue' => 'Azul'])
                        ->default('orange'),
                    Select::make('estilo_gradiente')
                        ->label('Estilo do Gradiente')
                        ->options([
                            'horizontal' => 'Lateral (Padrão)',
                            'vertical' => 'Vertical Escuro',
                            'vertical_erasmus' => 'Vertical Azul (Erasmus)',
                        ])
                        ->default('horizontal'),
                    TextInput::make('ordem')->numeric()->default(0),
                    Toggle::make('ativo')->default(true),
                ]),

            Section::make('Botões de Ação')
                ->schema([
                    Repeater::make('botoes')
                        ->label('Botões')
                        ->schema([
                            TextInput::make('texto')
                                ->label('Texto do Botão')
                                ->required(),

                            Select::make('tipo_destino')
                                ->label('Tipo de Destino')
                                ->options([
                                    'url' => 'Link / URL',
                                    'arquivo' => 'Arquivo (Upload)',
                                ])
                                ->default('url')
                                ->live()
                                ->afterStateUpdated(function (Set $set, ?string $state) {
                                    if ($state === 'arquivo') {
                                        $set('download', true);
                                        $set('url', null);
                                    } else {
                                        $set('arquivo', null);
                                    }
                                })
                                ->required(),

                            Select::make('cor')
                                ->label('Cor')
                                ->options([
                                    'orange' => 'Laranja',
                                    'green' => 'Verde',
                                    'blue' => 'Azul',
                                    'yellow' => 'Amarelo',
                                ])
                                ->default('orange'),

                            // Aparece quando Tipo = Link / URL
                            TextInput::make('url')
                                ->label('URL ou Rota')
                                ->placeholder('https://... ou /candidatura')
                                ->visible(fn (Get $get): bool => ($get('tipo_destino') ?? 'url') === 'url')
                                ->required(fn (Get $get): bool => ($get('tipo_destino') ?? 'url') === 'url')
                                ->columnSpan(2),

                            // Aparece quando Tipo = Arquivo (Upload)
                            FileUpload::make('arquivo')
                                ->label('Arquivo para Download (PDF, DOCX, etc.)')
                                ->disk('public')
                                ->directory('slides/arquivos')
                                ->preserveFilenames()
                                ->openable()
                                ->downloadable()
                                ->maxSize(10240) // 10 MB
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'image/*',
                                ])
                                ->visible(fn (Get $get): bool => $get('tipo_destino') === 'arquivo')
                                ->required(fn (Get $get): bool => $get('tipo_destino') === 'arquivo')
                                ->columnSpan(2),

                            TextInput::make('icone')
                                ->label('Ícone Lucide')
                                ->placeholder('external-link, file-text, download'),

                            Toggle::make('target_blank')->label('Abrir em Nova Aba')->default(false),
                            Toggle::make('download')->label('Forçar Download')->default(false),
                        ])
                        ->columns(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
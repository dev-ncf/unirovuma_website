<?php

namespace App\Filament\Resources\QuickLinks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class QuickLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Link Rápido')
                ->columns(2)
                ->schema([
                    TextInput::make('titulo')
                        ->label('Título')
                        ->required(),

                    TextInput::make('subtitulo')
                        ->label('Subtítulo'),

                    TextInput::make('icone')
                        ->label('Ícone Lucide')
                        ->placeholder('graduation-cap, contact-2, monitor, clipboard-list')
                        ->required(),

                    Select::make('tema_cor')
                        ->label('Tema / Cor')
                        ->options([
                            'blue' => 'Azul Institucional',
                            'cyan' => 'Ciano (EaD)',
                        ])
                        ->default('blue')
                        ->required(),

                    Select::make('tipo_destino')
                        ->label('Tipo de Destino')
                        ->options([
                            'url' => 'Link / URL / Rota',
                            'arquivo' => 'Arquivo (Upload)',
                        ])
                        ->default('url')
                        ->live()
                        ->afterStateUpdated(function (Set $set, ?string $state) {
                            if ($state === 'arquivo') {
                                $set('is_download', true);
                                $set('url', null);
                            } else {
                                $set('arquivo', null);
                            }
                        })
                        ->required()
                        ->columnSpanFull(),

                    // Exibido quando Tipo = URL / Rota
                    TextInput::make('url')
                        ->label('URL ou Rota')
                        ->placeholder('https://... ou /candidatura')
                        ->visible(fn (Get $get): bool => ($get('tipo_destino') ?? 'url') === 'url')
                        ->required(fn (Get $get): bool => ($get('tipo_destino') ?? 'url') === 'url')
                        ->columnSpanFull(),

                    // Exibido quando Tipo = Arquivo (Upload)
                    FileUpload::make('arquivo')
                        ->label('Arquivo para Download (PDF, DOCX, etc.)')
                        ->disk('public')
                        ->directory('quick-links')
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
                        ->columnSpanFull(),

                    TextInput::make('ordem')
                        ->numeric()
                        ->default(0),

                    Toggle::make('ativo')
                        ->label('Ativo')
                        ->default(true)
                        ->inline(false),

                    Toggle::make('is_download')
                        ->label('Forçar Download'),

                    Toggle::make('target_blank')
                        ->label('Abrir em Nova Aba'),
                ]),
        ]);
    }
}
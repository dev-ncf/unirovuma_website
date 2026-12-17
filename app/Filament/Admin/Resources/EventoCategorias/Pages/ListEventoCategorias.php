<?php

namespace App\Filament\Admin\Resources\EventoCategorias\Pages;

use App\Filament\Admin\Resources\EventoCategorias\EventoCategoriaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventoCategorias extends ListRecords
{
    protected static string $resource = EventoCategoriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

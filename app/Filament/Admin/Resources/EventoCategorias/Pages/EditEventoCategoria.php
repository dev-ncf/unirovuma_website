<?php

namespace App\Filament\Admin\Resources\EventoCategorias\Pages;

use App\Filament\Admin\Resources\EventoCategorias\EventoCategoriaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEventoCategoria extends EditRecord
{
    protected static string $resource = EventoCategoriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

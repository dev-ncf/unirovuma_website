<?php

namespace App\Filament\Admin\Resources\InstitucionalIdentidades\Pages;

use App\Filament\Admin\Resources\InstitucionalIdentidades\InstitucionalIdentidadeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInstitucionalIdentidade extends EditRecord
{
    protected static string $resource = InstitucionalIdentidadeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

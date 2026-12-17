<?php

namespace App\Filament\Admin\Resources\InstitucionalIdentidades\Pages;

use App\Filament\Admin\Resources\InstitucionalIdentidades\InstitucionalIdentidadeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInstitucionalIdentidades extends ListRecords
{
    protected static string $resource = InstitucionalIdentidadeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

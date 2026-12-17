<?php

namespace App\Filament\Admin\Resources\Parceiros\Pages;

use App\Filament\Admin\Resources\Parceiros\ParceiroResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParceiros extends ListRecords
{
    protected static string $resource = ParceiroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Admin\Resources\Estatisticas\Pages;

use App\Filament\Admin\Resources\Estatisticas\EstatisticaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEstatisticas extends ListRecords
{
    protected static string $resource = EstatisticaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

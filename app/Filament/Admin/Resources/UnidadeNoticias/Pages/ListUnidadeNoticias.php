<?php

namespace App\Filament\Admin\Resources\UnidadeNoticias\Pages;

use App\Filament\Admin\Resources\UnidadeNoticias\UnidadeNoticiaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUnidadeNoticias extends ListRecords
{
    protected static string $resource = UnidadeNoticiaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

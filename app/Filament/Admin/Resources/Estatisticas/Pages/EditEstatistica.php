<?php

namespace App\Filament\Admin\Resources\Estatisticas\Pages;

use App\Filament\Admin\Resources\Estatisticas\EstatisticaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEstatistica extends EditRecord
{
    protected static string $resource = EstatisticaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

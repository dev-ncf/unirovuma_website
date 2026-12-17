<?php

namespace App\Filament\Admin\Resources\Parceiros\Pages;

use App\Filament\Admin\Resources\Parceiros\ParceiroResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditParceiro extends EditRecord
{
    protected static string $resource = ParceiroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

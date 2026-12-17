<?php

namespace App\Filament\Admin\Resources\UnidadeNoticias\Pages;

use App\Filament\Admin\Resources\UnidadeNoticias\UnidadeNoticiaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUnidadeNoticia extends EditRecord
{
    protected static string $resource = UnidadeNoticiaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

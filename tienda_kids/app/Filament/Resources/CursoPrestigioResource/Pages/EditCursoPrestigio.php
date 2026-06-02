<?php

namespace App\Filament\Resources\CursoPrestigioResource\Pages;

use App\Filament\Resources\CursoPrestigioResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCursoPrestigio extends EditRecord
{
    protected static string $resource = CursoPrestigioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

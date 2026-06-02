<?php

namespace App\Filament\Resources\CursoPrestigioResource\Pages;

use App\Filament\Resources\CursoPrestigioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCursoPrestigios extends ListRecords
{
    protected static string $resource = CursoPrestigioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

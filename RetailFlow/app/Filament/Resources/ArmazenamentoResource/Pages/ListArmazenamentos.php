<?php

namespace App\Filament\Resources\ArmazenamentoResource\Pages;

use App\Filament\Resources\ArmazenamentoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListArmazenamentos extends ListRecords
{
    protected static string $resource = ArmazenamentoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

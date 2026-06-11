<?php

namespace App\Filament\Resources\ArmazenamentoResource\Pages;

use App\Filament\Resources\ArmazenamentoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditArmazenamento extends EditRecord
{
    protected static string $resource = ArmazenamentoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

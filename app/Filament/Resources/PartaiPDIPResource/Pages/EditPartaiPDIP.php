<?php

namespace App\Filament\Resources\PartaiPDIPResource\Pages;

use App\Filament\Resources\PartaiPDIPResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPartaiPDIP extends EditRecord
{
    protected static string $resource = PartaiPDIPResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

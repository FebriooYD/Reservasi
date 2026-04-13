<?php

namespace App\Filament\Resources\PartaiPanResource\Pages;

use App\Filament\Resources\PartaiPanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPartaiPan extends EditRecord
{
    protected static string $resource = PartaiPanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

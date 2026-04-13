<?php

namespace App\Filament\Resources\PartaiGerindraResource\Pages;

use App\Filament\Resources\PartaiGerindraResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPartaiGerindra extends EditRecord
{
    protected static string $resource = PartaiGerindraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

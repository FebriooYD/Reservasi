<?php

namespace App\Filament\Resources\PartaiPKBResource\Pages;

use App\Filament\Resources\PartaiPKBResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartaiPKBS extends ListRecords
{
    protected static string $resource = PartaiPKBResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

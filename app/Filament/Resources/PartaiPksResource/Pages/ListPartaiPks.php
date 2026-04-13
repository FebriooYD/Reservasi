<?php

namespace App\Filament\Resources\PartaiPksResource\Pages;

use App\Filament\Resources\PartaiPksResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartaiPks extends ListRecords
{
    protected static string $resource = PartaiPksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

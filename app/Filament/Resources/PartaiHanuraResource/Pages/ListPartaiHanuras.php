<?php

namespace App\Filament\Resources\PartaiHanuraResource\Pages;

use App\Filament\Resources\PartaiHanuraResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartaiHanuras extends ListRecords
{
    protected static string $resource = PartaiHanuraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

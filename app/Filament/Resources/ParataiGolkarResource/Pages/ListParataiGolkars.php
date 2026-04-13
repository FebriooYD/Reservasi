<?php

namespace App\Filament\Resources\ParataiGolkarResource\Pages;

use App\Filament\Resources\ParataiGolkarResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParataiGolkars extends ListRecords
{
    protected static string $resource = ParataiGolkarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah'),
        ];
    }

    
}

<?php

namespace App\Filament\Resources\ParataiGolkarResource\Pages;

use App\Filament\Resources\ParataiGolkarResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParataiGolkar extends EditRecord
{
    protected static string $resource = ParataiGolkarResource::class;
     public function getTitle(): string
    {
        return 'Perubahan Master Partai';
    }


      protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Simpan')->color('info'),
        
            Actions\DeleteAction::make()->label('Hapus')->color ('danger'),
            $this->getCancelFormAction()->label('Kembali')->color('primary'),
        ];
    }
}

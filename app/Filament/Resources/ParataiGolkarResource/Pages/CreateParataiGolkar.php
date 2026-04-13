<?php

namespace App\Filament\Resources\ParataiGolkarResource\Pages;

use App\Filament\Resources\ParataiGolkarResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateParataiGolkar extends CreateRecord
{
    protected static string $resource = ParataiGolkarResource::class;
    protected static ?string $pluralModelLabel = 'Master Partai';

    public function getTitle(): string
    {
        return 'Tambah Master Partai';
    }

    // Label Tombol Utama
    protected function getCreateFormActionLabel(): string
    {
        return 'Simpan Data';
    }

    // Label Tombol Simpan & Buat Lagi
    protected function getCreateAnotherFormActionLabel(): string
    {
        return 'Simpan & Tambah Baru';
    }

    // Label Tombol Batal
    protected function getCancelFormActionLabel(): string
    {
        return 'Kembali';
    }
    
    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()->label('Simpan'),
            $this->getCreateAnotherFormAction()->label('Simpan dan Buat Kembali'),
            $this->getCancelFormAction()->label('Kembali'),
        ];
    }
}

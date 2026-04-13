<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JadwalResource\Pages;
use App\Filament\Resources\JadwalResource\RelationManagers;
use App\Models\Jadwal;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JadwalResource extends Resource
{
    protected static ?string $model = Jadwal::class;

    protected static ?string $pluralLabel = 'Jadwal Kalender';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Master Kunjungan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama_partai')
                    ->Label('nama_partai')
                    ->Required()
                    ->MaxLength('100'),

                TextInput::make('perwakilan')
                    ->Label('perwakilan')
                    ->Required()
                    ->MaxLength('100'),

                TextInput::make('tanggal_kunjungan')
                    ->Label('tanggal_kunjungan')
                    ->Required()
                    ->MaxLength('100'),

                TextInput::make('jam_mulai')
                    ->Label('jam_mulai')
                    ->Required()
                    ->MaxLength('100'),

                TextInput::make('jam_selesai')
                    ->Label('jam_selesai')
                    ->Required()
                    ->MaxLength('100'),

                TextInput::make('warna_hex')
                    ->Label('warna_hex')
                    ->Required()
                    ->MaxLength('100'),

                TextInput::make('keterangan')
                    ->Label('keterangan')
                    ->Required()
                    ->MaxLength('100'),

                TextInput::make('status')
                    ->Label('status')
                    ->Required()
                    ->MaxLength('100'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_partai')
                    ->Label('nama_partai'),

                TextColumn::make('perwakilan')
                    ->Label('perwakilan'),

                TextColumn::make('tanggal_kunjungan')
                    ->Label('tanggal_kunjungan'),

                TextColumn::make('jam_mulai')
                    ->Label('jam_mulai'),

                TextColumn::make('jam_selesai')
                    ->Label('jam_selesai'),

                TextColumn::make('warna_hex')
                    ->Label('warna_hex'),


                TextColumn::make('keterangan')
                    ->Label('keterangan'),


                TextColumn::make('status')
                    ->Label('status'),


            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJadwals::route('/'),
            'create' => Pages\CreateJadwal::route('/create'),
            'edit' => Pages\EditJadwal::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartaiGerindraResource\Pages;
use App\Filament\Resources\PartaiGerindraResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Card;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PartaiGerindraResource extends Resource
{
    protected static ?string $model = User::class; // Tetap pakai model utama

    protected static ?string $navigationLabel = 'Partai GERINDRA'; // Nama di Sidebar
    protected static ?string $pluralModelLabel = 'Master Partai';
    protected static ?string $slug = 'Partai Gerindra'; // URL agar tidak bentrok
    protected static ?string $navigationGroup = 'Master Partai';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function getEloquentQuery(): Builder
    {
        // Karena modelnya sudah User, kita gunakan scope role() dari Spatie
        // Pastikan nama role di Shield adalah 'golkar' (huruf kecil)
        return parent::getEloquentQuery()
            ->role('gerindra'); 
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
              Card::make()->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Nama Lengkap Kader'),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->placeholder('alamat@email.com'),

                TextInput::make('nomor_telpon') // Sesuaikan dengan spasi di migrasi Anda
                    ->tel()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('Nomor Telepon'),

                TextInput::make('jabatan')
                    ->required()
                    ->placeholder('Misal: Ketua Umum / Anggota'),

                Select::make('jenis_kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ])
                    ->required()
                    ->native(false), // Membuat tampilan dropdown lebih modern
            ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
             TextColumn::make('name')
                ->searchable()
                ->sortable(),

                TextColumn::make('email')
                    ->copyable() // User bisa klik untuk copy email
                    ->searchable(),

                TextColumn::make('nomor_telpon')
                    ->label('No. Telp')
                    ->searchable(),

                TextColumn::make('jabatan')
                    ->badge() // Membuat tampilan jabatan seperti label/badge
                    ->color('info')
                    ->sortable(),

                TextColumn::make('jenis_kelamin')
                    ->sortable(),
                    Tables\Columns\TextColumn::make('roles.name')
                        ->badge()
                        ->label('Nama Partai')
                        ->color(fn (string $state): string => match (strtolower($state)) {
                            'pdip' => 'warning',
                        })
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
            'index' => Pages\ListPartaiGerindras::route('/'),
            'create' => Pages\CreatePartaiGerindra::route('/create'),
            'edit' => Pages\EditPartaiGerindra::route('/{record}/edit'),
        ];
    }
}

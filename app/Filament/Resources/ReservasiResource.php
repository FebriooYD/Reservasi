<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservasiResource\Pages;
use App\Models\Reservasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class ReservasiResource extends Resource
{
    protected static ?string $model = Reservasi::class;
    protected static ?string $pluralLabel = 'Reservasi';
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Master Reservasi';

    
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery();

        // 1. Jika Super Admin, tampilkan semua data
        if ($user->hasRole('super_admin')) {
            return $query;
        }

        // 2. Ambil semua nama role yang dimiliki user (misal: ['golkar', 'admin_partai'])
        $userRoles = $user->getRoleNames()->toArray(); 
        
        // Daftar partai yang valid sesuai dengan badge di UserResource Anda
        $listPartai = ['PKB', 'GERINDARA', 'PDIP', 'GOLKAR', 'PAN', 'PKS', 'HANURA'];

        // Cari apakah ada salah satu role user yang cocok dengan daftar partai
        $partaiUser = array_intersect($userRoles, $listPartai);

        if (!empty($partaiUser)) {
            // Filter tabel reservasi berdasarkan kolom nama_partai 
            // yang nilainya sama dengan nama role (misal: 'golkar')
            return $query->whereIn('nama_partai', $partaiUser);
        }

        // Jika user tidak punya role partai dan bukan super_admin, 
        // opsional: sembunyikan semua data atau biarkan kosong
        return $query->whereRaw('1 = 0'); 
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pemohon')
                    ->description('Data ini diisi oleh user melalui frontend.')
                    ->schema([
                        Forms\Components\TextInput::make('nama_pemohon')
                            ->disabled() // Admin tidak boleh ubah nama pemohon
                            ->label('Nama Pemohon'),

                        Forms\Components\TextInput::make('nomor_pemohon')
                            ->disabled()
                            ->label('Nomor WhatsApp'),

                        Forms\Components\TextInput::make('email_pemohon')
                            ->disabled()
                            ->label('Email'),

                        Forms\Components\Select::make('nama_partai')
                            ->options(\App\Models\Reservasi::getListPartai())
                            ->label('Partai Politik'),
                    ])->columns(2),

                Forms\Components\Section::make('Detail Kunjungan')
                    ->schema([
                        Forms\Components\DatePicker::make('tanggal_kunjungan')
                            ->disabled()
                            ->label('Tanggal'),

                        Forms\Components\TextInput::make('jam_kunjungan')
                            ->disabled()
                            ->label('Jam'),

                        FForms\Components\Select::make('ingin_bertemu')
                            ->options(\App\Models\Reservasi::getListPejabat())
                            ->label('Pejabat yang Dituju'),

                        Forms\Components\Textarea::make('topik_diskusi')
                            ->disabled()
                            ->label('Topik Diskusi')
                            ->columnSpanFull(),
                    ])->columns(3),

                Forms\Components\Section::make('Lampiran & Status')
                    ->schema([
                        Forms\Components\FileUpload::make('surat_izin_path')
                            ->label('Surat Izin Kunjungan')
                            ->directory('surat_reservasi')
                            ->openable()
                            ->downloadable()
                            ->disabled(), // Admin hanya boleh lihat/unduh

                        Forms\Components\Select::make('status')
                            ->options([
                                'Pending' => 'Pending',
                                'Setuju' => 'Disetujui',
                                'Tolak' => 'Ditolak',
                            ])
                            ->required()
                            ->native(false),

                        // Input Warna Hex (Gunakan ini untuk FullCalendar)
                        Forms\Components\ColorPicker::make('warna_hex')
                            ->label('Label Warna di Kalender')
                            ->helperText('Warna ini akan muncul di kalender jadwal depan.'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Setuju' => 'success',
                        'Tolak' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('nama_pemohon')
                    ->searchable()
                    ->label('Pemohon'),

                Tables\Columns\TextColumn::make('nama_partai')
                    ->label('Partai')
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->badge()
                    ->color(fn (string $state): string => match (strtoupper($state)) {
                        'PKB'      => 'success',
                        'GERINDRA' => 'slate',
                        'PDIP'     => 'danger',
                        'GOLKAR'   => 'warning',
                        'PAN'      => 'info',
                        'PKS'      => 'primary',
                        'HANURA'   => 'orange',
                        default    => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_kunjungan')
                    ->date()
                    ->label('Tanggal')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jam_kunjungan')
                    ->label('Jam'),

                Tables\Columns\TextColumn::make('ingin_bertemu')
                    ->label('Tujuan'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Setuju' => 'Disetujui',
                        'Tolak' => 'Ditolak',
                    ]),
            ])
            ->actions([
                // TOMBOL APPROVE (Cepat tanpa masuk halaman Edit)
                Action::make('Approve')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Reservasi $record) => $record->status === 'Pending')
                    ->action(function (Reservasi $record) {
                        $record->update(['status' => 'Setuju']);
                        Notification::make()
                            ->title('Reservasi Disetujui')
                            ->success()
                            ->send();
                    }),
                Action::make('Cancle')
                    ->icon('heroicon-s-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Reservasi $record) => $record->status === 'Pending')
                    ->action(function (Reservasi $record) {
                        $record->update(['status' => 'tolak']);
                        Notification::make()
                            ->title('Reservasi DiTolak')
                            ->success()
                            ->send();
                    }),

                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReservasis::route('/'),
            'create' => Pages\CreateReservasi::route('/create'),
            'edit' => Pages\EditReservasi::route('/{record}/edit'),
        ];
    }
}

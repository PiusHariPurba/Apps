<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Pengguna & Profil';

    protected static ?string $navigationLabel = 'Semua Pengguna';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    protected static ?string $recordTitleAttribute = 'name';

    // ─── Global Search ─────────────────────────────────────────────────────

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email', 'username', 'phone_number'];
    }

    public static function getGlobalSearchResultTitle(\Illuminate\Database\Eloquent\Model $record): string
    {
        return $record->name;
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Email'  => $record->email,
            'Role'   => ucfirst($record->role ?? 'client'),
            'Status' => ucfirst($record->status ?? 'active'),
        ];
    }

    // ─── Navigation Badge ──────────────────────────────────────────────────

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'active')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  FORM
    // ═══════════════════════════════════════════════════════════════════════

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Akun')
                ->description('Data utama akun pengguna.')
                ->icon('heroicon-o-user-circle')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('username')
                        ->label('Username')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->prefix('@')
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('phone_number')
                        ->label('Nomor Telepon')
                        ->tel()
                        ->maxLength(20)
                        ->columnSpan(1),
                ]),

            Forms\Components\Section::make('Password')
                ->description('Kosongkan jika tidak ingin mengubah password.')
                ->icon('heroicon-o-lock-closed')
                ->schema([
                    Forms\Components\TextInput::make('password')
                        ->label('Password Baru')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->minLength(8)
                        ->helperText('Minimal 8 karakter.'),
                ]),

            Forms\Components\Section::make('Peran & Status')
                ->description('Kontrol akses dan status pengguna.')
                ->icon('heroicon-o-shield-check')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('role')
                        ->label('Peran')
                        ->options([
                            'client'     => 'Client',
                            'freelancer' => 'Freelancer',
                        ])
                        ->required()
                        ->native(false)
                        ->columnSpan(1),

                    Forms\Components\Select::make('status')
                        ->label('Status Akun')
                        ->options([
                            'active'    => 'Active',
                            'suspended' => 'Suspended',
                        ])
                        ->default('active')
                        ->required()
                        ->native(false)
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('is_admin')
                        ->label('Hak Admin')
                        ->helperText('Admin dapat mengakses panel ini.')
                        ->inline(false)
                        ->columnSpan(2),
                ]),
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  TABLE
    // ═══════════════════════════════════════════════════════════════════════

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(fn (User $record): string =>
                        'https://ui-avatars.com/api/?name='.urlencode($record->name).'&background=6366f1&color=fff&size=64'
                    )
                    ->width(40)
                    ->height(40),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable()
                    ->description(fn (User $r): string => '@'.($r->username ?? '-')),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-envelope'),

                Tables\Columns\BadgeColumn::make('role')
                    ->label('Peran')
                    ->colors([
                        'primary' => 'freelancer',
                        'success' => 'client',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'active',
                        'danger'  => 'suspended',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\IconColumn::make('is_admin')
                    ->label('Admin')
                    ->boolean()
                    ->trueIcon('heroicon-o-shield-check')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('warning')
                    ->falseColor('gray'),

                Tables\Columns\TextColumn::make('tasks_count')
                    ->label('Task')
                    ->counts('tasks')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('offers_count')
                    ->label('Offer')
                    ->counts('offers')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Bergabung')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),
            ])

            ->defaultSort('created_at', 'desc')

            // ─── Filters ──────────────────────────────────────────────────
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Peran')
                    ->options([
                        'client'     => 'Client',
                        'freelancer' => 'Freelancer',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active'    => 'Active',
                        'suspended' => 'Suspended',
                    ])
                    ->native(false),

                Tables\Filters\TernaryFilter::make('is_admin')
                    ->label('Admin')
                    ->trueLabel('Admin saja')
                    ->falseLabel('Non-admin'),

                Tables\Filters\Filter::make('verified')
                    ->label('Email Terverifikasi')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('email_verified_at')),
            ])

            ->filtersLayout(Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(4)

            // ─── Row Actions ──────────────────────────────────────────────
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label(''),

                Tables\Actions\EditAction::make()
                    ->label(''),

                Tables\Actions\Action::make('toggleStatus')
                    ->label(fn (User $record): string => $record->status === 'active' ? 'Suspend' : 'Aktifkan')
                    ->icon(fn (User $record): string => $record->status === 'active' ? 'heroicon-o-no-symbol' : 'heroicon-o-check-circle')
                    ->color(fn (User $record): string => $record->status === 'active' ? 'danger' : 'success')
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => $record->status === 'active' ? 'Suspend Pengguna?' : 'Aktifkan Pengguna?')
                    ->modalDescription(fn (User $record): string => $record->status === 'active'
                        ? "Pengguna {$record->name} akan disuspend dan tidak bisa login."
                        : "Pengguna {$record->name} akan diaktifkan kembali."
                    )
                    ->action(function (User $record): void {
                        $newStatus = $record->status === 'active' ? 'suspended' : 'active';
                        $record->update(['status' => $newStatus]);

                        Notification::make()
                            ->title('Status diperbarui')
                            ->body("{$record->name} sekarang berstatus {$newStatus}.")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('toggleAdmin')
                    ->label(fn (User $record): string => $record->is_admin ? 'Cabut Admin' : 'Jadikan Admin')
                    ->icon(fn (User $record): string => $record->is_admin ? 'heroicon-o-shield-exclamation' : 'heroicon-o-shield-check')
                    ->color(fn (User $record): string => $record->is_admin ? 'warning' : 'primary')
                    ->requiresConfirmation()
                    ->hidden(fn (User $record): bool => $record->id === auth()->id())
                    ->action(function (User $record): void {
                        $record->update(['is_admin' => ! $record->is_admin]);

                        Notification::make()
                            ->title('Hak admin diperbarui')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make()
                    ->label('')
                    ->hidden(fn (User $record): bool => $record->is_admin),
            ])

            // ─── Bulk Actions ─────────────────────────────────────────────
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('suspend')
                        ->label('Suspend yang dipilih')
                        ->icon('heroicon-o-no-symbol')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'suspended']))
                        ->deselectRecordsAfterCompletion(),

                    Tables\Actions\BulkAction::make('activate')
                        ->label('Aktifkan yang dipilih')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'active']))
                        ->deselectRecordsAfterCompletion(),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])

            ->poll('30s')
            ->striped();
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  INFOLIST (View Page)
    // ═══════════════════════════════════════════════════════════════════════

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Profil Pengguna')
                ->columns(3)
                ->schema([
                    Infolists\Components\ImageEntry::make('avatar')
                        ->label('')
                        ->circular()
                        ->defaultImageUrl(fn (User $record): string =>
                            'https://ui-avatars.com/api/?name='.urlencode($record->name).'&background=6366f1&color=fff&size=128'
                        )
                        ->size(80)
                        ->columnSpan(1),

                    Infolists\Components\Group::make()
                        ->columnSpan(2)
                        ->schema([
                            Infolists\Components\TextEntry::make('name')
                                ->label('Nama Lengkap')
                                ->weight(FontWeight::Bold)
                                ->size(Infolists\Components\TextEntry\TextEntrySize::Large),

                            Infolists\Components\TextEntry::make('username')
                                ->label('Username')
                                ->prefix('@')
                                ->color('gray'),

                            Infolists\Components\TextEntry::make('email')
                                ->label('Email')
                                ->icon('heroicon-m-envelope')
                                ->copyable(),
                        ]),
                ]),

            Infolists\Components\Section::make('Detail Akun')
                ->columns(3)
                ->schema([
                    Infolists\Components\TextEntry::make('phone_number')
                        ->label('No. Telepon')
                        ->icon('heroicon-m-phone')
                        ->placeholder('—'),

                    Infolists\Components\BadgeEntry::make('role')
                        ->label('Peran')
                        ->colors([
                            'primary' => 'freelancer',
                            'success' => 'client',
                        ])
                        ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                    Infolists\Components\BadgeEntry::make('status')
                        ->label('Status')
                        ->colors([
                            'success' => 'active',
                            'danger'  => 'suspended',
                        ])
                        ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                    Infolists\Components\IconEntry::make('is_admin')
                        ->label('Admin')
                        ->boolean()
                        ->trueIcon('heroicon-o-shield-check')
                        ->falseIcon('heroicon-o-minus-circle'),

                    Infolists\Components\TextEntry::make('email_verified_at')
                        ->label('Verifikasi Email')
                        ->dateTime('d M Y H:i')
                        ->placeholder('Belum Diverifikasi'),

                    Infolists\Components\TextEntry::make('created_at')
                        ->label('Bergabung')
                        ->dateTime('d M Y H:i'),
                ]),

            Infolists\Components\Section::make('Statistik')
                ->columns(3)
                ->schema([
                    Infolists\Components\TextEntry::make('tasks_count')
                        ->label('Total Task')
                        ->state(fn (User $r) => $r->tasks()->count())
                        ->badge()
                        ->color('info'),

                    Infolists\Components\TextEntry::make('offers_count')
                        ->label('Total Offer')
                        ->state(fn (User $r) => $r->offers()->count())
                        ->badge()
                        ->color('primary'),

                    Infolists\Components\TextEntry::make('freelancer_profile.rating')
                        ->label('Rating Freelancer')
                        ->placeholder('—')
                        ->formatStateUsing(fn ($state) => $state ? "⭐ {$state}" : '—'),
                ]),
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  PAGES
    // ═══════════════════════════════════════════════════════════════════════

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view'   => Pages\ViewUser::route('/{record}'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount(['tasks', 'offers']);
    }
}

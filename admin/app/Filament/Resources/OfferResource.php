<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OfferResource\Pages;
use App\Models\Offer;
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

class OfferResource extends Resource
{
    protected static ?string $model = Offer::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationGroup = 'Marketplace';

    protected static ?string $navigationLabel = 'Penawaran';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Penawaran';

    protected static ?string $pluralModelLabel = 'Penawaran';

    public static function getNavigationBadge(): ?string
    {
        return (string) Offer::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  FORM
    // ═══════════════════════════════════════════════════════════════════════

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Penawaran')
                ->icon('heroicon-o-paper-airplane')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('task_id')
                        ->label('Task')
                        ->relationship('task', 'title')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(2),

                    Forms\Components\Select::make('freelancer_id')
                        ->label('Freelancer')
                        ->relationship('freelancer', 'name', fn (Builder $q) => $q->where('role', 'freelancer'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(2),

                    Forms\Components\Textarea::make('cover_letter')
                        ->label('Cover Letter')
                        ->required()
                        ->rows(4)
                        ->columnSpan(2),

                    Forms\Components\TextInput::make('price')
                        ->label('Harga Penawaran')
                        ->numeric()
                        ->prefix('Rp')
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('duration_days')
                        ->label('Durasi (Hari)')
                        ->numeric()
                        ->required()
                        ->suffix('hari')
                        ->columnSpan(1),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'pending'   => 'Pending',
                            'accepted'  => 'Accepted',
                            'rejected'  => 'Rejected',
                            'withdrawn' => 'Withdrawn',
                        ])
                        ->default('pending')
                        ->required()
                        ->native(false)
                        ->columnSpan(1),
                ]),

            Forms\Components\Section::make('Progres Pengerjaan')
                ->icon('heroicon-o-chart-bar')
                ->columns(2)
                ->collapsed()
                ->schema([
                    Forms\Components\TextInput::make('progress_percent')
                        ->label('Progres (%)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->suffix('%')
                        ->columnSpan(1),

                    Forms\Components\Select::make('work_status')
                        ->label('Status Kerja')
                        ->options([
                            'on_track'    => 'On Track',
                            'in_progress' => 'In Progress',
                            'revision'    => 'Revision',
                            'completed'   => 'Completed',
                        ])
                        ->native(false)
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('progress_notes')
                        ->label('Catatan Progres')
                        ->rows(3)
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
                Tables\Columns\TextColumn::make('task.title')
                    ->label('Task')
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn (Offer $r): string => $r->task?->title ?? ''),

                Tables\Columns\TextColumn::make('freelancer.name')
                    ->label('Freelancer')
                    ->searchable()
                    ->icon('heroicon-m-user'),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->formatStateUsing(fn (float $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('duration_days')
                    ->label('Durasi')
                    ->suffix(' hari')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'accepted',
                        'danger'  => 'rejected',
                        'gray'    => 'withdrawn',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\TextColumn::make('progress_percent')
                    ->label('Progres')
                    ->suffix('%')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 80 => 'success',
                        $state >= 50 => 'warning',
                        default      => 'gray',
                    })
                    ->visible(fn (Offer $r): bool => $r->status === 'accepted'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),
            ])

            ->defaultSort('created_at', 'desc')

            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending'   => 'Pending',
                        'accepted'  => 'Accepted',
                        'rejected'  => 'Rejected',
                        'withdrawn' => 'Withdrawn',
                    ])
                    ->native(false),
            ])

            ->filtersLayout(Tables\Enums\FiltersLayout::AboveContent)

            ->actions([
                Tables\Actions\ViewAction::make()->label(''),
                Tables\Actions\EditAction::make()->label(''),

                Tables\Actions\Action::make('accept')
                    ->label('Terima')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->hidden(fn (Offer $r): bool => $r->status !== 'pending')
                    ->action(function (Offer $record): void {
                        $record->update(['status' => 'accepted']);
                        $record->task?->update(['status' => 'in_progress']);

                        Notification::make()
                            ->title('Offer diterima')
                            ->body("Task \"{$record->task?->title}\" sekarang in progress.")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->hidden(fn (Offer $r): bool => $r->status !== 'pending')
                    ->action(function (Offer $record): void {
                        $record->update(['status' => 'rejected']);

                        Notification::make()
                            ->title('Offer ditolak')
                            ->warning()
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make()->label(''),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])

            ->striped();
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  INFOLIST
    // ═══════════════════════════════════════════════════════════════════════

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Penawaran')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('task.title')
                        ->label('Task')
                        ->weight(FontWeight::Bold)
                        ->columnSpan(2),

                    Infolists\Components\TextEntry::make('freelancer.name')
                        ->label('Freelancer')
                        ->icon('heroicon-m-user'),

                    Infolists\Components\BadgeEntry::make('status')
                        ->label('Status')
                        ->colors([
                            'warning' => 'pending',
                            'success' => 'accepted',
                            'danger'  => 'rejected',
                            'gray'    => 'withdrawn',
                        ]),

                    Infolists\Components\TextEntry::make('price')
                        ->label('Harga')
                        ->formatStateUsing(fn (float $state): string => 'Rp '.number_format($state, 0, ',', '.')),

                    Infolists\Components\TextEntry::make('duration_days')
                        ->label('Durasi')
                        ->suffix(' hari'),

                    Infolists\Components\TextEntry::make('cover_letter')
                        ->label('Cover Letter')
                        ->columnSpan(2),
                ]),

            Infolists\Components\Section::make('Progres')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('progress_percent')
                        ->label('Persentase')
                        ->suffix('%')
                        ->badge()
                        ->color(fn ($state): string => $state >= 80 ? 'success' : ($state >= 50 ? 'warning' : 'gray')),

                    Infolists\Components\BadgeEntry::make('work_status')
                        ->label('Status Kerja')
                        ->colors([
                            'info'    => 'on_track',
                            'warning' => 'in_progress',
                            'danger'  => 'revision',
                            'success' => 'completed',
                        ]),

                    Infolists\Components\TextEntry::make('progress_notes')
                        ->label('Catatan')
                        ->columnSpan(2)
                        ->placeholder('—'),

                    Infolists\Components\TextEntry::make('progress_updated_at')
                        ->label('Update Terakhir')
                        ->dateTime('d M Y H:i')
                        ->placeholder('—'),
                ]),
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  PAGES
    // ═══════════════════════════════════════════════════════════════════════

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOffers::route('/'),
            'create' => Pages\CreateOffer::route('/create'),
            'view'   => Pages\ViewOffer::route('/{record}'),
            'edit'   => Pages\EditOffer::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['task', 'freelancer']);
    }
}

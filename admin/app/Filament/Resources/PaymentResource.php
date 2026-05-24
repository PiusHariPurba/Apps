<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Notification;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Pembayaran';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Pembayaran';

    protected static ?string $pluralModelLabel = 'Pembayaran';

    public static function getNavigationBadge(): ?string
    {
        return (string) Payment::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = Payment::where('status', 'pending')->count();
        return $count > 0 ? 'warning' : 'success';
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  FORM
    // ═══════════════════════════════════════════════════════════════════════

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Pembayaran')
                ->icon('heroicon-o-banknotes')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('task_id')
                        ->label('Task')
                        ->relationship('task', 'title')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(2),

                    Forms\Components\Select::make('offer_id')
                        ->label('Offer')
                        ->relationship('offer', 'id')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\Select::make('client_id')
                        ->label('Client')
                        ->relationship('client', 'name', fn (Builder $q) => $q->where('role', 'client'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\Select::make('freelancer_id')
                        ->label('Freelancer')
                        ->relationship('freelancer', 'name', fn (Builder $q) => $q->where('role', 'freelancer'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('amount')
                        ->label('Jumlah')
                        ->numeric()
                        ->prefix('Rp')
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\Select::make('payment_method')
                        ->label('Metode Pembayaran')
                        ->options([
                            'bank_transfer' => 'Transfer Bank',
                            'e-wallet'      => 'E-Wallet',
                            'credit_card'   => 'Kartu Kredit',
                            'qris'          => 'QRIS',
                            'other'         => 'Lainnya',
                        ])
                        ->native(false)
                        ->columnSpan(1),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'pending'  => 'Pending',
                            'verified' => 'Verified',
                            'failed'   => 'Failed',
                            'refunded' => 'Refunded',
                        ])
                        ->default('pending')
                        ->required()
                        ->native(false)
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('notes')
                        ->label('Catatan')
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
                    ->limit(35),

                Tables\Columns\TextColumn::make('client.name')
                    ->label('Client')
                    ->searchable()
                    ->icon('heroicon-m-user'),

                Tables\Columns\TextColumn::make('freelancer.name')
                    ->label('Freelancer')
                    ->searchable()
                    ->icon('heroicon-m-user'),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->formatStateUsing(fn (float $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->weight(FontWeight::Bold),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'bank_transfer' => 'Transfer Bank',
                        'e-wallet'      => 'E-Wallet',
                        'credit_card'   => 'Kartu Kredit',
                        'qris'          => 'QRIS',
                        default         => $state ?? '—',
                    }),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'verified',
                        'danger'  => 'failed',
                        'info'    => 'refunded',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\ImageColumn::make('proof_image')
                    ->label('Bukti')
                    ->disk('public')
                    ->size(40)
                    ->circular(false)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('verified_at')
                    ->label('Diverifikasi')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('—')
                    ->toggleable(),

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
                        'pending'  => 'Pending',
                        'verified' => 'Verified',
                        'failed'   => 'Failed',
                        'refunded' => 'Refunded',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Metode')
                    ->options([
                        'bank_transfer' => 'Transfer Bank',
                        'e-wallet'      => 'E-Wallet',
                        'credit_card'   => 'Kartu Kredit',
                        'qris'          => 'QRIS',
                    ])
                    ->native(false),
            ])

            ->filtersLayout(Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(2)

            ->actions([
                Tables\Actions\ViewAction::make()->label(''),

                // ── Verifikasi Pembayaran ──────────────────────────────────
                Tables\Actions\Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-shield-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran?')
                    ->modalDescription(fn (Payment $r): string =>
                        "Verifikasi pembayaran Rp ".number_format($r->amount, 0, ',', '.')." dari {$r->client?->name} untuk task \"{$r->task?->title}\"?"
                    )
                    ->hidden(fn (Payment $r): bool => $r->status !== 'pending')
                    ->action(function (Payment $record): void {
                        if ($record->status !== 'pending') {
                            FilamentNotification::make()
                                ->title('Pembayaran sudah diproses')
                                ->warning()
                                ->send();
                            return;
                        }

                        $record->update([
                            'status'      => 'verified',
                            'verified_at' => now(),
                        ]);

                        // Notifikasi ke client
                        if ($record->client_id) {
                            Notification::send(
                                userId: $record->client_id,
                                type:   'payment_verified',
                                title:  'Pembayaran Terverifikasi ✅',
                                body:   "Pembayaran untuk task \"{$record->task?->title}\" telah diverifikasi oleh admin.",
                                data:   ['task_id' => $record->task_id, 'payment_id' => $record->id],
                            );
                        }

                        // Notifikasi ke freelancer
                        $freelancerId = $record->task?->acceptedOffer?->freelancer_id ?? $record->freelancer_id;
                        if ($freelancerId) {
                            Notification::send(
                                userId: $freelancerId,
                                type:   'payment_verified',
                                title:  'Dana Sudah Dicairkan 💰',
                                body:   "Pembayaran untuk task \"{$record->task?->title}\" telah diverifikasi. Dana akan segera diterima.",
                                data:   ['task_id' => $record->task_id, 'payment_id' => $record->id],
                            );
                        }

                        FilamentNotification::make()
                            ->title('Pembayaran berhasil diverifikasi')
                            ->body("Notifikasi dikirim ke client dan freelancer.")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('refund')
                    ->label('Refund')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->hidden(fn (Payment $r): bool => $r->status !== 'verified')
                    ->action(function (Payment $record): void {
                        $record->update(['status' => 'refunded']);

                        FilamentNotification::make()
                            ->title('Pembayaran di-refund')
                            ->warning()
                            ->send();
                    }),

                Tables\Actions\EditAction::make()->label(''),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('verifyAll')
                        ->label('Verifikasi Semua')
                        ->icon('heroicon-o-shield-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records): void {
                            $records
                                ->where('status', 'pending')
                                ->each(fn (Payment $p) => $p->update([
                                    'status'      => 'verified',
                                    'verified_at' => now(),
                                ]));
                        }),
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
            Infolists\Components\Section::make('Pembayaran')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('task.title')
                        ->label('Task')
                        ->weight(FontWeight::Bold)
                        ->columnSpan(2),

                    Infolists\Components\TextEntry::make('client.name')
                        ->label('Client')
                        ->icon('heroicon-m-user'),

                    Infolists\Components\TextEntry::make('freelancer.name')
                        ->label('Freelancer')
                        ->icon('heroicon-m-user'),

                    Infolists\Components\TextEntry::make('amount')
                        ->label('Jumlah')
                        ->formatStateUsing(fn (float $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                        ->weight(FontWeight::Bold),

                    Infolists\Components\TextEntry::make('payment_method')
                        ->label('Metode Pembayaran')
                        ->badge()
                        ->color('gray'),

                    Infolists\Components\BadgeEntry::make('status')
                        ->label('Status')
                        ->colors([
                            'warning' => 'pending',
                            'success' => 'verified',
                            'danger'  => 'failed',
                            'info'    => 'refunded',
                        ]),

                    Infolists\Components\TextEntry::make('verified_at')
                        ->label('Waktu Verifikasi')
                        ->dateTime('d M Y H:i')
                        ->placeholder('Belum Diverifikasi'),

                    Infolists\Components\ImageEntry::make('proof_image')
                        ->label('Bukti Pembayaran')
                        ->disk('public')
                        ->columnSpan(2)
                        ->height(200),

                    Infolists\Components\TextEntry::make('notes')
                        ->label('Catatan')
                        ->columnSpan(2)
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
            'index'  => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view'   => Pages\ViewPayment::route('/{record}'),
            'edit'   => Pages\EditPayment::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['task', 'client', 'freelancer']);
    }
}

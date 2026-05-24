<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Ulasan';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Ulasan';

    protected static ?string $pluralModelLabel = 'Ulasan';

    // ═══════════════════════════════════════════════════════════════════════
    //  FORM
    // ═══════════════════════════════════════════════════════════════════════

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Ulasan')
                ->icon('heroicon-o-star')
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

                    Forms\Components\Select::make('reviewer_role')
                        ->label('Peran Pengulas')
                        ->options([
                            'client'     => 'Client (review freelancer)',
                            'freelancer' => 'Freelancer (review client)',
                        ])
                        ->required()
                        ->native(false)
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

                    Forms\Components\Select::make('rating')
                        ->label('Rating')
                        ->options([
                            1 => '⭐ 1 – Sangat Buruk',
                            2 => '⭐⭐ 2 – Buruk',
                            3 => '⭐⭐⭐ 3 – Cukup',
                            4 => '⭐⭐⭐⭐ 4 – Baik',
                            5 => '⭐⭐⭐⭐⭐ 5 – Sangat Baik',
                        ])
                        ->required()
                        ->native(false)
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('comment')
                        ->label('Komentar')
                        ->rows(4)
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

                Tables\Columns\BadgeColumn::make('reviewer_role')
                    ->label('Dari')
                    ->colors([
                        'primary' => 'client',
                        'info'    => 'freelancer',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\TextColumn::make('client.name')
                    ->label('Client')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('freelancer.name')
                    ->label('Freelancer')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn (int $state): string => str_repeat('⭐', $state)." ({$state}/5)")
                    ->sortable(),

                Tables\Columns\TextColumn::make('comment')
                    ->label('Komentar')
                    ->limit(60)
                    ->tooltip(fn (Review $r): ?string => $r->comment),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ditulis')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),
            ])

            ->defaultSort('created_at', 'desc')

            ->filters([
                Tables\Filters\SelectFilter::make('reviewer_role')
                    ->label('Peran Pengulas')
                    ->options([
                        'client'     => 'Client',
                        'freelancer' => 'Freelancer',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('rating')
                    ->label('Rating')
                    ->options([
                        5 => '⭐⭐⭐⭐⭐ 5',
                        4 => '⭐⭐⭐⭐ 4',
                        3 => '⭐⭐⭐ 3',
                        2 => '⭐⭐ 2',
                        1 => '⭐ 1',
                    ])
                    ->native(false),
            ])

            ->filtersLayout(Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(2)

            ->actions([
                Tables\Actions\ViewAction::make()->label(''),
                Tables\Actions\EditAction::make()->label(''),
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
            Infolists\Components\Section::make('Ulasan')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('task.title')
                        ->label('Task')
                        ->weight(FontWeight::Bold)
                        ->columnSpan(2),

                    Infolists\Components\BadgeEntry::make('reviewer_role')
                        ->label('Peran Pengulas')
                        ->colors([
                            'primary' => 'client',
                            'info'    => 'freelancer',
                        ]),

                    Infolists\Components\TextEntry::make('rating')
                        ->label('Rating')
                        ->formatStateUsing(fn (int $state): string => str_repeat('⭐', $state)." ({$state}/5)"),

                    Infolists\Components\TextEntry::make('client.name')
                        ->label('Client')
                        ->icon('heroicon-m-user'),

                    Infolists\Components\TextEntry::make('freelancer.name')
                        ->label('Freelancer')
                        ->icon('heroicon-m-user'),

                    Infolists\Components\TextEntry::make('comment')
                        ->label('Komentar')
                        ->columnSpan(2)
                        ->placeholder('—'),

                    Infolists\Components\TextEntry::make('created_at')
                        ->label('Ditulis pada')
                        ->dateTime('d M Y H:i'),
                ]),
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  PAGES
    // ═══════════════════════════════════════════════════════════════════════

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'view'   => Pages\ViewReview::route('/{record}'),
            'edit'   => Pages\EditReview::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['task', 'client', 'freelancer']);
    }
}

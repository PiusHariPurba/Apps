<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaskResource\Pages;
use App\Models\Task;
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

class TaskResource extends Resource
{
    protected static ?string $model = Task::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Marketplace';

    protected static ?string $navigationLabel = 'Task';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Task';

    protected static ?string $pluralModelLabel = 'Task';

    protected static ?string $recordTitleAttribute = 'title';

    // ─── Global Search ─────────────────────────────────────────────────────

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'description', 'category'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Client'   => $record->client?->name ?? '—',
            'Kategori' => $record->category ?? '—',
            'Status'   => ucfirst($record->status),
        ];
    }

    // ─── Navigation Badge ──────────────────────────────────────────────────

    public static function getNavigationBadge(): ?string
    {
        return (string) Task::where('status', 'open')->count();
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
            Forms\Components\Section::make('Informasi Task')
                ->icon('heroicon-o-document-text')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Task')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(2),

                    Forms\Components\Textarea::make('description')
                        ->label('Deskripsi')
                        ->required()
                        ->rows(4)
                        ->columnSpan(2),

                    Forms\Components\Select::make('category')
                        ->label('Kategori')
                        ->options([
                            'Web Development'      => 'Web Development',
                            'Mobile Development'   => 'Mobile Development',
                            'UI/UX Design'         => 'UI/UX Design',
                            'Graphic Design'       => 'Graphic Design',
                            'Data Science'         => 'Data Science',
                            'Machine Learning'     => 'Machine Learning',
                            'Content Writing'      => 'Content Writing',
                            'Digital Marketing'    => 'Digital Marketing',
                            'Video Editing'        => 'Video Editing',
                            'Photography'          => 'Photography',
                            'Translation'          => 'Translation',
                            'Accounting'           => 'Accounting',
                            'Other'                => 'Other',
                        ])
                        ->searchable()
                        ->native(false)
                        ->columnSpan(1),

                    Forms\Components\Select::make('client_id')
                        ->label('Client')
                        ->relationship('client', 'name', fn (Builder $query) => $query->where('role', 'client'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(1),
                ]),

            Forms\Components\Section::make('Budget & Deadline')
                ->icon('heroicon-o-currency-dollar')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('budget_min')
                        ->label('Budget Min')
                        ->numeric()
                        ->prefix('Rp')
                        ->placeholder('0'),

                    Forms\Components\TextInput::make('budget_max')
                        ->label('Budget Max')
                        ->numeric()
                        ->prefix('Rp')
                        ->placeholder('0'),

                    Forms\Components\DatePicker::make('deadline')
                        ->label('Deadline')
                        ->native(false)
                        ->displayFormat('d M Y'),
                ]),

            Forms\Components\Section::make('Skills & Status')
                ->icon('heroicon-o-tag')
                ->columns(2)
                ->schema([
                    Forms\Components\TagsInput::make('required_skills')
                        ->label('Skill yang Dibutuhkan')
                        ->placeholder('Tambah skill...')
                        ->columnSpan(1),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'open'        => 'Open',
                            'in_progress' => 'In Progress',
                            'completed'   => 'Completed',
                            'cancelled'   => 'Cancelled',
                        ])
                        ->default('open')
                        ->required()
                        ->native(false)
                        ->columnSpan(1),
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
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(fn (Task $r): string => $r->title)
                    ->description(fn (Task $r): string => $r->category ?? '—'),

                Tables\Columns\TextColumn::make('client.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-m-user'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'open',
                        'warning' => 'in_progress',
                        'primary' => 'completed',
                        'danger'  => 'cancelled',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open'        => 'Open',
                        'in_progress' => 'In Progress',
                        'completed'   => 'Completed',
                        'cancelled'   => 'Cancelled',
                        default       => ucfirst($state),
                    }),

                Tables\Columns\TextColumn::make('budget_min')
                    ->label('Budget')
                    ->formatStateUsing(fn (Task $r): string => $r->budget_range)
                    ->sortable(),

                Tables\Columns\TextColumn::make('deadline')
                    ->label('Deadline')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn (Task $r): string => $r->deadline?->isPast() && $r->status !== 'completed' ? 'danger' : 'gray'),

                Tables\Columns\TextColumn::make('offers_count')
                    ->label('Offers')
                    ->counts('offers')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),
            ])

            ->defaultSort('created_at', 'desc')

            // ─── Filters ──────────────────────────────────────────────────
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'open'        => 'Open',
                        'in_progress' => 'In Progress',
                        'completed'   => 'Completed',
                        'cancelled'   => 'Cancelled',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'Web Development'    => 'Web Development',
                        'Mobile Development' => 'Mobile Development',
                        'UI/UX Design'       => 'UI/UX Design',
                        'Graphic Design'     => 'Graphic Design',
                        'Data Science'       => 'Data Science',
                        'Content Writing'    => 'Content Writing',
                        'Digital Marketing'  => 'Digital Marketing',
                        'Other'              => 'Other',
                    ])
                    ->native(false),

                Tables\Filters\Filter::make('overdue')
                    ->label('Sudah Lewat Deadline')
                    ->query(fn (Builder $q) => $q->whereDate('deadline', '<', now())->whereNotIn('status', ['completed', 'cancelled'])),

                Tables\Filters\Filter::make('no_offers')
                    ->label('Belum Ada Offer')
                    ->query(fn (Builder $q) => $q->doesntHave('offers')),
            ])

            ->filtersLayout(Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(4)

            // ─── Actions ──────────────────────────────────────────────────
            ->actions([
                Tables\Actions\ViewAction::make()->label(''),
                Tables\Actions\EditAction::make()->label(''),

                Tables\Actions\Action::make('changeStatus')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->label('Status Baru')
                            ->options([
                                'open'        => 'Open',
                                'in_progress' => 'In Progress',
                                'completed'   => 'Completed',
                                'cancelled'   => 'Cancelled',
                            ])
                            ->required()
                            ->native(false),
                    ])
                    ->action(function (Task $record, array $data): void {
                        $record->update(['status' => $data['status']]);
                        Notification::make()
                            ->title('Status task diperbarui')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make()->label(''),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('markCompleted')
                        ->label('Tandai Selesai')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'completed'])),

                    Tables\Actions\BulkAction::make('markCancelled')
                        ->label('Batalkan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'cancelled'])),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])

            ->poll('60s')
            ->striped();
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  INFOLIST
    // ═══════════════════════════════════════════════════════════════════════

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Detail Task')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('title')
                        ->label('Judul')
                        ->weight(FontWeight::Bold)
                        ->columnSpan(2),

                    Infolists\Components\TextEntry::make('description')
                        ->label('Deskripsi')
                        ->markdown()
                        ->columnSpan(2),

                    Infolists\Components\TextEntry::make('category')
                        ->label('Kategori')
                        ->badge()
                        ->color('primary'),

                    Infolists\Components\BadgeEntry::make('status')
                        ->label('Status')
                        ->colors([
                            'success' => 'open',
                            'warning' => 'in_progress',
                            'primary' => 'completed',
                            'danger'  => 'cancelled',
                        ]),

                    Infolists\Components\TextEntry::make('client.name')
                        ->label('Client')
                        ->icon('heroicon-m-user'),

                    Infolists\Components\TextEntry::make('deadline')
                        ->label('Deadline')
                        ->date('d M Y'),

                    Infolists\Components\TextEntry::make('budget_min')
                        ->label('Budget')
                        ->state(fn (Task $r): string => $r->budget_range),

                    Infolists\Components\TextEntry::make('required_skills')
                        ->label('Skill')
                        ->badge()
                        ->separator(',')
                        ->color('gray'),
                ]),

            Infolists\Components\Section::make('Statistik')
                ->columns(3)
                ->schema([
                    Infolists\Components\TextEntry::make('offers_count')
                        ->label('Total Offer')
                        ->state(fn (Task $r) => $r->offers()->count())
                        ->badge()
                        ->color('info'),

                    Infolists\Components\TextEntry::make('accepted_offer')
                        ->label('Freelancer')
                        ->state(fn (Task $r) => $r->acceptedOffer?->freelancer?->name ?? '—'),

                    Infolists\Components\TextEntry::make('payment_status')
                        ->label('Pembayaran')
                        ->state(fn (Task $r) => $r->payment?->status ?? '—')
                        ->badge(),
                ]),
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    //  PAGES
    // ═══════════════════════════════════════════════════════════════════════

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTasks::route('/'),
            'create' => Pages\CreateTask::route('/create'),
            'view'   => Pages\ViewTask::route('/{record}'),
            'edit'   => Pages\EditTask::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['client'])
            ->withCount('offers');
    }
}

<?php

namespace App\Filament\Resources\TaskResource\Pages;

use App\Filament\Resources\TaskResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListTasks extends ListRecords
{
    protected static string $resource = TaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Task')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua')
                ->badge(fn () => \App\Models\Task::count()),

            'open' => Tab::make('Open')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'open'))
                ->badge(fn () => \App\Models\Task::where('status', 'open')->count())
                ->badgeColor('success'),

            'in_progress' => Tab::make('In Progress')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'in_progress'))
                ->badge(fn () => \App\Models\Task::where('status', 'in_progress')->count())
                ->badgeColor('warning'),

            'completed' => Tab::make('Completed')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'completed'))
                ->badge(fn () => \App\Models\Task::where('status', 'completed')->count())
                ->badgeColor('primary'),

            'cancelled' => Tab::make('Cancelled')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'cancelled'))
                ->badge(fn () => \App\Models\Task::where('status', 'cancelled')->count())
                ->badgeColor('danger'),
        ];
    }
}

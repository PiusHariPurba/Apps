<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Pengguna')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua')
                ->badge(fn () => \App\Models\User::count()),

            'active' => Tab::make('Aktif')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'active'))
                ->badge(fn () => \App\Models\User::where('status', 'active')->count())
                ->badgeColor('success'),

            'suspended' => Tab::make('Suspended')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'suspended'))
                ->badge(fn () => \App\Models\User::where('status', 'suspended')->count())
                ->badgeColor('danger'),

            'freelancer' => Tab::make('Freelancer')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('role', 'freelancer'))
                ->badge(fn () => \App\Models\User::where('role', 'freelancer')->count())
                ->badgeColor('primary'),

            'client' => Tab::make('Client')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('role', 'client'))
                ->badge(fn () => \App\Models\User::where('role', 'client')->count())
                ->badgeColor('success'),

            'admin' => Tab::make('Admin')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_admin', true))
                ->badge(fn () => \App\Models\User::where('is_admin', true)->count())
                ->badgeColor('warning'),
        ];
    }
}

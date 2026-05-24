<?php
namespace App\Filament\Resources\OfferResource\Pages;
use App\Filament\Resources\OfferResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListOffers extends ListRecords
{
    protected static string $resource = OfferResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Tambah Offer')->icon('heroicon-o-plus')];
    }

    public function getTabs(): array
    {
        return [
            'all'       => Tab::make('Semua')->badge(\App\Models\Offer::count()),
            'pending'   => Tab::make('Pending')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status','pending'))
                ->badge(\App\Models\Offer::where('status','pending')->count())->badgeColor('warning'),
            'accepted'  => Tab::make('Accepted')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status','accepted'))
                ->badge(\App\Models\Offer::where('status','accepted')->count())->badgeColor('success'),
            'rejected'  => Tab::make('Rejected')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status','rejected'))
                ->badge(\App\Models\Offer::where('status','rejected')->count())->badgeColor('danger'),
        ];
    }
}

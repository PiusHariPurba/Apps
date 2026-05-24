<?php
namespace App\Filament\Resources\PaymentResource\Pages;
use App\Filament\Resources\PaymentResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
class ListPayments extends ListRecords {
    protected static string $resource = PaymentResource::class;
    protected function getHeaderActions(): array {
        return [Actions\CreateAction::make()->label('Tambah Pembayaran')->icon('heroicon-o-plus')];
    }
    public function getTabs(): array {
        return [
            'all'      => Tab::make('Semua')->badge(\App\Models\Payment::count()),
            'pending'  => Tab::make('Pending')->modifyQueryUsing(fn(Builder $q) => $q->where('status','pending'))->badge(\App\Models\Payment::where('status','pending')->count())->badgeColor('warning'),
            'verified' => Tab::make('Verified')->modifyQueryUsing(fn(Builder $q) => $q->where('status','verified'))->badge(\App\Models\Payment::where('status','verified')->count())->badgeColor('success'),
            'refunded' => Tab::make('Refunded')->modifyQueryUsing(fn(Builder $q) => $q->where('status','refunded'))->badge(\App\Models\Payment::where('status','refunded')->count())->badgeColor('info'),
        ];
    }
}

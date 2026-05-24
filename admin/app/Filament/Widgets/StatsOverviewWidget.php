<?php

namespace App\Filament\Widgets;

use App\Models\Offer;
use App\Models\Payment;
use App\Models\Task;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $totalRevenue     = Payment::where('status', 'verified')->sum('amount');
        $pendingPayments  = Payment::where('status', 'pending')->count();
        $revenueThisMonth = Payment::where('status', 'verified')
            ->whereMonth('verified_at', now()->month)
            ->whereYear('verified_at', now()->year)
            ->sum('amount');

        $totalUsers       = User::count();
        $newUsersThisWeek = User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $suspendedUsers   = User::where('status', 'suspended')->count();

        $totalTasks      = Task::count();
        $openTasks       = Task::where('status', 'open')->count();
        $completedTasks  = Task::where('status', 'completed')->count();

        $pendingOffers   = Offer::where('status', 'pending')->count();
        $acceptedOffers  = Offer::where('status', 'accepted')->count();

        return [
            // ─── Revenue ─────────────────────────────────────────────────
            Stat::make('Total Revenue', 'Rp '.number_format($totalRevenue, 0, ',', '.'))
                ->description('Bulan ini: Rp '.number_format($revenueThisMonth, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([
                    Payment::where('status', 'verified')->whereMonth('verified_at', now()->subMonths(5)->month)->sum('amount') / 1000000,
                    Payment::where('status', 'verified')->whereMonth('verified_at', now()->subMonths(4)->month)->sum('amount') / 1000000,
                    Payment::where('status', 'verified')->whereMonth('verified_at', now()->subMonths(3)->month)->sum('amount') / 1000000,
                    Payment::where('status', 'verified')->whereMonth('verified_at', now()->subMonths(2)->month)->sum('amount') / 1000000,
                    Payment::where('status', 'verified')->whereMonth('verified_at', now()->subMonth()->month)->sum('amount') / 1000000,
                    $revenueThisMonth / 1000000,
                ]),

            // ─── Pending Payments ─────────────────────────────────────────
            Stat::make('Pembayaran Pending', $pendingPayments)
                ->description('Menunggu verifikasi admin')
                ->descriptionIcon($pendingPayments > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($pendingPayments > 0 ? 'warning' : 'success'),

            // ─── Users ───────────────────────────────────────────────────
            Stat::make('Total Pengguna', number_format($totalUsers))
                ->description("{$newUsersThisWeek} baru minggu ini · {$suspendedUsers} suspended")
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            // ─── Tasks ───────────────────────────────────────────────────
            Stat::make('Total Task', number_format($totalTasks))
                ->description("{$openTasks} open · {$completedTasks} selesai")
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info'),

            // ─── Offers ──────────────────────────────────────────────────
            Stat::make('Offer Pending', $pendingOffers)
                ->description("{$acceptedOffers} offer diterima sepanjang waktu")
                ->descriptionIcon('heroicon-m-paper-airplane')
                ->color($pendingOffers > 0 ? 'warning' : 'gray'),

            // ─── Completion Rate ──────────────────────────────────────────
            Stat::make('Completion Rate', $totalTasks > 0
                ? round(($completedTasks / $totalTasks) * 100, 1).'%'
                : '0%'
            )
                ->description('Task yang berhasil diselesaikan')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('teal'),
        ];
    }
}

<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Revenue Terverifikasi (6 Bulan)';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn (int $i): Carbon => now()->subMonths($i)->startOfMonth());

        $labels = $months->map(fn (Carbon $m): string => $m->translatedFormat('M Y'))->toArray();

        $revenue = $months->map(fn (Carbon $m): float =>
            Payment::where('status', 'verified')
                ->whereYear('verified_at', $m->year)
                ->whereMonth('verified_at', $m->month)
                ->sum('amount')
        )->toArray();

        $pending = $months->map(fn (Carbon $m): int =>
            Payment::where('status', 'pending')
                ->whereYear('created_at', $m->year)
                ->whereMonth('created_at', $m->month)
                ->count()
        )->toArray();

        return [
            'datasets' => [
                [
                    'label'           => 'Revenue (Rp)',
                    'data'            => $revenue,
                    'backgroundColor' => 'rgba(99,102,241,0.8)',
                    'borderColor'     => '#6366f1',
                    'borderWidth'     => 1,
                    'yAxisID'         => 'y',
                ],
                [
                    'label'           => 'Pending Payments',
                    'data'            => $pending,
                    'backgroundColor' => 'rgba(245,158,11,0.5)',
                    'borderColor'     => '#f59e0b',
                    'borderWidth'     => 1,
                    'type'            => 'line',
                    'yAxisID'         => 'y1',
                    'tension'         => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
                'tooltip' => [
                    'callbacks' => [
                        'label' => "function(ctx) {
                            if (ctx.datasetIndex === 0) {
                                return ' Rp ' + ctx.raw.toLocaleString('id-ID');
                            }
                            return ' ' + ctx.raw + ' pending';
                        }",
                    ],
                ],
            ],
            'scales' => [
                'y'  => ['beginAtZero' => true, 'position' => 'left', 'title' => ['display' => true, 'text' => 'Revenue (Rp)']],
                'y1' => ['beginAtZero' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'title' => ['display' => true, 'text' => 'Pending Count']],
            ],
        ];
    }
}

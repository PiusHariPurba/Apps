<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class TasksChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Task & Pengguna Baru (6 Bulan)';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $maxHeight = '300px';

    public ?string $filter = 'tasks';

    protected function getFilters(): ?array
    {
        return [
            'tasks' => 'Task Dibuat',
            'users' => 'Pengguna Baru',
        ];
    }

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn (int $i): Carbon => now()->subMonths($i)->startOfMonth());

        $labels = $months->map(fn (Carbon $m): string => $m->translatedFormat('M Y'))->toArray();

        if ($this->filter === 'tasks') {
            $datasets = [
                [
                    'label'       => 'Open',
                    'data'        => $months->map(fn (Carbon $m) =>
                        Task::where('status', 'open')
                            ->whereYear('created_at', $m->year)
                            ->whereMonth('created_at', $m->month)
                            ->count()
                    )->toArray(),
                    'borderColor' => '#22d3ee',
                    'fill'        => false,
                    'tension'     => 0.4,
                ],
                [
                    'label'       => 'In Progress',
                    'data'        => $months->map(fn (Carbon $m) =>
                        Task::where('status', 'in_progress')
                            ->whereYear('created_at', $m->year)
                            ->whereMonth('created_at', $m->month)
                            ->count()
                    )->toArray(),
                    'borderColor' => '#f59e0b',
                    'fill'        => false,
                    'tension'     => 0.4,
                ],
                [
                    'label'       => 'Completed',
                    'data'        => $months->map(fn (Carbon $m) =>
                        Task::where('status', 'completed')
                            ->whereYear('created_at', $m->year)
                            ->whereMonth('created_at', $m->month)
                            ->count()
                    )->toArray(),
                    'borderColor' => '#6366f1',
                    'fill'        => false,
                    'tension'     => 0.4,
                ],
            ];
        } else {
            $datasets = [
                [
                    'label'           => 'Pengguna Baru',
                    'data'            => $months->map(fn (Carbon $m) =>
                        User::whereYear('created_at', $m->year)
                            ->whereMonth('created_at', $m->month)
                            ->count()
                    )->toArray(),
                    'borderColor'     => '#2dd4bf',
                    'backgroundColor' => 'rgba(45,212,191,0.1)',
                    'fill'            => true,
                    'tension'         => 0.4,
                ],
            ];
        }

        return [
            'datasets' => $datasets,
            'labels'   => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks'       => ['precision' => 0],
                ],
            ],
        ];
    }
}

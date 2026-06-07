<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectsChartWidget extends ChartWidget
{
    protected int|string|array $columnSpan = 'full';
    protected ?string $maxHeight = '250px';
    protected ?string $heading = 'Proyek per Tahun';

    protected function getData(): array
    {
        $data = Project::selectRaw('YEAR(start_date) as year, COUNT(*) as total')
            ->whereNotNull('start_date')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year');

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Proyek',
                    'data' => $data->values()->toArray(),
                    'backgroundColor' => '#F59E0B',
                    'borderColor' => '#D97706',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $data->keys()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

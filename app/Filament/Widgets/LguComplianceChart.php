<?php

namespace App\Filament\Widgets;

use App\Models\Lgu;
use App\Models\LguSubmission;
use Filament\Widgets\ChartWidget;

class LguComplianceChart extends ChartWidget
{
    protected static ?string $heading = 'LGU Compliance Overview';
    protected static ?string $maxHeight = '350px';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $lgus = Lgu::active()->withCount([
            'submissions',
            'submissions as accepted_count' => fn ($q) => $q->where('status', LguSubmission::STATUS_ACCEPTED),
        ])->orderBy('name')->limit(15)->get();

        $labels = $lgus->pluck('name')->toArray();
        $totalData = $lgus->pluck('submissions_count')->toArray();
        $acceptedData = $lgus->pluck('accepted_count')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Total Submissions',
                    'data' => $totalData,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => '#3b82f6',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Accepted',
                    'data' => $acceptedData,
                    'backgroundColor' => 'rgba(16, 185, 129, 0.5)',
                    'borderColor' => '#10b981',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
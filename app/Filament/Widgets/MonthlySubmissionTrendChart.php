<?php

namespace App\Filament\Widgets;

use App\Models\LguSubmission;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class MonthlySubmissionTrendChart extends ChartWidget
{
    protected static ?string $heading = 'Monthly Submission Trend';
    protected static ?string $maxHeight = '300px';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $months = [];
        $submittedData = [];
        $acceptedData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $months[] = $month->format('M Y');

            $submitted = LguSubmission::where('status', LguSubmission::STATUS_SUBMITTED)
                ->whereBetween('submitted_date', [$start, $end])
                ->count();

            $accepted = LguSubmission::where('status', LguSubmission::STATUS_ACCEPTED)
                ->whereBetween('reviewed_at', [$start, $end])
                ->count();

            $submittedData[] = $submitted;
            $acceptedData[] = $accepted;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Submitted',
                    'data' => $submittedData,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Accepted',
                    'data' => $acceptedData,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
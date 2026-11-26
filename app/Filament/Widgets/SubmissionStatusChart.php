<?php

namespace App\Filament\Widgets;

use App\Models\LguSubmission;
use Filament\Widgets\ChartWidget;

class SubmissionStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Submission Status Overview';
    protected static ?string $maxHeight = '300px';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $statuses = [
            LguSubmission::STATUS_NOT_SUBMITTED => 'Not Yet Submitted',
            LguSubmission::STATUS_SUBMITTED => 'Submitted',
            LguSubmission::STATUS_FOR_REVISION => 'For Revision',
            LguSubmission::STATUS_ACCEPTED => 'Accepted',
            LguSubmission::STATUS_OVERDUE => 'Overdue',
        ];

        $data = [];
        $labels = [];
        $colors = [];

        foreach ($statuses as $status => $label) {
            $count = LguSubmission::where('status', $status)->count();
            $labels[] = $label;
            $data[] = $count;

            $colors[] = match ($status) {
                LguSubmission::STATUS_NOT_SUBMITTED => '#9ca3af',
                LguSubmission::STATUS_SUBMITTED => '#3b82f6',
                LguSubmission::STATUS_FOR_REVISION => '#f59e0b',
                LguSubmission::STATUS_ACCEPTED => '#10b981',
                LguSubmission::STATUS_OVERDUE => '#ef4444',
                default => '#6b7280',
            };
        }

        return [
            'datasets' => [
                [
                    'label' => 'Submissions',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
<?php

namespace App\Filament\Pages;

use App\Models\Lgu;
use App\Models\LguSubmission;
use App\Models\SubmissionProgram;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsOverviewWidget::class,
            \App\Filament\Widgets\SubmissionStatusChart::class,
            \App\Filament\Widgets\LguComplianceChart::class,
            \App\Filament\Widgets\MonthlySubmissionTrendChart::class,
        ];
    }
}
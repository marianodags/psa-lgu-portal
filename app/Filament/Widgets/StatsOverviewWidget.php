<?php

namespace App\Filament\Widgets;

use App\Models\Lgu;
use App\Models\LguSubmission;
use App\Models\SubmissionProgram;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalLgus = Lgu::active()->count();
        $totalPrograms = SubmissionProgram::active()->count();
        $totalSubmissions = LguSubmission::count();
        $submitted = LguSubmission::where('status', LguSubmission::STATUS_SUBMITTED)->count();
        $pending = LguSubmission::whereIn('status', [
            LguSubmission::STATUS_NOT_SUBMITTED,
            LguSubmission::STATUS_FOR_REVISION,
        ])->count();
        $accepted = LguSubmission::where('status', LguSubmission::STATUS_ACCEPTED)->count();
        $overdue = LguSubmission::where('status', LguSubmission::STATUS_OVERDUE)->count();

        $compliancePercentage = $totalSubmissions > 0
            ? round(($accepted / $totalSubmissions) * 100, 1)
            : 0;

        return [
            Stat::make('Total LGUs', $totalLgus)
                ->description('Active LGUs in the system')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('primary'),

            Stat::make('Active Programs', $totalPrograms)
                ->description('Currently active submission programs')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Total Submissions', $totalSubmissions)
                ->description('All submission records')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('gray'),

            Stat::make('Submitted', $submitted)
                ->description('Under review')
                ->descriptionIcon('heroicon-m-paper-airplane')
                ->color('info'),

            Stat::make('Accepted', $accepted)
                ->description("{$compliancePercentage}% compliance rate")
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Pending', $pending)
                ->description('Not submitted or for revision')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Overdue', $overdue)
                ->description('Past deadline without submission')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Lgu;
use App\Models\LguSubmission;
use App\Models\SubmissionProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Get statistics
        $stats = [
            'total_lgus' => Lgu::active()->count(),
            'total_submissions' => LguSubmission::count(),
            'submitted' => LguSubmission::where('status', LguSubmission::STATUS_SUBMITTED)->count(),
            'pending' => LguSubmission::whereIn('status', [
                LguSubmission::STATUS_NOT_SUBMITTED,
                LguSubmission::STATUS_FOR_REVISION,
            ])->count(),
            'overdue' => LguSubmission::where('status', LguSubmission::STATUS_OVERDUE)->count(),
        ];

        // Get active submission programs
        $programs = SubmissionProgram::active()
            ->current()
            ->withCount('submissions')
            ->orderBy('deadline')
            ->limit(3)
            ->get();

        // Get recent LGUs for preview
        $recentLgus = Lgu::active()
            ->with(['region', 'province'])
            ->orderBy('sort_order')
            ->limit(10)
            ->get();

        return view('home', compact('stats', 'programs', 'recentLgus'));
    }
}
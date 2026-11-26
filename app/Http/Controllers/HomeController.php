<?php

namespace App\Http\Controllers;

use App\Models\Lgu;
use App\Models\LguSubmission;
use App\Models\Project;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use App\Models\Submission;
use App\Models\SubmissionProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Get statistics for the new project-based system
        $ppa = Project::where('code', 'PPA')->first();
        $plds = Project::where('code', 'PLDS_SBR')->first();

        $totalLgus = Lgu::active()->count();
        $totalProjects = Project::active()->count();
        $totalRequirements = ProjectRequirement::whereHas('project', fn($q) => $q->where('is_active', true))->where('is_active', true)->count();

        $expectedSubmissions = 0;
        $submittedCount = 0;
        $pendingCount = 0;
        $returnedCount = 0;

        foreach ([ $ppa, $plds ] as $project) {
            if ($project) {
                $reqs = $project->requirements()->where('is_active', true)->with('referenceYears' => fn($q) => $q->where('is_active', true))->get();
                foreach ($reqs as $req) {
                    $expectedSubmissions += $totalLgus * $req->referenceYears->count();
                }
            }
        }

        $submissions = Submission::all();
        $submittedCount = $submissions->whereIn('status', ['Submitted', 'Under Review'])->count();
        $approvedCount = $submissions->where('status', 'Approved')->count();
        $returnedCount = $submissions->where('status', 'Returned for Revision')->count();
        $pendingCount = $submissions->whereIn('status', ['Not Submitted', 'Draft'])->count();

        $completionPercentage = $expectedSubmissions > 0 ? round(($approvedCount / $expectedSubmissions) * 100, 1) : 0;

        $stats = [
            'total_lgus' => $totalLgus,
            'total_projects' => $totalProjects,
            'total_requirements' => $totalRequirements,
            'expected_submissions' => $expectedSubmissions,
            'submitted' => $submittedCount,
            'approved' => $approvedCount,
            'pending' => $pendingCount,
            'returned' => $returnedCount,
            'completion_percentage' => $completionPercentage,
        ];

        // Get active submission programs (legacy)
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

        return view('home', compact('stats', 'programs', 'recentLgus', 'ppa', 'plds'));
    }
}
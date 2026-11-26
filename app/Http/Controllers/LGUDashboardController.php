<?php

namespace App\Http\Controllers;

use App\Models\Lgu;
use App\Models\Project;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use App\Models\Submission;
use App\Models\SubmissionFile;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class LGUDashboardController extends Controller
{
    /**
     * Display the LGU dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();
        $lgu = $user->lgu;

        if (!$lgu) {
            abort(403, 'No LGU associated with this account.');
        }

        // Get projects with requirements and reference years
        $projects = Project::active()
            ->with(['requirements' => function ($q) {
                $q->where('is_active', true)
                    ->with(['referenceYears' => function ($q) {
                        $q->where('is_active', true)->ordered();
                    }])
                    ->ordered();
            }])
            ->ordered()
            ->get();

        // Get submission statistics for this LGU
        $submissions = Submission::where('lgu_id', $lgu->id)->get();

        $stats = [
            'total' => $submissions->count(),
            'draft' => $submissions->where('status', Submission::STATUS_DRAFT)->count(),
            'submitted' => $submissions->where('status', Submission::STATUS_SUBMITTED)->count(),
            'under_review' => $submissions->where('status', Submission::STATUS_UNDER_REVIEW)->count(),
            'returned' => $submissions->where('status', Submission::STATUS_RETURNED)->count(),
            'approved' => $submissions->where('status', Submission::STATUS_APPROVED)->count(),
        ];

        // Get recent submissions
        $recentSubmissions = $submissions
            ->sortByDesc('updated_at')
            ->take(5)
            ->values();

        // Get upcoming deadlines
        $upcomingDeadlines = $this->getUpcomingDeadlines($lgu->id, $projects);

        return view('lgu.dashboard', compact('lgu', 'projects', 'stats', 'recentSubmissions', 'upcomingDeadlines'));
    }

    /**
     * Display submission history for the LGU.
     */
    public function submissions(): View
    {
        $user = Auth::user();
        $lgu = $user->lgu;

        if (!$lgu) {
            abort(403, 'No LGU associated with this account.');
        }

        $query = Submission::where('lgu_id', $lgu->id)
            ->with(['project', 'requirement', 'referenceYear', 'reviewer', 'files', 'histories'])
            ->latest('updated_at');

        // Filter by status if provided
        if (request()->has('status') && request('status')) {
            $query->where('status', request('status'));
        }

        // Filter by project if provided
        if (request()->has('project_id') && request('project_id')) {
            $query->where('project_id', request('project_id'));
        }

        $submissions = $query->paginate(15)->withQueryString();

        $projects = Project::active()->ordered()->get();

        return view('lgu.submissions.index', compact('lgu', 'submissions', 'projects'));
    }

    /**
     * Show a specific submission.
     */
    public function showSubmission(Submission $submission): View
    {
        $user = Auth::user();

        // Ensure the submission belongs to the user's LGU
        if ($submission->lgu_id !== $user->lgu_id) {
            abort(403, 'Unauthorized.');
        }

        $submission->load(['project', 'requirement', 'referenceYear', 'reviewer', 'files', 'histories.changedBy']);

        return view('lgu.submissions.show', compact('submission'));
    }

    /**
     * Get upcoming deadlines for the LGU.
     */
    protected function getUpcomingDeadlines(int $lguId, $projects): array
    {
        $deadlines = [];
        $today = now()->toDateString();

        foreach ($projects as $project) {
            foreach ($project->requirements as $requirement) {
                foreach ($requirement->referenceYears as $refYear) {
                    if ($refYear->deadline && $refYear->deadline >= $today) {
                        $submission = Submission::where('lgu_id', $lguId)
                            ->where('project_id', $project->id)
                            ->where('project_requirement_id', $requirement->id)
                            ->where('reference_year_id', $refYear->id)
                            ->first();

                        // Only show if not yet approved
                        if (!$submission || !$submission->isFinal()) {
                            $daysUntil = now()->diffInDays($refYear->deadline, false);
                            $deadlines[] = [
                                'project' => $project->name,
                                'requirement' => $requirement->name,
                                'reference_year' => $refYear->display_label,
                                'deadline' => $refYear->deadline,
                                'days_until' => $daysUntil,
                                'status' => $submission?->status ?? Submission::STATUS_NOT_SUBMITTED,
                                'submission_id' => $submission?->id,
                                'is_overdue' => $refYear->isOverdue(),
                            ];
                        }
                    }
                }
            }
        }

        // Sort by deadline
        usort($deadlines, function ($a, $b) {
            return $a['deadline'] <=> $b['deadline'];
        });

        return array_slice($deadlines, 0, 10);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Lgu;
use App\Models\Project;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->get('q');
        $results = [];

        if ($query) {
            // Search LGUs
            $lgus = Lgu::active()
                ->where('name', 'like', "%{$query}%")
                ->orWhere('code', 'like', "%{$query}%")
                ->with('province', 'region')
                ->limit(10)
                ->get();

            // Search Projects
            $projects = Project::active()
                ->where('name', 'like', "%{$query}%")
                ->orWhere('code', 'like', "%{$query}%")
                ->limit(5)
                ->get();

            // Search Requirements
            $requirements = ProjectRequirement::active()
                ->where('name', 'like', "%{$query}%")
                ->orWhere('code', 'like', "%{$query}%")
                ->with('project')
                ->limit(10)
                ->get();

            // Search Reference Years
            $referenceYears = ReferenceYear::active()
                ->where('year', 'like', "%{$query}%")
                ->orWhere('label', 'like', "%{$query}%")
                ->with('requirement.project')
                ->limit(10)
                ->get();

            $results = [
                'lgus' => $lgus,
                'projects' => $projects,
                'requirements' => $requirements,
                'reference_years' => $referenceYears,
            ];
        }

        return view('search.index', compact('query', 'results'));
    }
}
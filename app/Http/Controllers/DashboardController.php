<?php

namespace App\Http\Controllers;

use App\Models\Lgu;
use App\Models\Project;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function ppa(): View
    {
        $ppa = Project::where('code', 'PPA')->with(['requirements.referenceYears' => fn ($q) => $q->active()->ordered()])->first();
        $lgus = Lgu::active()->with(['projectSubmissions' => fn ($q) => $q->where('project_id', $ppa?->id)])->get();

        return view('dashboard.ppa', compact('ppa', 'lgus'));
    }

    public function plds(): View
    {
        $plds = Project::where('code', 'PLDS_SBR')->with(['requirements.referenceYears' => fn ($q) => $q->active()->ordered()])->first();
        $lgus = Lgu::active()->with(['projectSubmissions' => fn ($q) => $q->where('project_id', $plds?->id)])->get();

        return view('dashboard.plds', compact('plds', 'lgus'));
    }

    public function ppaResults(): View
    {
        $ppa = Project::where('code', 'PPA')->with(['requirements.referenceYears' => fn ($q) => $q->active()->ordered()])->first();
        $lgus = Lgu::active()->with(['projectSubmissions' => fn ($q) => $q->where('project_id', $ppa?->id)])->get();

        return view('dashboard.ppa-results', compact('ppa', 'lgus'));
    }

    public function psic(): View
    {
        return view('dashboard.psic');
    }
}
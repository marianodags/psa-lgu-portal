<?php

namespace App\Http\Controllers;

use App\Models\Lgu;
use App\Models\Project;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Models\SubmissionHistory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class SubmissionController extends Controller
{
    public function businessMasterlist(): View
    {
        $projects = Project::active()->with(['requirements.referenceYears' => fn ($q) => $q->active()->ordered()])->get();

        return view('submissions.business-masterlist', compact('projects'));
    }

    public function storeBusinessMasterlist(Request $request)
    {
        return $this->storeSubmission($request, 'business_masterlist');
    }

    public function constructionProjects(): View
    {
        $ppa = Project::where('code', 'PPA')->first();
        $requirement = $ppa?->requirements()->where('code', 'PPA_CONSTRUCTION_PROJECTS')->with('referenceYears')->first();

        return view('submissions.construction-projects', compact('requirement'));
    }

    public function storeConstructionProjects(Request $request)
    {
        return $this->storeSubmission($request, 'construction_projects');
    }

    public function humanResource(): View
    {
        $ppa = Project::where('code', 'PPA')->first();
        $requirement = $ppa?->requirements()->where('code', 'PPA_HUMAN_RESOURCE')->with('referenceYears')->first();

        return view('submissions.human-resource', compact('requirement'));
    }

    public function storeHumanResource(Request $request)
    {
        return $this->storeSubmission($request, 'human_resource');
    }

    public function focalPerson(): View
    {
        $ppa = Project::where('code', 'PPA')->first();
        $requirement = $ppa?->requirements()->where('code', 'PPA_FOCAL_PERSON')->with('referenceYears')->first();

        return view('submissions.focal-person', compact('requirement'));
    }

    public function storeFocalPerson(Request $request)
    {
        return $this->storeSubmission($request, 'focal_person');
    }

    protected function storeSubmission(Request $request, string $submissionType): \Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();
        $isAdmin = $user?->isAdmin() ?? false;

        // Determine project and requirement based on submission type
        $projectCode = match ($submissionType) {
            'business_masterlist' => $request->input('project_id') ? Project::find($request->input('project_id'))?->code : 'PPA',
            'construction_projects' => 'PPA',
            'human_resource' => 'PPA',
            'focal_person' => 'PPA',
            default => 'PPA',
        };

        $requirementCode = match ($submissionType) {
            'business_masterlist' => $request->input('project_id') && Project::find($request->input('project_id'))?->code === 'PLDS_SBR'
                ? 'PLDS_BUSINESS_MASTERLIST'
                : 'PPA_BUSINESS_MASTERLIST',
            'construction_projects' => 'PPA_CONSTRUCTION_PROJECTS',
            'human_resource' => 'PPA_HUMAN_RESOURCE',
            'focal_person' => 'PPA_FOCAL_PERSON',
            default => 'PPA_BUSINESS_MASTERLIST',
        };

        $project = Project::where('code', $projectCode)->firstOrFail();
        $requirement = $project->requirements()->where('code', $requirementCode)->firstOrFail();

        // Validate request
        $validated = $request->validate([
            'reference_year_id' => ['required', 'exists:reference_years,id'],
            'lgu_id' => $isAdmin ? ['required', 'exists:lgus,id'] : ['sometimes'],
            'file' => ['required', File::types(['xlsx', 'xls', 'csv', 'pdf'])->max(10240)],
            'supporting_files.*' => ['nullable', File::types(['pdf', 'doc', 'docx', 'jpg', 'png'])->max(10240)],
            'notes' => ['nullable', 'string'],
            'action' => ['required', 'in:submit,draft'],
        ]);

        // Determine LGU ID
        $lguId = $isAdmin ? $validated['lgu_id'] : $user->lgu_id;

        if (!$lguId) {
            return back()->withErrors(['lgu_id' => 'LGU not found. Please contact administrator.'])->withInput();
        }

        // Verify the reference year belongs to this requirement
        $referenceYear = ReferenceYear::where('id', $validated['reference_year_id'])
            ->where('project_requirement_id', $requirement->id)
            ->firstOrFail();

        // Determine status based on action
        $status = $validated['action'] === 'submit'
            ? Submission::STATUS_SUBMITTED
            : Submission::STATUS_DRAFT;

        // Find or create submission record
        $submission = Submission::firstOrCreate(
            [
                'lgu_id' => $lguId,
                'project_id' => $project->id,
                'project_requirement_id' => $requirement->id,
                'reference_year_id' => $referenceYear->id,
            ],
            [
                'status' => Submission::STATUS_NOT_SUBMITTED,
            ]
        );

        $oldStatus = $submission->status;

        // Handle main file upload
        $mainFile = $request->file('file');
        if ($mainFile) {
            $fileName = $mainFile->getClientOriginalName();
            $filePath = $mainFile->storeAs(
                "submissions/{$project->code}/{$requirement->code}/{$referenceYear->year}/{$lguId}",
                $fileName,
                'public'
            );

            SubmissionFile::create([
                'submission_id' => $submission->id,
                'file_name' => $fileName,
                'file_path' => $filePath,
                'mime_type' => $mainFile->getMimeType(),
                'file_size' => $mainFile->getSize(),
                'description' => 'Main submission file',
                'is_revision' => false,
            ]);
        }

        // Handle supporting files
        if ($request->hasFile('supporting_files')) {
            foreach ($request->file('supporting_files') as $supportingFile) {
                $fileName = $supportingFile->getClientOriginalName();
                $filePath = $supportingFile->storeAs(
                    "submissions/{$project->code}/{$requirement->code}/{$referenceYear->year}/{$lguId}/supporting",
                    $fileName,
                    'public'
                );

                SubmissionFile::create([
                    'submission_id' => $submission->id,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'mime_type' => $supportingFile->getMimeType(),
                    'file_size' => $supportingFile->getSize(),
                    'description' => 'Supporting document',
                    'is_revision' => false,
                ]);
            }
        }

        // Update submission
        $submission->update([
            'status' => $status,
            'submitted_date' => $status === Submission::STATUS_SUBMITTED ? now()->toDateString() : $submission->submitted_date,
            'remarks' => $validated['notes'] ?? $submission->remarks,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        // Create history record if status changed
        if ($oldStatus !== $status) {
            SubmissionHistory::create([
                'submission_id' => $submission->id,
                'old_status' => $oldStatus,
                'new_status' => $status,
                'remarks' => $validated['notes'] ?? 'Status updated via submission form',
                'changed_by' => $user->id,
            ]);
        }

        $message = $validated['action'] === 'submit'
            ? 'Submission successfully submitted for review.'
            : 'Submission saved as draft.';

        return back()->with('success', $message);
    }
}
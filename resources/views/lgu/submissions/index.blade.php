@extends('layouts.public')

@section('title', ' - Submission History')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <!-- Page Header -->
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-headline font-heading">Submission History</h1>
                    <p class="mt-2 text-white/80 max-w-2xl">
                        View and manage your LGU submissions for <strong>{{ $lgu->name }}</strong>
                    </p>
                </div>
                <a href="{{ route('lgu.dashboard') }}"
                   class="btn btn-ghost text-white hover:bg-white/10 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="card mb-8">
                <form method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="input-wrapper">
                        <label for="status" class="input-label">Status</label>
                        <select id="status" name="status" class="input-field">
                            <option value="">All Statuses</option>
                            @foreach(\App\Models\Submission::STATUSES as $status)
                                <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-wrapper">
                        <label for="project_id" class="input-label">Project</label>
                        <select id="project_id" name="project_id" class="input-field">
                            <option value="">All Projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }} ({{ $project->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-1 input-wrapper">
                        <label class="input-label invisible">Filter</label>
                        <button type="submit" class="btn btn-primary w-full sm:w-auto">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Submissions Table -->
            <div class="table-container card" style="padding: 0;">
                @if($submissions->isEmpty())
                    <div class="p-12 text-center" style="color: var(--color-tertiary);">
                        No submissions found.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3">Project</th>
                                    <th class="px-4 py-3">Requirement</th>
                                    <th class="px-4 py-3">Reference Year</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Submitted</th>
                                    <th class="px-4 py-3">Last Updated</th>
                                    <th class="px-4 py-3">Files</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $submission)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <span class="chip chip-status
                                                {{ $submission->project->code === 'PPA' ? 'chip-info' : 'chip-info' }}"
                                                style="{{ $submission->project->code === 'PPA' ? 'background-color: var(--color-primary-light); color: var(--color-primary);' : 'background-color: var(--color-primary-light); color: var(--color-primary);' }}">
                                                {{ $submission->project->code }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm" style="color: var(--color-gray-900);">{{ $submission->requirement->name }}</td>
                                        <td class="px-4 py-3 text-sm" style="color: var(--color-gray-900);">
                                            <span class="chip chip-filter">{{ $submission->referenceYear->display_label }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="chip chip-status
                                                {{ match ($submission->status) {
                                                    'Approved' => 'chip-success',
                                                    'Submitted' => 'chip-info',
                                                    'Under Review' => 'chip-warning',
                                                    'Returned for Revision' => 'chip-warning',
                                                    'Draft' => 'chip-neutral',
                                                    'Not Submitted' => 'chip-neutral',
                                                    default => 'chip-neutral',
                                                }} ">
                                                {{ $submission->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm" style="color: var(--color-gray-900);">
                                            {{ $submission->submitted_date?->format('M d, Y') ?? '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm" style="color: var(--color-tertiary);">
                                            {{ $submission->updated_at->format('M d, Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-sm" style="color: var(--color-tertiary);">{{ $submission->files->count() }} file(s)</span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('lgu.submissions.show', $submission) }}"
                                                   class="text-sm font-medium" style="color: var(--color-primary);">
                                                    View
                                                </a>
                                                @if($submission->canBeSubmitted())
                                                    <a href="{{ route('submissions.business-masterlist') }}?project_id={{ $submission->project_id }}&reference_year_id={{ $submission->reference_year_id }}"
                                                       class="text-sm font-medium" style="color: var(--color-success);">
                                                        @if($submission->status === 'Draft')
                                                            Continue
                                                        @else
                                                            Resubmit
                                                        @endif
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-4 py-3 border-t" style="border-color: var(--color-gray-200);">
                        {{ $submissions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
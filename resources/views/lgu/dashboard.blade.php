@extends('layouts.public')

@section('title', ' - LGU Dashboard')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <!-- Page Header -->
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-headline font-heading">LGU Dashboard</h1>
                    <p class="mt-2 text-white/80 max-w-2xl">
                        Welcome back, <strong>{{ $lgu->name }}</strong> ({{ $lgu->province?->name ?? 'No Province' }})
                    </p>
                </div>
                <div class="hidden sm:block text-right">
                    <p class="text-sm text-white/60">Last updated</p>
                    <p class="font-medium">{{ now()->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-2 lg:grid-cols-6 gap-6 mb-8">
                <div class="card">
                    <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Total Submissions</h3>
                    <p class="mt-2 text-display font-display font-bold" style="color: var(--color-primary);">{{ $stats['total'] }}</p>
                </div>
                <div class="card">
                    <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Draft</h3>
                    <p class="mt-2 text-display font-display font-bold" style="color: var(--color-tertiary);">{{ $stats['draft'] }}</p>
                </div>
                <div class="card">
                    <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Submitted</h3>
                    <p class="mt-2 text-display font-display font-bold" style="color: var(--color-primary);">{{ $stats['submitted'] }}</p>
                </div>
                <div class="card">
                    <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Under Review</h3>
                    <p class="mt-2 text-display font-display font-bold" style="color: var(--color-warning);">{{ $stats['under_review'] }}</p>
                </div>
                <div class="card">
                    <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Returned</h3>
                    <p class="mt-2 text-display font-display font-bold" style="color: var(--color-orange-600);">{{ $stats['returned'] }}</p>
                </div>
                <div class="card">
                    <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Approved</h3>
                    <p class="mt-2 text-display font-display font-bold" style="color: var(--color-success);">{{ $stats['approved'] }}</p>
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-3">
                <!-- Upcoming Deadlines -->
                <div class="lg:col-span-2">
                    <div class="card" style="padding: 0;">
                        <div class="px-6 py-4 border-b border-[var(--color-gray-200)] flex items-center justify-between">
                            <h2 class="text-subhead font-heading">Upcoming Deadlines</h2>
                            <a href="{{ route('lgu.submissions.index') }}" class="text-sm font-medium" style="color: var(--color-primary);">View All</a>
                        </div>
                        <div class="divide-y divide-[var(--color-gray-200)]">
                            @if($upcomingDeadlines->isEmpty())
                                <div class="px-6 py-12 text-center" style="color: var(--color-tertiary);">
                                    No upcoming deadlines.
                                </div>
                            @else
                                @foreach($upcomingDeadlines as $deadline)
                                    <div class="px-6 py-4 hover:bg-[var(--color-gray-50)] transition-colors">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="font-medium" style="color: var(--color-gray-900);">{{ $deadline['requirement'] }}</span>
                                                    <span class="chip chip-status
                                                        {{ $deadline['project'] === 'Provincial Product Accounts' ? 'chip-info' : 'chip-info' }}"
                                                        style="{{ $deadline['project'] === 'Provincial Product Accounts' ? 'background-color: var(--color-primary-light); color: var(--color-primary);' : 'background-color: var(--color-primary-light); color: var(--color-primary);' }}">
                                                        {{ $deadline['project'] === 'Provincial Product Accounts' ? 'PPA' : 'PLDS-SBR' }}
                                                    </span>
                                                    <span class="chip chip-filter">{{ $deadline['reference_year'] }}</span>
                                                </div>
                                                <p class="mt-1 text-sm" style="color: var(--color-tertiary);">Deadline: {{ \Carbon\Carbon::parse($deadline['deadline'])->format('M d, Y') }}</p>
                                            </div>
                                            <div class="flex items-center gap-4 ml-4">
                                                <span class="chip chip-status
                                                    {{ match ($deadline['status']) {
                                                        'Approved' => 'chip-success',
                                                        'Submitted', 'Under Review' => 'chip-info',
                                                        'Returned for Revision' => 'chip-warning',
                                                        'Draft' => 'chip-neutral',
                                                        default => 'chip-neutral',
                                                    }} ">
                                                    {{ $deadline['status'] }}
                                                </span>
                                                @if($deadline['submission_id'] && !$deadline['is_overdue'])
                                                    <a href="{{ route('submissions.business-masterlist') }}?project_id={{ \App\Models\Project::where('name', $deadline['project'])->first()?->id }}&reference_year_id={{ \App\Models\ReferenceYear::where('year', $deadline['reference_year'])->whereHas('requirement', fn($q) => $q->where('name', $deadline['requirement']))->first()?->id }}"
                                                       class="text-sm font-medium" style="color: var(--color-primary);">
                                                        @if($deadline['status'] === 'Draft' || $deadline['status'] === 'Not Submitted' || $deadline['status'] === 'Returned for Revision')
                                                            Continue
                                                        @else
                                                            View
                                                        @endif
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mt-2 flex items-center gap-4 text-sm">
                                            <span class="flex items-center gap-1 {{ $deadline['is_overdue'] ? 'text-red-600' : '' }}" style="color: var(--color-tertiary);">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $deadline['days_until'] >= 0 ? "{$deadline['days_until']} days left" : "Overdue by " . abs($deadline['days_until']) . " days" }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div>
                    <div class="card">
                        <h2 class="text-subhead font-heading mb-6">Quick Actions</h2>
                        <div class="space-y-3">
                            <a href="{{ route('submissions.business-masterlist') }}"
                               class="block p-4 border rounded-lg hover:shadow-medium transition-shadow duration-200"
                               style="border-color: var(--color-primary-light); background-color: var(--color-primary-light);">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--color-primary);">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium" style="color: var(--color-gray-900);">Submit Business Masterlist</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">PPA or PLDS-SBR</p>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('submissions.construction-projects') }}"
                               class="block p-4 border rounded-lg hover:shadow-medium transition-shadow duration-200"
                               style="border-color: var(--color-success-bg); background-color: var(--color-success-bg);">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--color-success);">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium" style="color: var(--color-gray-900);">Submit Construction Projects</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">PPA requirement</p>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('submissions.human-resource') }}"
                               class="block p-4 border rounded-lg hover:shadow-medium transition-shadow duration-200"
                               style="border-color: var(--color-secondary-light); background-color: var(--color-secondary-light);">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--color-secondary);">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium" style="color: var(--color-gray-900);">Submit Human Resource</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">PPA requirement</p>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('submissions.focal-person') }}"
                               class="block p-4 border rounded-lg hover:shadow-medium transition-shadow duration-200"
                               style="border-color: var(--color-warning-bg); background-color: var(--color-warning-bg);">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--color-warning);">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium" style="color: var(--color-gray-900);">Submit Focal Person</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">PPA requirement</p>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('lgu.submissions.index') }}"
                               class="block p-4 border rounded-lg hover:shadow-medium transition-shadow duration-200"
                               style="border-color: var(--color-gray-200); background-color: var(--color-gray-50);">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--color-gray-200);">
                                        <svg class="w-5 h-5" style="color: var(--color-tertiary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium" style="color: var(--color-gray-900);">View All Submissions</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">History and status</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Overview -->
            <div class="mt-8">
                <h2 class="text-headline font-heading mb-6">Your Projects</h2>
                <div class="grid gap-6 lg:grid-cols-2">
                    @foreach($projects as $project)
                        <div class="card-elevated hover:shadow-large transition-shadow duration-200">
                            <div class="flex items-center gap-4 mb-4">
                                @if($project->code === 'PPA')
                                    <span class="text-2xl font-bold text-green-400">P</span>
                                    <span class="text-2xl font-bold text-orange-400">P</span>
                                    <span class="text-2xl font-bold text-gray-200">A</span>
                                @else
                                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs leading-none">
                                        PLDS<br>SBR
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-subhead font-heading">{{ $project->name }}</h3>
                                    <p class="text-sm" style="color: var(--color-tertiary);">{{ $project->code }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="p-4 rounded-lg" style="background-color: var(--color-primary-light);">
                                    <p class="text-headline font-heading" style="color: var(--color-primary);">
                                        {{ $project->requirements->where('is_active', true)->count() }}
                                    </p>
                                    <p class="text-sm" style="color: var(--color-tertiary);">Active Requirements</p>
                                </div>
                                <div class="p-4 rounded-lg" style="background-color: var(--color-success-bg);">
                                    <p class="text-headline font-heading" style="color: var(--color-success);">
                                        {{ $project->requirements->where('is_active', true)->sum(fn($r) => $r->referenceYears->where('is_active', true)->count()) }}
                                    </p>
                                    <p class="text-sm" style="color: var(--color-tertiary);">Reference Years</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($project->requirements->where('is_active', true)->sortBy('sort_order') as $req)
                                    <a href="{{ route('submissions.business-masterlist') }}?project_id={{ $project->id }}&requirement={{ $req->code }}"
                                       class="chip chip-filter hover:bg-[var(--color-primary)] hover:text-white transition-colors">
                                        {{ $req->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
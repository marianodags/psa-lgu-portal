@extends('layouts.public')

@section('title', ' - PPA Monitoring Dashboard')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <span class="text-lg lg:text-xl font-bold text-green-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-orange-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-gray-200">A</span>
            </div>
            <h1 class="text-headline font-heading">PPA Monitoring Dashboard</h1>
            <p class="mt-2 text-white/80 max-w-2xl">Monitor submission status for Provincial Product Accounts across all LGUs.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Summary Cards -->
            @if($ppa)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="card">
                        <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Total LGUs</h3>
                        <p class="mt-2 text-display font-display font-bold" style="color: var(--color-primary);">{{ $lgus->count() }}</p>
                    </div>
                    <div class="card">
                        <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Total Requirements</h3>
                        <p class="mt-2 text-display font-display font-bold" style="color: var(--color-success);">{{ $ppa->requirements->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="card">
                        <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Expected Submissions</h3>
                        <p class="mt-2 text-display font-display font-bold" style="color: var(--color-warning);">{{ $lgus->count() * $ppa->requirements->where('is_active', true)->sum(fn($r) => $r->referenceYears->where('is_active', true)->count()) }}</p>
                    </div>
                    <div class="card">
                        <h3 class="text-sm font-medium text-[var(--color-tertiary)]">Submitted</h3>
                        <p class="mt-2 text-display font-display font-bold" style="color: var(--color-primary);">
                            {{ $lgus->flatMap->projectSubmissions->where('project_id', $ppa->id)->whereIn('status', ['Submitted', 'Under Review'])->count() }}
                        </p>
                    </div>
                </div>

                <!-- Monitoring Table -->
                <div class="table-container card" style="padding: 0;">
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 sticky left-0 z-10" style="background-color: var(--color-gray-50);">LGU</th>
                                    @foreach($ppa->requirements->where('is_active', true)->sortBy('sort_order') as $req)
                                        @foreach($req->referenceYears->where('is_active', true)->sortBy('sort_order') as $year)
                                            <th class="px-4 py-3 min-w-[140px]">
                                                {{ $req->name }}<br><span class="text-caption font-normal" style="color: var(--color-tertiary);">{{ $year->display_label }}</span>
                                            </th>
                                        @endforeach
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lgus as $lgu)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium sticky left-0 z-10" style="color: var(--color-gray-900); background-color: var(--color-surface);">{{ $lgu->name }}</td>
                                        @foreach($ppa->requirements->where('is_active', true)->sortBy('sort_order') as $req)
                                            @foreach($req->referenceYears->where('is_active', true)->sortBy('sort_order') as $year)
                                                <td class="px-4 py-3">
                                                    @php
                                                        $submission = $lgu->projectSubmissions
                                                            ->where('project_id', $ppa->id)
                                                            ->where('project_requirement_id', $req->id)
                                                            ->where('reference_year_id', $year->id)
                                                            ->first();
                                                    @endphp
                                                    @if($submission)
                                                        <span class="chip chip-status
                                                            {{ match ($submission->status) {
                                                                'Approved' => 'chip-success',
                                                                'Submitted', 'Under Review' => 'chip-info',
                                                                'Returned for Revision' => 'chip-warning',
                                                                'Draft' => 'chip-neutral',
                                                                default => 'chip-neutral',
                                                            }} ">
                                                            {{ $submission->status }}
                                                        </span>
                                                    @else
                                                        <span class="chip chip-status chip-neutral">Not Submitted</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="card text-center py-12">
                    <p class="text-[var(--color-tertiary)]">PPA project not configured.</p>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
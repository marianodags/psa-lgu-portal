@extends('layouts.public')

@section('title', ' - Home')

@section('content')
<!-- Hero Section -->
<section class="bg-[var(--color-gray-900)] text-white py-20 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-4xl mx-auto">
            <div class="flex items-center justify-center gap-4 mb-6">
                <span class="text-3xl lg:text-4xl font-bold text-green-400">P</span>
                <span class="text-3xl lg:text-4xl font-bold text-orange-400">P</span>
                <span class="text-3xl lg:text-4xl font-bold text-gray-200">A</span>
                <span class="hidden lg:inline-block text-lg leading-tight text-gray-200 font-medium uppercase tracking-tighter ml-2">
                    PROVINCIAL<br>PRODUCT ACCOUNTS
                </span>
                <div class="w-1 h-12 bg-white/20 mx-2"></div>
                <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs leading-none">
                    PLDS<br>SBR
                </div>
            </div>
            <h1 class="text-display font-display font-extrabold mb-6">
                PSA–LGU Submission and Monitoring Portal
            </h1>
            <p class="text-body-lg text-white/80 mb-10 max-w-2xl mx-auto">
                A centralized platform for managing and monitoring LGU submissions for
                <strong>Provincial Product Accounts (PPA)</strong> and
                <strong>PSA–LGU Data Sharing for the Statistical Business Register (PLDS-SBR)</strong>.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('dashboard.ppa') }}"
                   class="btn btn-primary btn-lg flex items-center gap-2 shadow-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    PPA Dashboard
                </a>
                <a href="{{ route('dashboard.plds') }}"
                   class="btn btn-primary btn-lg flex items-center gap-2 shadow-medium" style="background-color: var(--color-primary);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    PLDS-SBR Dashboard
                </a>
                <a href="{{ route('submissions.business-masterlist') }}"
                   class="btn btn-secondary btn-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Submit Data
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-[var(--color-background)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-8 gap-6">
            <div class="card text-center xl:col-span-2">
                <div class="text-display font-display font-bold" style="color: var(--color-primary);">{{ $stats['total_lgus'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Total LGUs</div>
            </div>
            <div class="card text-center xl:col-span-2">
                <div class="text-display font-display font-bold" style="color: var(--color-success);">{{ $stats['total_projects'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Total Projects</div>
            </div>
            <div class="card text-center xl:col-span-2">
                <div class="text-display font-display font-bold" style="color: var(--color-warning);">{{ $stats['total_requirements'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Data Requirements</div>
            </div>
            <div class="card text-center xl:col-span-2">
                <div class="text-display font-display font-bold" style="color: var(--color-secondary);">{{ $stats['expected_submissions'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Expected Submissions</div>
            </div>
            <div class="card text-center">
                <div class="text-display font-display font-bold" style="color: var(--color-primary);">{{ $stats['submitted'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Submitted</div>
            </div>
            <div class="card text-center">
                <div class="text-display font-display font-bold" style="color: var(--color-success);">{{ $stats['approved'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Approved</div>
            </div>
            <div class="card text-center">
                <div class="text-display font-display font-bold" style="color: var(--color-warning);">{{ $stats['pending'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Pending</div>
            </div>
            <div class="card text-center">
                <div class="text-display font-display font-bold" style="color: var(--color-error);">{{ $stats['returned'] }}</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Returned</div>
            </div>
            <div class="card text-center xl:col-span-2 lg:col-span-4">
                <div class="text-display font-display font-bold" style="color: var(--color-secondary);">{{ $stats['completion_percentage'] }}%</div>
                <div class="text-sm text-[var(--color-tertiary)] mt-1">Completion Rate</div>
            </div>
        </div>
    </div>
</section>

<!-- Project Overview -->
<section class="py-16 bg-[var(--color-background)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-headline font-heading mb-10">Projects</h2>
        <div class="grid gap-8 lg:grid-cols-2">
            <!-- PPA Project Card -->
            @if($ppa)
                <a href="{{ route('dashboard.ppa') }}" class="card-elevated block hover:shadow-large transition-shadow duration-200">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="text-3xl lg:text-4xl font-bold text-green-400">P</span>
                        <span class="text-3xl lg:text-4xl font-bold text-orange-400">P</span>
                        <span class="text-3xl lg:text-4xl font-bold text-gray-200">A</span>
                        <span class="hidden md:inline-block text-lg leading-tight text-[var(--color-tertiary)] font-medium uppercase tracking-tighter">
                            PROVINCIAL<br>PRODUCT ACCOUNTS
                        </span>
                    </div>
                    <h3 class="text-subhead font-heading mb-4">Provincial Product Accounts (PPA)</h3>
                    <p class="text-body text-[var(--color-tertiary)] mb-6">Monitor 4 data requirements across 3 reference years for all 27 LGUs.</p>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="p-4 rounded-lg" style="background-color: var(--color-success-bg);">
                            <p class="text-headline font-heading" style="color: var(--color-success);">{{ $ppa->requirements->where('is_active', true)->count() }}</p>
                            <p class="text-sm text-[var(--color-tertiary)]">Requirements</p>
                        </div>
                        <div class="p-4 rounded-lg" style="background-color: var(--color-primary-light);">
                            <p class="text-headline font-heading" style="color: var(--color-primary);">
                                {{ $ppa->requirements->where('is_active', true)->sum(fn($r) => $r->referenceYears->where('is_active', true)->count()) }}
                            </p>
                            <p class="text-sm text-[var(--color-tertiary)]">Reference Years</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($ppa->requirements->where('is_active', true)->sortBy('sort_order') as $req)
                            <span class="chip chip-filter">{{ $req->name }}</span>
                        @endforeach
                    </div>
                </a>
            @endif

            <!-- PLDS-SBR Project Card -->
            @if($plds)
                <a href="{{ route('dashboard.plds') }}" class="card-elevated block hover:shadow-large transition-shadow duration-200">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs leading-none">
                            PLDS<br>SBR
                        </div>
                    </div>
                    <h3 class="text-subhead font-heading mb-4">PLDS-SBR</h3>
                    <p class="text-body text-[var(--color-tertiary)] mb-6">Monitor Business Masterlist for Statistical Business Register across 2 reference years.</p>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="p-4 rounded-lg" style="background-color: var(--color-primary-light);">
                            <p class="text-headline font-heading" style="color: var(--color-primary);">{{ $plds->requirements->where('is_active', true)->count() }}</p>
                            <p class="text-sm text-[var(--color-tertiary)]">Requirements</p>
                        </div>
                        <div class="p-4 rounded-lg" style="background-color: var(--color-secondary-light);">
                            <p class="text-headline font-heading" style="color: var(--color-secondary);">
                                {{ $plds->requirements->where('is_active', true)->sum(fn($r) => $r->referenceYears->where('is_active', true)->count()) }}
                            </p>
                            <p class="text-sm text-[var(--color-tertiary)]">Reference Years</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($plds->requirements->where('is_active', true)->sortBy('sort_order') as $req)
                            <span class="chip chip-filter">{{ $req->name }} ({{ $req->referenceYears->where('is_active', true)->pluck('year')->join(', ') }})</span>
                        @endforeach
                    </div>
                </a>
            @endif
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="py-16 bg-[var(--color-gray-50)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-headline font-heading text-center mb-10">Quick Actions</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="{{ route('submissions.business-masterlist') }}"
               class="card text-center hover:shadow-medium transition-shadow duration-200">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: var(--color-primary-light);">
                    <svg class="w-7 h-7" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-subhead font-heading mb-2">Submit Data</h3>
                <p class="text-body text-[var(--color-tertiary)]">Upload your LGU submissions for PPA or PLDS-SBR</p>
            </a>

            <a href="{{ route('dashboard.ppa') }}"
               class="card text-center hover:shadow-medium transition-shadow duration-200">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: var(--color-success-bg);">
                    <svg class="w-7 h-7" style="color: var(--color-success);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-subhead font-heading mb-2">PPA Dashboard</h3>
                <p class="text-body text-[var(--color-tertiary)]">Monitor PPA submission status across all LGUs</p>
            </a>

            <a href="{{ route('dashboard.plds') }}"
               class="card text-center hover:shadow-medium transition-shadow duration-200">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: var(--color-primary-light);">
                    <svg class="w-7 h-7" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-subhead font-heading mb-2">PLDS-SBR Dashboard</h3>
                <p class="text-body text-[var(--color-tertiary)]">Monitor PLDS-SBR submission status across all LGUs</p>
            </a>

            <a href="{{ route('lgu.directory') }}"
               class="card text-center hover:shadow-medium transition-shadow duration-200">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: var(--color-secondary-light);">
                    <svg class="w-7 h-7" style="color: var(--color-secondary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-subhead font-heading mb-2">LGU Directory</h3>
                <p class="text-body text-[var(--color-tertiary)]">Browse all 27 LGUs of Zamboanga del Norte</p>
            </a>
        </div>
    </div>
</section>
@endsection
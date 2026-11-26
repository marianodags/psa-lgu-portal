@extends('layouts.public')

@section('title', ' - Search Results')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-headline font-heading">Search Results</h1>
            @if($query)
                <p class="mt-2 text-white/80">Results for: <strong>{{ $query }}</strong></p>
            @endif
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($query && $results)
                <div class="space-y-8">
                    @if($results['lgus']->count() > 0)
                        <div class="card">
                            <div class="px-6 py-4 border-b" style="border-color: var(--color-gray-200); background-color: var(--color-gray-50);">
                                <h2 class="text-subhead font-heading flex items-center gap-2">
                                    <svg class="w-5 h-5" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    LGUs ({{ $results['lgus']->count() }})
                                </h2>
                            </div>
                            <div class="divide-y" style="border-color: var(--color-gray-200);">
                                @foreach($results['lgus'] as $lgu)
                                    <a href="{{ route('lgu.profile', $lgu) }}"
                                       class="block px-6 py-4 hover:shadow-subtle transition-shadow duration-150 flex items-center justify-between">
                                        <div>
                                            <p class="font-medium" style="color: var(--color-gray-900);">{{ $lgu->name }}</p>
                                            <p class="text-sm" style="color: var(--color-tertiary);">
                                                {{ $lgu->province?->name ?? 'No Province' }}, {{ $lgu->region->name }}
                                                <span class="ml-2 chip chip-status
                                                    {{ $lgu->type === 'City' ? 'chip-info' :
                                                       ($lgu->type === 'Municipality' ? 'chip-success' : 'chip-warning') }}">
                                                    {{ $lgu->type }}
                                                </span>
                                            </p>
                                        </div>
                                        <svg class="w-5 h-5" style="color: var(--color-tertiary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($results['projects']->count() > 0)
                        <div class="card">
                            <div class="px-6 py-4 border-b" style="border-color: var(--color-gray-200); background-color: var(--color-gray-50);">
                                <h2 class="text-subhead font-heading flex items-center gap-2">
                                    <svg class="w-5 h-5" style="color: var(--color-success);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    Projects ({{ $results['projects']->count() }})
                                </h2>
                            </div>
                            <div class="divide-y" style="border-color: var(--color-gray-200);">
                                @foreach($results['projects'] as $project)
                                    <a href="{{ route('dashboard.' . strtolower($project->code)) }}"
                                       class="block px-6 py-4 hover:shadow-subtle transition-shadow duration-150">
                                        <p class="font-medium" style="color: var(--color-gray-900);">{{ $project->name }}</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">{{ $project->code }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($results['requirements']->count() > 0)
                        <div class="card">
                            <div class="px-6 py-4 border-b" style="border-color: var(--color-gray-200); background-color: var(--color-gray-50);">
                                <h2 class="text-subhead font-heading flex items-center gap-2">
                                    <svg class="w-5 h-5" style="color: var(--color-warning);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Requirements ({{ $results['requirements']->count() }})
                                </h2>
                            </div>
                            <div class="divide-y" style="border-color: var(--color-gray-200);">
                                @foreach($results['requirements'] as $req)
                                    <a href="{{ route('submissions.index', ['requirement_id' => $req->id]) }}"
                                       class="block px-6 py-4 hover:shadow-subtle transition-shadow duration-150">
                                        <p class="font-medium" style="color: var(--color-gray-900);">{{ $req->name }}</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">{{ $req->project->code }} • {{ $req->code }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($results['reference_years']->count() > 0)
                        <div class="card">
                            <div class="px-6 py-4 border-b" style="border-color: var(--color-gray-200); background-color: var(--color-gray-50);">
                                <h2 class="text-subhead font-heading flex items-center gap-2">
                                    <svg class="w-5 h-5" style="color: var(--color-secondary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Reference Years ({{ $results['reference_years']->count() }})
                                </h2>
                            </div>
                            <div class="divide-y" style="border-color: var(--color-gray-200);">
                                @foreach($results['reference_years'] as $year)
                                    <a href="{{ route('submissions.index', ['reference_year_id' => $year->id]) }}"
                                       class="block px-6 py-4 hover:shadow-subtle transition-shadow duration-150">
                                        <p class="font-medium" style="color: var(--color-gray-900);">{{ $year->display_label }}</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">{{ $year->requirement->project->code }} - {{ $year->requirement->name }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @elseif($query)
                <div class="card text-center py-16">
                    <svg class="mx-auto h-16 w-16" style="color: var(--color-gray-400);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <h3 class="mt-4 text-subhead font-heading">No results found</h3>
                    <p class="mt-2" style="color: var(--color-tertiary);">No matches for "<strong>{{ $query }}</strong>". Try different keywords.</p>
                </div>
            @else
                <div class="card text-center py-16">
                    <svg class="mx-auto h-16 w-16" style="color: var(--color-gray-400);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <h3 class="mt-4 text-subhead font-heading">Search the Portal</h3>
                    <p class="mt-2" style="color: var(--color-tertiary);">Enter keywords to find LGUs, projects, requirements, or reference years.</p>
                    <form action="{{ route('search') }}" method="GET" class="mt-6 max-w-md mx-auto">
                        <div class="flex gap-2">
                            <input type="search"
                                   name="q"
                                   placeholder="Search..."
                                   class="input-field flex-1 text-lg"
                                   autofocus>
                            <button type="submit"
                                    class="btn btn-primary btn-lg">
                                Search
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
@extends('layouts.public')

@section('title', ' - LGU Directory')

@section('content')
<section class="py-12 bg-[var(--color-background)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-headline font-heading">LGU Directory</h1>
            <p class="mt-2" style="color: var(--color-tertiary);">Find your LGU and access submission links for active programs.</p>
        </div>

        <!-- Search and Filters -->
        <div class="card mb-8">
            <form method="GET" action="{{ route('lgu.directory') }}" class="space-y-4 md:space-y-0 md:grid md:grid-cols-4 md:gap-4">
                <div class="input-wrapper md:col-span-2">
                    <label for="search" class="input-label">Search LGU</label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search by LGU name..."
                           class="input-field">
                </div>
                <div class="input-wrapper">
                    <label for="region" class="input-label">Region</label>
                    <select id="region" name="region_id" class="input-field">
                        <option value="">All Regions</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}" {{ request('region_id') == $region->id ? 'selected' : '' }}>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="input-wrapper">
                    <label for="province" class="input-label">Province</label>
                    <select id="province" name="province_id" class="input-field">
                        <option value="">All Provinces</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}" {{ request('province_id') == $province->id ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        <!-- Results -->
        <div class="table-container card" style="padding: 0;">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">LGU</th>
                            <th class="px-4 py-3">Province</th>
                            <th class="px-4 py-3">Region</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Submission Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lgus as $lgu)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium" style="color: var(--color-gray-900);">{{ $lgu->name }}</td>
                                <td class="px-4 py-3 text-sm" style="color: var(--color-tertiary);">{{ $lgu->province->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm" style="color: var(--color-tertiary);">{{ $lgu->region->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="chip chip-status
                                        {{ $lgu->type === 'City' ? 'chip-info' :
                                           ($lgu->type === 'Municipality' ? 'chip-success' : 'chip-warning') }}">
                                        {{ $lgu->type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($lgu->hasSubmissionLink())
                                        <a href="{{ $lgu->submission_url }}" target="_blank" rel="noopener noreferrer"
                                           class="btn btn-primary btn-sm flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            Go to Submission
                                        </a>
                                    @else
                                        <span class="text-sm" style="color: var(--color-tertiary);">Submission link not yet available</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center" style="color: var(--color-tertiary);">
                                    <svg class="mx-auto h-12 w-12" style="color: var(--color-gray-400);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="mt-2">No LGUs found matching your criteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-4 py-3 border-t" style="border-color: var(--color-gray-200);">
                {{ $lgus->links() }}
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const regionSelect = document.getElementById('region');
    const provinceSelect = document.getElementById('province');

    if (regionSelect && provinceSelect) {
        regionSelect.addEventListener('change', function() {
            const regionId = this.value;
            // In a real implementation, this would fetch provinces via AJAX
            // For now, the form will submit and reload with filtered provinces
            this.form.submit();
        });
    }
});
</script>
@endpush
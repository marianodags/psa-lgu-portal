@extends('layouts.public')

@section('title', ' - 2019 PSIC Reference')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-headline font-heading">2019 Philippine Standard Industrial Classification (PSIC)</h1>
            <p class="mt-2 text-white/80 max-w-2xl">Search and reference the 2019 PSIC codes for business classification.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card">
                <div class="input-wrapper mb-8">
                    <label for="psic-search" class="input-label">Search PSIC Codes</label>
                    <div class="flex gap-2">
                        <input type="search"
                               id="psic-search"
                               placeholder="Search by code, description, or keyword..."
                               class="input-field"
                               x-model="searchQuery"
                               @input.debounce.300ms="filterResults()">
                    </div>
                </div>

                <div x-data="{ searchQuery: '', results: @json([]) }" x-init="fetchAllCodes()">
                    <div class="table-container" style="padding: 0;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3">Code</th>
                                    <th class="px-4 py-3">Description</th>
                                    <th class="px-4 py-3">Level</th>
                                </tr>
                            </thead>
                            <tbody x-ref="tableBody">
                                <template x-for="item in results" :key="item.code">
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-mono" style="color: var(--color-gray-900);" x-text="item.code"></td>
                                        <td class="px-4 py-3 text-sm" style="color: var(--color-tertiary);" x-text="item.description"></td>
                                        <td class="px-4 py-3 text-sm" style="color: var(--color-tertiary);" x-text="item.level"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div x-show="results.length === 0 && searchQuery" class="text-center py-8" style="color: var(--color-tertiary);">
                        No matching PSIC codes found.
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
// In a real implementation, this would fetch from a PSIC database table
// For now, this is a placeholder structure
function fetchAllCodes() {
    // Placeholder - would load from database
    console.log('PSIC search ready');
}

function filterResults() {
    // Placeholder - would filter results based on searchQuery
    console.log('Filtering:', this.searchQuery);
}
</script>
@endpush
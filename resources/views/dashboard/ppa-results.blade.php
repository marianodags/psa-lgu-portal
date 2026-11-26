@extends('layouts.public')

@section('title', ' - PPA Results')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <span class="text-lg lg:text-xl font-bold text-green-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-orange-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-gray-200">A</span>
            </div>
            <h1 class="text-headline font-heading">PPA Results</h1>
            <p class="mt-2 text-white/80 max-w-2xl">View approved and published Provincial Product Accounts results.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card-elevated text-center py-16">
                <svg class="mx-auto h-16 w-16" style="color: var(--color-tertiary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-4 text-subhead font-heading" style="color: var(--color-gray-900);">PPA Results Coming Soon</h3>
                <p class="mt-2" style="color: var(--color-tertiary);">Approved PPA results will be published here once available.</p>
            </div>
        </div>
    </section>
</div>
@endsection
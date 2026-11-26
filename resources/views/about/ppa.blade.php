@extends('layouts.public')

@section('title', ' - About PPA')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <span class="text-lg lg:text-xl font-bold text-green-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-orange-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-gray-200">A</span>
            </div>
            <h1 class="text-headline font-heading">About Provincial Product Accounts (PPA)</h1>
            <p class="mt-2 text-white/80 max-w-2xl">Learn about the PPA project and its data requirements.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="card">
                <h2 class="text-subhead font-heading mb-4">What is PPA?</h2>
                <p class="leading-relaxed" style="color: var(--color-tertiary);">
                    The Provincial Product Accounts (PPA) is a statistical project of the Philippine Statistics Authority (PSA)
                    that measures the economic performance of provinces through Gross Domestic Product (GDP) and other economic indicators.
                    The PPA provides a comprehensive picture of the economic structure and growth of each province,
                    enabling evidence-based planning and policy-making at the local level.
                </p>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Data Requirements</h2>
                <p class="mb-4" style="color: var(--color-tertiary);">The PPA requires the following data submissions from LGUs:</p>
                <div class="space-y-4">
                    <div class="p-4 rounded-lg border flex gap-4" style="border-color: var(--color-success-bg); background-color: var(--color-success-bg);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: var(--color-success);">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold" style="color: var(--color-success);">1. Business Masterlist</h3>
                            <p style="color: var(--color-tertiary);">Comprehensive list of business establishments in the LGU.</p>
                            <p class="text-sm mt-1" style="color: var(--color-tertiary);">Reference years: 2024, 2025, 2026</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-lg border flex gap-4" style="border-color: var(--color-warning-bg); background-color: var(--color-warning-bg);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: var(--color-warning);">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold" style="color: var(--color-warning);">2. Local Government Construction Projects</h3>
                            <p style="color: var(--color-tertiary);">Inventory of LGU construction projects.</p>
                            <p class="text-sm mt-1" style="color: var(--color-tertiary);">Reference years: 2024, 2025, 2026</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-lg border flex gap-4" style="border-color: var(--color-gray-200); background-color: var(--color-gray-50);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: var(--color-tertiary);">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold" style="color: var(--color-gray-900);">3. Inventory of Government Human Resource</h3>
                            <p style="color: var(--color-tertiary);">Inventory of government personnel in the LGU.</p>
                            <p class="text-sm mt-1" style="color: var(--color-tertiary);">Reference years: 2024, 2025, 2026</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-lg border flex gap-4" style="border-color: var(--color-primary-light); background-color: var(--color-primary-light);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: var(--color-primary);">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold" style="color: var(--color-primary);">4. Designated Focal Person for PPA</h3>
                            <p style="color: var(--color-tertiary);">Contact information of the designated PPA focal person.</p>
                            <p class="text-sm mt-1" style="color: var(--color-tertiary);">Reference years: 2024, 2025, 2026</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Submission Timeline</h2>
                <p class="mb-4" style="color: var(--color-tertiary);">Each requirement follows an annual submission cycle:</p>
                <ul class="space-y-2" style="color: var(--color-tertiary);">
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Opening:</strong> January 1</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Deadline:</strong> March 31</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Review Period:</strong> April – June</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Publication:</strong> Q3–Q4 of the same year</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
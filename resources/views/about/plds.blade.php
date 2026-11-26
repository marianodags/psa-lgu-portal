@extends('layouts.public')

@section('title', ' - About PLDS-SBR')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs leading-none">
                    PLDS<br>SBR
                </div>
            </div>
            <h1 class="text-headline font-heading">About PLDS-SBR</h1>
            <p class="mt-2 text-white/80 max-w-2xl">Learn about the PSA–LGU Data Sharing for the Statistical Business Register.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="card">
                <h2 class="text-subhead font-heading mb-4">What is PLDS-SBR?</h2>
                <p class="leading-relaxed" style="color: var(--color-tertiary);">
                    The PSA–LGU Data Sharing for the Statistical Business Register (PLDS-SBR) is a collaborative project
                    between the Philippine Statistics Authority and Local Government Units to maintain a comprehensive,
                    up-to-date register of business establishments nationwide.
                    The Statistical Business Register (SBR) serves as the primary sampling frame for PSA's economic censuses
                    and surveys, ensuring accurate and representative economic statistics.
                </p>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Data Requirements</h2>
                <p class="mb-4" style="color: var(--color-tertiary);">The PLDS-SBR requires the following data submissions from LGUs:</p>
                <div class="space-y-4">
                    <div class="p-4 rounded-lg border flex gap-4" style="border-color: var(--color-primary-light); background-color: var(--color-primary-light);">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: var(--color-primary);">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 2a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V4a2 2 0 00-2-2H3zm2 2v10h10V4H5z"></path>
                                <path d="M7 7h6v2H7V7zm0 4h6v2H7v-2zM7 7v6"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold" style="color: var(--color-primary);">Business Masterlist</h3>
                            <p style="color: var(--color-tertiary);">Comprehensive list of business establishments for the Statistical Business Register.</p>
                            <p class="text-sm mt-1" style="color: var(--color-tertiary);">Reference years: 2026, 2027 (Partial)</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-4 rounded-lg border flex items-start gap-3" style="border-color: var(--color-warning-bg); background-color: var(--color-warning-bg);">
                    <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-warning);" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-sm" style="color: var(--color-warning);"><strong>Note:</strong> The Business Masterlist under PLDS-SBR is separate from the PPA Business Masterlist. They have different reference years, templates, and submission processes.</p>
                </div>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Submission Timeline</h2>
                <p class="mb-4" style="color: var(--color-tertiary);">The PLDS-SBR follows a different timeline from PPA:</p>
                <ul class="space-y-2" style="color: var(--color-tertiary);">
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>2026 Reference Year:</strong> Opens January 1, 2026 – Deadline June 30, 2026</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>2027 (Partial) Reference Year:</strong> Opens January 1, 2027 – Deadline June 30, 2027</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Data Processing:</strong> July – December of each reference year</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>SBR Update:</strong> Annual update cycle</span>
                    </li>
                </ul>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Importance of the SBR</h2>
                <p class="mb-4" style="color: var(--color-tertiary);">The Statistical Business Register is essential for:</p>
                <ul class="space-y-2 list-disc list-inside" style="color: var(--color-tertiary);">
                    <li>Providing a complete and accurate frame for economic censuses and surveys</li>
                    <li>Reducing respondent burden through coordinated data collection</li>
                    <li>Ensuring consistency in business classification using the 2019 PSIC</li>
                    <li>Supporting local economic planning and development</li>
                    <li>Enabling production of timely economic statistics</li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
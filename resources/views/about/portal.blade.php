@extends('layouts.public')

@section('title', ' - About the Portal')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-headline font-heading">About the Portal</h1>
            <p class="mt-2 text-white/80 max-w-2xl">Learn about the PSA-LGU Submission and Monitoring Portal.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Portal Overview</h2>
                <p class="leading-relaxed" style="color: var(--color-tertiary);">
                    The PSA–LGU Submission and Monitoring Portal is a centralized platform developed by the Philippine Statistics Authority (PSA)
                    to streamline the collection, monitoring, and management of statistical data submissions from Local Government Units (LGUs).
                    The portal supports two major statistical projects:
                </p>
                <ul class="mt-4 space-y-3" style="color: var(--color-tertiary);">
                    <li class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm" style="background-color: var(--color-primary-light); color: var(--color-primary);">1</span>
                        <span><strong>Provincial Product Accounts (PPA)</strong> - Measures the economic performance of provinces through GDP and other economic indicators.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm" style="background-color: var(--color-primary-light); color: var(--color-primary);">2</span>
                        <span><strong>PSA–LGU Data Sharing for the Statistical Business Register (PLDS-SBR)</strong> - Maintains a comprehensive register of business establishments nationwide.</span>
                    </li>
                </ul>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Key Features</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">LGU-Friendly Submission</h3>
                        <p class="text-sm" style="color: var(--color-tertiary);">Simple, guided submission process with drag-and-drop file uploads and draft saving.</p>
                    </div>
                    <div class="p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">Real-time Monitoring</h3>
                        <p class="text-sm" style="color: var(--color-tertiary);">PSA administrators can track submission status across all LGUs in real-time.</p>
                    </div>
                    <div class="p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">Role-Based Access</h3>
                        <p class="text-sm" style="color: var(--color-tertiary);">Secure access control for super admins, project admins, and LGU users.</p>
                    </div>
                    <div class="p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">Multi-Year Support</h3>
                        <p class="text-sm" style="color: var(--color-tertiary);">Manage submissions across multiple reference years for each requirement.</p>
                    </div>
                    <div class="p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">Revision Workflow</h3>
                        <p class="text-sm" style="color: var(--color-tertiary);">Built-in review, approval, and revision cycle with detailed history tracking.</p>
                    </div>
                    <div class="p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">Reporting & Export</h3>
                        <p class="text-sm" style="color: var(--color-tertiary);">Generate compliance reports and export data to Excel or PDF formats.</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Supported LGUs</h2>
                <p class="mb-4" style="color: var(--color-tertiary);">The portal currently supports the 27 LGUs of Zamboanga del Norte:</p>
                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3 text-sm" style="color: var(--color-tertiary);">
                    @foreach(['Manukan', 'Labason', 'Polanco', 'Siocon', 'Sirawai', 'Jose Dalman', 'Gutalac', 'Tampilisan', 'Katipunan', 'Leon B. Postigo', 'Mutia', 'Pres. Manuel A. Roxas', 'La Libertad', 'Sibutad', 'Sergio Osmeña Sr.', 'Godod', 'Piñan', 'Sindangan', 'Siayan', 'Baliguian', 'Salug', 'Sibuco', 'Rizal', 'Kalawit', 'Liloy', 'Dipolog City', 'Dapitan City'] as $lgu)
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" style="color: var(--color-success);" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $lgu }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Contact Information</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">Philippine Statistics Authority</h3>
                        <address class="not-italic space-y-1" style="color: var(--color-tertiary);">
                            <p>PSA Complex, East Avenue</p>
                            <p>Diliman, Quezon City 1101</p>
                            <p>Philippines</p>
                        </address>
                    </div>
                    <div>
                        <h3 class="font-semibold mb-2" style="color: var(--color-gray-900);">Technical Support</h3>
                        <ul class="space-y-1" style="color: var(--color-tertiary);">
                            <li>Email: lgu-submissions@psa.gov.ph</li>
                            <li>Hours: Monday–Friday, 8:00 AM – 5:00 PM (PHT)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
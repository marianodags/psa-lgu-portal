@extends('layouts.public')

@section('title', ' - Submission Guidelines')

@section('content')
<section class="py-12 bg-[var(--color-background)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <h1 class="text-headline font-heading">Submission Guidelines</h1>
            <p class="mt-3" style="color: var(--color-tertiary);">Step-by-step instructions for submitting your LGU requirements to the PSA.</p>
        </div>

        <!-- Step 1 -->
        <div class="card mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: var(--color-primary-light);">
                    <span class="text-xl font-bold" style="color: var(--color-primary);">1</span>
                </div>
                <div>
                    <h3 class="text-subhead font-heading">Access Your Submission Link</h3>
                    <p class="mt-2" style="color: var(--color-tertiary);">
                        Visit the <a href="{{ route('lgu.directory') }}" class="underline" style="color: var(--color-primary);">LGU Directory</a>
                        and find your LGU. Click the "Go to Submission" button to access your assigned Google Drive or Google Forms link.
                    </p>
                    <div class="mt-3 p-3 rounded-lg border flex items-start gap-3" style="border-color: var(--color-primary-light); background-color: var(--color-primary-light);">
                        <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm" style="color: var(--color-primary);"><strong>Note:</strong> Each LGU has a unique submission link. Do not use another LGU's link.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="card mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: var(--color-primary-light);">
                    <span class="text-xl font-bold" style="color: var(--color-primary);">2</span>
                </div>
                <div>
                    <h3 class="text-subhead font-heading">Review Requirements</h3>
                    <p class="mt-2" style="color: var(--color-tertiary);">
                        Before starting your submission, review the active submission programs and their required documents.
                        Each program has specific requirements listed in the program details.
                    </p>
                    <div class="mt-3">
                        <h4 class="text-sm font-medium" style="color: var(--color-gray-900);">Common Required Documents:</h4>
                        <ul class="mt-2 space-y-1 text-sm list-disc list-inside" style="color: var(--color-tertiary);">
                            <li>LGU Profile Sheet</li>
                            <li>Demographic Data Sheet</li>
                            <li>Economic Indicators Sheet</li>
                            <li>Social Services Sheet</li>
                            <li>Infrastructure Inventory Sheet</li>
                            <li>Financial Report Sheet</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="card mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: var(--color-primary-light);">
                    <span class="text-xl font-bold" style="color: var(--color-primary);">3</span>
                </div>
                <div>
                    <h3 class="text-subhead font-heading">Prepare Your Documents</h3>
                    <p class="mt-2" style="color: var(--color-tertiary);">
                        Gather all required documents and ensure they are complete, accurate, and properly formatted.
                        For Google Drive submissions, download the template, fill it out, and upload the completed file.
                        For Google Forms, have all data ready before starting the form.
                    </p>
                    <div class="mt-3 p-3 rounded-lg border flex items-start gap-3" style="border-color: var(--color-warning-bg); background-color: var(--color-warning-bg);">
                        <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-warning);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm" style="color: var(--color-warning);"><strong>Important:</strong> Incomplete submissions will be returned for revision. Double-check all required fields before submitting.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="card mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: var(--color-primary-light);">
                    <span class="text-xl font-bold" style="color: var(--color-primary);">4</span>
                </div>
                <div>
                    <h3 class="text-subhead font-heading">Submit Before Deadline</h3>
                    <p class="mt-2" style="color: var(--color-tertiary);">
                        Submit your completed requirements before the program deadline. Late submissions may be marked as overdue
                        and could affect your LGU's compliance rating.
                    </p>
                    <div class="mt-3">
                        <h4 class="text-sm font-medium" style="color: var(--color-gray-900);">Submission Statuses:</h4>
                        <ul class="mt-2 space-y-1 text-sm list-disc list-inside" style="color: var(--color-tertiary);">
                            <li><span class="font-medium">Not Yet Submitted:</span> No submission received</li>
                            <li><span class="font-medium">Submitted:</span> Received and under review</li>
                            <li><span class="font-medium">For Revision:</span> Incomplete or incorrect - resubmission required</li>
                            <li><span class="font-medium">Accepted:</span> Complete and verified</li>
                            <li><span class="font-medium">Overdue:</span> Past deadline without submission</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 5 -->
        <div class="card mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: var(--color-primary-light);">
                    <span class="text-xl font-bold" style="color: var(--color-primary);">5</span>
                </div>
                <div>
                    <h3 class="text-subhead font-heading">Track Your Submission</h3>
                    <p class="mt-2" style="color: var(--color-tertiary);">
                        After submission, the PSA will review your documents. You can check the status through your LGU's portal.
                        If revisions are needed, you will be notified with specific feedback.
                    </p>
                </div>
            </div>
        </div>

        <!-- Important Reminders -->
        <div class="card mb-8" style="border-color: var(--color-primary-light); background-color: var(--color-primary-light);">
            <h3 class="text-subhead font-heading mb-4" style="color: var(--color-primary);">Important Reminders</h3>
            <ul class="space-y-2 text-sm" style="color: var(--color-primary);">
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Ensure all data is accurate and up-to-date before submission</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Keep a copy of all submitted documents for your records</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Submit well before the deadline to avoid technical issues</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Contact your PSA regional office if you encounter issues with your submission link</span>
                </li>
            </ul>
        </div>

        <!-- Contact Information -->
        <div class="card">
            <h3 class="text-subhead font-heading mb-4">Need Help?</h3>
            <div class="grid gap-4 md:grid-cols-3">
                <div class="text-center p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                    <svg class="mx-auto h-8 w-8" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <h4 class="mt-2 font-medium" style="color: var(--color-gray-900);">Email Support</h4>
                    <p class="text-sm mt-1" style="color: var(--color-tertiary);">lgu-submissions@psa.gov.ph</p>
                </div>
                <div class="text-center p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                    <svg class="mx-auto h-8 w-8" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <h4 class="mt-2 font-medium" style="color: var(--color-gray-900);">PSA Central Office</h4>
                    <p class="text-sm mt-1" style="color: var(--color-tertiary);">PSA Complex, East Avenue<br>Diliman, Quezon City</p>
                </div>
                <div class="text-center p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                    <svg class="mx-auto h-8 w-8" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h4 class="mt-2 font-medium" style="color: var(--color-gray-900);">Office Hours</h4>
                    <p class="text-sm mt-1" style="color: var(--color-tertiary);">Monday - Friday<br>8:00 AM - 5:00 PM (PHT)</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
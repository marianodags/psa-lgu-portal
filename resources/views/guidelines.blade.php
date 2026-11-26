@extends('layouts.public')

@section('title', ' - Submission Guidelines')

@section('content')
<section class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">Submission Guidelines</h1>
            <p class="mt-3 text-gray-600">Step-by-step instructions for submitting your LGU requirements to the PSA.</p>
        </div>

        <!-- Step 1 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-blue-600">1</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Access Your Submission Link</h3>
                    <p class="mt-2 text-gray-600">
                        Visit the <a href="{{ route('lgu.directory') }}" class="text-blue-600 hover:text-blue-800 underline">LGU Directory</a>
                        and find your LGU. Click the "Go to Submission" button to access your assigned Google Drive or Google Forms link.
                    </p>
                    <div class="mt-3 p-3 bg-blue-50 rounded-lg border border-blue-100">
                        <p class="text-sm text-blue-800"><strong>Note:</strong> Each LGU has a unique submission link. Do not use another LGU's link.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-blue-600">2</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Review Requirements</h3>
                    <p class="mt-2 text-gray-600">
                        Before starting your submission, review the active submission programs and their required documents.
                        Each program has specific requirements listed in the program details.
                    </p>
                    <div class="mt-3">
                        <h4 class="text-sm font-medium text-gray-900">Common Required Documents:</h4>
                        <ul class="mt-2 space-y-1 text-sm text-gray-600 list-disc list-inside">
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
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-blue-600">3</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Prepare Your Documents</h3>
                    <p class="mt-2 text-gray-600">
                        Gather all required documents and ensure they are complete, accurate, and properly formatted.
                        For Google Drive submissions, download the template, fill it out, and upload the completed file.
                        For Google Forms, have all data ready before starting the form.
                    </p>
                    <div class="mt-3 p-3 bg-yellow-50 rounded-lg border border-yellow-100">
                        <p class="text-sm text-yellow-800"><strong>Important:</strong> Incomplete submissions will be returned for revision. Double-check all required fields before submitting.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-blue-600">4</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Submit Before Deadline</h3>
                    <p class="mt-2 text-gray-600">
                        Submit your completed requirements before the program deadline. Late submissions may be marked as overdue
                        and could affect your LGU's compliance rating.
                    </p>
                    <div class="mt-3">
                        <h4 class="text-sm font-medium text-gray-900">Submission Statuses:</h4>
                        <ul class="mt-2 space-y-1 text-sm text-gray-600 list-disc list-inside">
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
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
            <div class="flex gap-4">
                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold text-blue-600">5</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Track Your Submission</h3>
                    <p class="mt-2 text-gray-600">
                        After submission, the PSA will review your documents. You can check the status through your LGU's portal.
                        If revisions are needed, you will be notified with specific feedback.
                    </p>
                </div>
            </div>
        </div>

        <!-- Important Reminders -->
        <div class="bg-blue-50 rounded-xl border border-blue-100 p-6 mb-8">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">Important Reminders</h3>
            <ul class="space-y-2 text-sm text-blue-800">
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Ensure all data is accurate and up-to-date before submission</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Keep a copy of all submitted documents for your records</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Submit well before the deadline to avoid technical issues</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Contact your PSA regional office if you encounter issues with your submission link</span>
                </li>
            </ul>
        </div>

        <!-- Contact Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Need Help?</h3>
            <div class="grid gap-4 md:grid-cols-3">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <svg class="mx-auto h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <h4 class="mt-2 font-medium text-gray-900">Email Support</h4>
                    <p class="text-sm text-gray-600 mt-1">lgu-submissions@psa.gov.ph</p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <svg class="mx-auto h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <h4 class="mt-2 font-medium text-gray-900">PSA Central Office</h4>
                    <p class="text-sm text-gray-600 mt-1">PSA Complex, East Avenue<br>Diliman, Quezon City</p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <svg class="mx-auto h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h4 class="mt-2 font-medium text-gray-900">Office Hours</h4>
                    <p class="text-sm text-gray-600 mt-1">Monday - Friday<br>8:00 AM - 5:00 PM (PHT)</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
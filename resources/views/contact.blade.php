@extends('layouts.public')

@section('title', ' - Contact Us')

@section('content')
<section class="py-12 bg-[var(--color-background)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <h1 class="text-headline font-heading">Contact Us</h1>
            <p class="mt-3" style="color: var(--color-tertiary);">Get in touch with the PSA LGU Submission Portal team</p>
        </div>

        <div class="grid gap-8 md:grid-cols-2">
            <!-- Contact Info -->
            <div class="card">
                <h3 class="text-subhead font-heading mb-6">Contact Information</h3>

                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: var(--color-primary-light);">
                            <svg class="w-6 h-6" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium" style="color: var(--color-gray-900);">Email</h4>
                            <p class="mt-1" style="color: var(--color-tertiary);">lgu-submissions@psa.gov.ph</p>
                            <p style="color: var(--color-tertiary);">support@psa.gov.ph</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: var(--color-primary-light);">
                            <svg class="w-6 h-6" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium" style="color: var(--color-gray-900);">Address</h4>
                            <p class="mt-1" style="color: var(--color-tertiary);">Philippine Statistics Authority</p>
                            <p style="color: var(--color-tertiary);">PSA Complex, East Avenue</p>
                            <p style="color: var(--color-tertiary);">Diliman, Quezon City 1101</p>
                            <p style="color: var(--color-tertiary);">Philippines</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: var(--color-primary-light);">
                            <svg class="w-6 h-6" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium" style="color: var(--color-gray-900);">Office Hours</h4>
                            <p class="mt-1" style="color: var(--color-tertiary);">Monday - Friday</p>
                            <p style="color: var(--color-tertiary);">8:00 AM - 5:00 PM (PHT)</p>
                            <p style="color: var(--color-tertiary);">Closed on weekends and holidays</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="card">
                <h3 class="text-subhead font-heading mb-6">Send a Message</h3>

                <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                    @csrf

                    <div class="input-wrapper">
                        <label for="name" class="input-label">Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" required class="input-field">
                    </div>

                    <div class="input-wrapper">
                        <label for="email" class="input-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" required class="input-field">
                    </div>

                    <div class="input-wrapper">
                        <label for="lgu" class="input-label">LGU (if applicable)</label>
                        <input type="text" id="lgu" name="lgu" class="input-field"
                               placeholder="e.g., Quezon City, Manila, etc.">
                    </div>

                    <div class="input-wrapper">
                        <label for="subject" class="input-label">Subject <span class="text-red-500">*</span></label>
                        <select id="subject" name="subject" required class="input-field">
                            <option value="">Select a subject</option>
                            <option value="submission_issue">Submission Link Issue</option>
                            <option value="document_question">Document Requirements Question</option>
                            <option value="deadline_inquiry">Deadline Inquiry</option>
                            <option value="technical_support">Technical Support</option>
                            <option value="general">General Inquiry</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="input-wrapper">
                        <label for="message" class="input-label">Message <span class="text-red-500">*</span></label>
                        <textarea id="message" name="message" rows="5" required class="input-field resize-y"
                                  placeholder="Describe your concern or question..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-full">
                        Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="mt-16">
            <h2 class="text-headline font-heading text-center mb-8">Frequently Asked Questions</h2>
            <div class="space-y-4">
                @foreach($faqs as $faq)
                    <details class="card group">
                        <summary class="cursor-pointer list-none flex items-center justify-between p-6">
                            <h3 class="text-subhead font-heading">{{ $faq['question'] }}</h3>
                            <svg class="w-5 h-5 transition-transform duration-200 group-open:rotate-180" style="color: var(--color-tertiary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </summary>
                        <div class="px-6 pb-6 pt-0 border-t" style="border-color: var(--color-gray-200);">
                            <p style="color: var(--color-tertiary);">{{ $faq['answer'] }}</p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
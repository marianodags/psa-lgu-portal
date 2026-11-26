@extends('layouts.public')

@section('title', ' - Focal Person Submission')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <span class="text-lg lg:text-xl font-bold text-green-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-orange-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-gray-200">A</span>
            </div>
            <h1 class="text-headline font-heading">Designated Focal Person for PPA</h1>
            <p class="mt-2 text-white/80 max-w-2xl">Submit or update the designated PPA focal person information for the selected reference year.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($requirement)
                <div class="card-elevated">
                    <form method="POST" action="{{ route('submissions.focal-person.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <input type="hidden" name="project_requirement_id" value="{{ $requirement->id }}">

                        <div class="input-wrapper">
                            <label for="reference_year_id" class="input-label">Reference Year <span class="text-red-500">*</span></label>
                            <select id="reference_year_id" name="reference_year_id" required class="input-field">
                                <option value="">Select reference year</option>
                                @foreach($requirement->referenceYears as $year)
                                    <option value="{{ $year->id }}">{{ $year->display_label }} (Deadline: {{ $year->deadline?->format('M d, Y') }})</option>
                                @endforeach
                            </select>
                        </div>

                        @if(auth()->user()->isAdmin())
                            <div class="input-wrapper">
                                <label for="lgu_id" class="input-label">LGU <span class="text-red-500">*</span></label>
                                <select id="lgu_id" name="lgu_id" required class="input-field">
                                    <option value="">Select LGU</option>
                                    @foreach(\App\Models\Lgu::active()->with('province')->get() as $lgu)
                                        <option value="{{ $lgu->id }}">{{ $lgu->name }} ({{ $lgu->province?->name ?? 'No Province' }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="lgu_id" value="{{ auth()->user()->lgu_id }}">
                            <div class="p-4 rounded-lg border flex items-center gap-3" style="border-color: var(--color-primary-light); background-color: var(--color-primary-light);">
                                <svg class="w-5 h-5 flex-shrink-0" style="color: var(--color-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <p class="text-sm" style="color: var(--color-primary);">Submitting as: <strong>{{ auth()->user()->lgu->name }}</strong></p>
                            </div>
                        @endif

                        <!-- Focal Person Details -->
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="input-wrapper">
                                <label for="focal_name" class="input-label">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" id="focal_name" name="focal_name" required class="input-field">
                            </div>
                            <div class="input-wrapper">
                                <label for="focal_position" class="input-label">Position <span class="text-red-500">*</span></label>
                                <input type="text" id="focal_position" name="focal_position" required class="input-field">
                            </div>
                            <div class="input-wrapper">
                                <label for="focal_email" class="input-label">Email <span class="text-red-500">*</span></label>
                                <input type="email" id="focal_email" name="focal_email" required class="input-field">
                            </div>
                            <div class="input-wrapper">
                                <label for="focal_phone" class="input-label">Phone Number <span class="text-red-500">*</span></label>
                                <input type="tel" id="focal_phone" name="focal_phone" required class="input-field">
                            </div>
                        </div>

                        <div class="input-wrapper">
                            <label for="focal_office" class="input-label">Office/Department <span class="text-red-500">*</span></label>
                            <input type="text" id="focal_office" name="focal_office" required class="input-field">
                        </div>

                        <div class="input-wrapper">
                            <label class="input-label">Designation Letter <span class="text-red-500">*</span></label>
                            <input type="file" name="file" accept=".pdf,.jpg,.png" required
                                   class="input-field file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium"
                                   style="background-color: var(--color-primary-light); color: var(--color-primary);">
                            <p class="input-helper">Accepted formats: .pdf, .jpg, .png (Max 5MB)</p>
                        </div>

                        <div class="flex gap-4 pt-4 border-t" style="border-color: var(--color-gray-200);">
                            <button type="submit" name="action" value="submit"
                                    class="btn btn-primary btn-lg flex-1">
                                Submit
                            </button>
                            <button type="submit" name="action" value="draft"
                                    class="btn btn-secondary btn-lg flex-1">
                                Save as Draft
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="card text-center py-12">
                    <p style="color: var(--color-tertiary);">Focal person requirement not configured.</p>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
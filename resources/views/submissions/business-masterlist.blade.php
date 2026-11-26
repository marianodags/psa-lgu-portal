@extends('layouts.public')

@section('title', ' - Business Masterlist Submission')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <!-- Page Header -->
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-4">
                <span class="text-lg lg:text-xl font-bold text-green-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-orange-400">P</span>
                <span class="text-lg lg:text-xl font-bold text-gray-200">A</span>
                <span class="hidden md:inline-block text-xs leading-tight text-gray-200 font-medium uppercase tracking-tighter ml-2">
                    PROVINCIAL<br>PRODUCT ACCOUNTS
                </span>
            </div>
            <h1 class="text-headline font-heading">Business Masterlist Submission</h1>
            <p class="mt-2 text-white/80 max-w-2xl">Submit the comprehensive list of business establishments in your LGU for the selected reference year.</p>
        </div>
    </section>

    <!-- Submission Form -->
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card-elevated">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-lg" style="background-color: var(--color-success-bg); border: 1px solid #A7F3D0; color: var(--color-success);">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('submissions.business-masterlist.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Project Selection (PPA or PLDS-SBR) -->
                    <div class="input-wrapper">
                        <label for="project_id" class="input-label">Project <span class="text-red-500">*</span></label>
                        <select id="project_id" name="project_id" required class="input-field"
                                wire:model.live="selectedProjectId">
                            <option value="">Select a project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }} ({{ $project->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Reference Year Selection -->
                    <div class="input-wrapper">
                        <label for="reference_year_id" class="input-label">Reference Year <span class="text-red-500">*</span></label>
                        <select id="reference_year_id" name="reference_year_id" required class="input-field"
                                {{ !$selectedProjectId ? 'disabled' : '' }}>
                            <option value="">Select a project first</option>
                            @if($selectedProjectId)
                                @foreach($projects->find($selectedProjectId)?->requirements->firstWhere('code', 'PPA_BUSINESS_MASTERLIST')?->referenceYears ?? [] as $year)
                                    <option value="{{ $year->id }}">{{ $year->display_label }} (Opens: {{ $year->opening_date?->format('M d, Y') }}, Deadline: {{ $year->deadline?->format('M d, Y') }})</option>
                                @endforeach
                                @foreach($projects->find($selectedProjectId)?->requirements->firstWhere('code', 'PLDS_BUSINESS_MASTERLIST')?->referenceYears ?? [] as $year)
                                    <option value="{{ $year->id }}">{{ $year->display_label }} (Opens: {{ $year->opening_date?->format('M d, Y') }}, Deadline: {{ $year->deadline?->format('M d, Y') }})</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- LGU Selection (for admin) or auto-filled for LGU users -->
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

                    <!-- File Upload -->
                    <div class="input-wrapper">
                        <label class="input-label">Business Masterlist File <span class="text-red-500">*</span></label>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv,.pdf" required
                               class="input-field file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium"
                               style="background-color: var(--color-primary-light); color: var(--color-primary);">
                        <p class="input-helper">Accepted formats: .xlsx, .xls, .csv, .pdf (Max 10MB)</p>
                    </div>

                    <!-- Additional Documents (Optional) -->
                    <div class="input-wrapper">
                        <label class="input-label">Supporting Documents</label>
                        <input type="file" name="supporting_files[]" accept=".pdf,.doc,.docx,.jpg,.png" multiple
                               class="input-field file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium"
                               style="background-color: var(--color-gray-100); color: var(--color-gray-700);">
                        <p class="input-helper">Optional: Additional supporting documents (PDF, DOC, JPG, PNG)</p>
                    </div>

                    <!-- Notes -->
                    <div class="input-wrapper">
                        <label for="notes" class="input-label">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="input-field resize-y"
                                  placeholder="Any additional notes or comments..."></textarea>
                    </div>

                    <!-- Save as Draft / Submit -->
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

            <!-- Requirements Info -->
            <div class="mt-8 card">
                <h3 class="text-subhead font-heading mb-4">Required Documents</h3>
                <ul class="space-y-3" style="color: var(--color-tertiary);">
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 flex-shrink-0" style="color: var(--color-success);">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span>Business Masterlist Template (Excel format)</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 flex-shrink-0" style="color: var(--color-success);">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span>Supporting Documents (business permits, etc.)</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    // Alpine.js component for dynamic project/year selection
    document.addEventListener('alpine:init', () => {
        Alpine.data('submissionForm', () => ({
            selectedProjectId: '',
            referenceYears: [],
            init() {
                this.$watch('selectedProjectId', (value) => {
                    this.updateReferenceYears(value);
                });
            },
            updateReferenceYears(projectId) {
                const yearSelect = document.getElementById('reference_year_id');
                if (!yearSelect) return;

                yearSelect.innerHTML = '<option value="">Select a project first</option>';
                yearSelect.disabled = !projectId;

                if (!projectId) return;
            }
        }));
    });
</script>
@endpush
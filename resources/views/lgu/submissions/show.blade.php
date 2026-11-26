@extends('layouts.public')

@section('title', ' - Submission Details')

@section('content')
<div class="min-h-screen bg-[var(--color-background)]">
    <!-- Page Header -->
    <section class="bg-[var(--color-gray-900)] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-headline font-heading">Submission Details</h1>
                    <p class="mt-2 text-white/80 max-w-2xl">
                        {{ $submission->requirement->name }} - {{ $submission->referenceYear->display_label }}
                    </p>
                </div>
                <a href="{{ route('lgu.submissions.index') }}"
                   class="btn btn-ghost text-white hover:bg-white/10 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to History
                </a>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Status Badge & Project Info -->
            <div class="card mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <span class="chip chip-status
                            {{ $submission->project->code === 'PPA' ? 'chip-info' : 'chip-info' }}"
                            style="{{ $submission->project->code === 'PPA' ? 'background-color: var(--color-primary-light); color: var(--color-primary);' : 'background-color: var(--color-primary-light); color: var(--color-primary);' }}">
                            {{ $submission->project->code }}
                        </span>
                        <span class="ml-2 chip chip-filter">{{ $submission->referenceYear->display_label }}</span>
                    </div>
                    <span class="chip chip-status
                        {{ match ($submission->status) {
                            'Approved' => 'chip-success',
                            'Submitted' => 'chip-info',
                            'Under Review' => 'chip-warning',
                            'Returned for Revision' => 'chip-warning',
                            'Draft' => 'chip-neutral',
                            'Not Submitted' => 'chip-neutral',
                            default => 'chip-neutral',
                        }} ">
                        {{ $submission->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-6 border-t" style="border-color: var(--color-gray-200);">
                    <div>
                        <p class="text-sm" style="color: var(--color-tertiary);">Requirement</p>
                        <p class="font-medium" style="color: var(--color-gray-900);">{{ $submission->requirement->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm" style="color: var(--color-tertiary);">Submitted Date</p>
                        <p class="font-medium" style="color: var(--color-gray-900);">{{ $submission->submitted_date?->format('M d, Y') ?? 'Not submitted' }}</p>
                    </div>
                    <div>
                        <p class="text-sm" style="color: var(--color-tertiary);">Last Updated</p>
                        <p class="font-medium" style="color: var(--color-gray-900);">{{ $submission->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Files Section -->
            <div class="card mb-8">
                <h2 class="text-subhead font-heading mb-4">Uploaded Files</h2>
                @if($submission->files->isEmpty())
                    <p style="color: var(--color-tertiary);">No files uploaded.</p>
                @else
                    <div class="space-y-3">
                        @foreach($submission->files as $file)
                            <div class="flex items-center justify-between p-4 rounded-lg" style="background-color: var(--color-gray-50);">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: var(--color-primary-light);">
                                        @if(str_contains($file->mime_type, 'pdf'))
                                            <svg class="w-5 h-5" style="color: var(--color-error);" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 2a6 6 0 00-6 6v8a2 2 0 002 2h12a2 2 0 002-2V8a6 6 0 00-6-6zm0 1a5 5 0 015 5v8a1 1 0 01-1 1H6a1 1 0 01-1-1V8a5 5 0 015-5z"></path>
                                                <path d="M8 10h4v4H8v-4zm0 6h4v2H8v-2z"></path>
                                            </svg>
                                        @elseif(str_contains($file->mime_type, 'spreadsheet') || str_contains($file->mime_type, 'excel') || str_ends_with($file->file_name, '.xlsx') || str_ends_with($file->file_name, '.xls') || str_ends_with($file->file_name, '.csv'))
                                            <svg class="w-5 h-5" style="color: var(--color-success);" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M3 2a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V4a2 2 0 00-2-2H3zm2 2v10h10V4H5z"></path>
                                                <path d="M7 7h6v2H7V7zm0 4h6v2H7v-2zM7 7v6"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" style="color: var(--color-tertiary);" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zm0 4v8a2 2 0 002 2h12a2 2 0 002-2V8H4zm2-2h8a1 1 0 011 1v2H5V7a1 1 0 011-1z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium" style="color: var(--color-gray-900);">{{ $file->file_name }}</p>
                                        <p class="text-sm" style="color: var(--color-tertiary);">{{ $file->file_size_formatted }} {{ $file->is_revision ? '• Revision' : '' }}</p>
                                    </div>
                                </div>
                                <a href="{{ Storage::url($file->file_path) }}" target="_blank"
                                   class="text-sm font-medium" style="color: var(--color-primary);">
                                    Download
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Remarks & Revision Notes -->
            @if($submission->remarks || $submission->revision_notes)
                <div class="card mb-8">
                    @if($submission->remarks)
                        <div class="mb-6">
                            <h3 class="text-sm font-medium mb-2" style="color: var(--color-tertiary);">Remarks</h3>
                            <p class="whitespace-pre-wrap" style="color: var(--color-gray-900);">{{ $submission->remarks }}</p>
                        </div>
                    @endif
                    @if($submission->revision_notes)
                        <div class="p-4 rounded-lg" style="background-color: var(--color-warning-bg); border: 1px solid #FDE68A;">
                            <h3 class="text-sm font-medium mb-2 flex items-center gap-2" style="color: var(--color-warning);">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Revision Notes
                            </h3>
                            <p class="whitespace-pre-wrap" style="color: var(--color-warning);">{{ $submission->revision_notes }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Status History -->
            <div class="card">
                <h2 class="text-subhead font-heading mb-4">Status History</h2>
                @if($submission->histories->isEmpty())
                    <p style="color: var(--color-tertiary);">No status changes recorded.</p>
                @else
                    <div class="space-y-4">
                        @foreach($submission->histories as $history)
                            <div class="relative pl-8 pb-8 border-l-2 last:border-0" style="border-color: var(--color-gray-200);">
                                <div class="absolute left-0 top-0 w-4 h-4 bg-[var(--color-surface)] rounded-full border-2 flex items-center justify-center"
                                     style="margin-left: -11px; border-color: {{ match ($history->new_status) {
                                         'Approved' => 'var(--color-success)',
                                         'Submitted' => 'var(--color-primary)',
                                         'Under Review' => 'var(--color-warning)',
                                         'Returned for Revision' => 'var(--color-warning)',
                                         'Draft' => 'var(--color-tertiary)',
                                         default => 'var(--color-gray-300)',
                                     }};">
                                    @if($history->new_status === 'Approved')
                                        <svg class="w-2.5 h-2.5" style="color: var(--color-success);" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    @elseif($history->new_status === 'Submitted')
                                        <svg class="w-2.5 h-2.5" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.707h13.628a1 1 0 00.576-.192l7-12.5a1 1 0 00-.576-1.515h-14.577zM10 3.5a.5.5 0 01.5.5v4.5a.5.5 0 01-1 0V4a.5.5 0 01.5-.5z"></path>
                                        </svg>
                                    @elseif($history->new_status === 'Returned for Revision')
                                        <svg class="w-2.5 h-2.5" style="color: var(--color-warning);" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0114.001 13H11a1 1 0 110-2h3.001a5.002 5.002 0 01-4.944-4.557 1 1 0 01-.052-.028l-1.414-1.414a1 1 0 01-.008-1.424z" clip-rule="evenodd"></path>
                                        </svg>
                                    @else
                                        <svg class="w-2.5 h-2.5" style="color: var(--color-tertiary);" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2a1 1 0 002 0V7zm0 6a1 1 0 10-2 0 1 1 0 002 0z"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div class="mb-1">
                                    <span class="chip chip-status
                                        {{ match ($history->new_status) {
                                            'Approved' => 'chip-success',
                                            'Submitted' => 'chip-info',
                                            'Under Review' => 'chip-warning',
                                            'Returned for Revision' => 'chip-warning',
                                            'Draft' => 'chip-neutral',
                                            default => 'chip-neutral',
                                        }} ">
                                        {{ $history->new_status }}
                                    </span>
                                    <span class="ml-2 text-sm" style="color: var(--color-tertiary);">{{ $history->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                @if($history->remarks)
                                    <p class="text-sm" style="color: var(--color-gray-600);">{{ $history->remarks }}</p>
                                @endif
                                @if($history->changedBy)
                                    <p class="text-xs mt-1" style="color: var(--color-gray-400);">By {{ $history->changedBy->name }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
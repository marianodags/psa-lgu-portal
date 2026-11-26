@extends('layouts.public')

@section('title', ' - Home')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white py-20 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-4xl mx-auto">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6">
                PSA–LGU Submission and Monitoring Portal
            </h1>
            <p class="text-lg sm:text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
                A centralized platform for managing and monitoring LGU submissions to the Philippine Statistics Authority.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('lgu.directory') }}"
                   class="bg-white text-blue-900 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition shadow-lg">
                    Find Your LGU
                </a>
                <a href="{{ route('guidelines') }}"
                   class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-800 transition">
                    Submission Guidelines
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
                <div class="text-3xl sm:text-4xl font-bold text-blue-900">{{ $stats['total_lgus'] }}</div>
                <div class="text-gray-600 mt-1">Total LGUs</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
                <div class="text-3xl sm:text-4xl font-bold text-blue-900">{{ $stats['total_submissions'] }}</div>
                <div class="text-gray-600 mt-1">Total Submissions</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
                <div class="text-3xl sm:text-4xl font-bold text-green-600">{{ $stats['submitted'] }}</div>
                <div class="text-gray-600 mt-1">Submitted</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
                <div class="text-3xl sm:text-4xl font-bold text-yellow-600">{{ $stats['pending'] }}</div>
                <div class="text-gray-600 mt-1">Pending</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
                <div class="text-3xl sm:text-4xl font-bold text-red-600">{{ $stats['overdue'] }}</div>
                <div class="text-gray-600 mt-1">Overdue</div>
            </div>
        </div>
    </div>
</section>

<!-- Submission Announcements -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Active Submission Programs</h2>
            <a href="{{ route('lgu.directory') }}" class="text-blue-600 hover:text-blue-800 font-medium">View All →</a>
        </div>

        @if($programs->count() > 0)
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($programs as $program)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $program->title }}</h3>
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $program->status === 'Active' ? 'bg-green-100 text-green-800' :
                                   ($program->status === 'Draft' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                {{ $program->status }}
                            </span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($program->description, 120) }}</p>
                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>Opens: {{ $program->opening_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="{{ $program->isOverdue() ? 'text-red-600 font-medium' : '' }}">
                                    Deadline: {{ $program->deadline->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('lgu.directory') }}"
                           class="block text-center text-blue-600 hover:text-blue-800 font-medium text-sm">
                            Find Your Submission Link →
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No active programs</h3>
                <p class="mt-1 text-sm text-gray-500">There are currently no active submission programs.</p>
            </div>
        @endif
    </div>
</section>

<!-- LGU Directory Preview -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">LGU Directory</h2>
            <a href="{{ route('lgu.directory') }}" class="text-blue-600 hover:text-blue-800 font-medium">View All LGUs →</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">LGU</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Province</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Region</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentLgus as $lgu)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $lgu->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $lgu->province->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $lgu->region->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        {{ $lgu->type === 'City' ? 'bg-blue-100 text-blue-800' :
                                           ($lgu->type === 'Municipality' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                        {{ $lgu->type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($lgu->hasSubmissionLink())
                                        <a href="{{ $lgu->submission_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            Submit
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-500">Link not available</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
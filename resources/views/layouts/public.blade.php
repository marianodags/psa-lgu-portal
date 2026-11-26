<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PSA–LGU Submission and Monitoring Portal') }} @yield('title')</title>

    <!-- Preconnect to Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- DocuForge Fonts: Plus Jakarta Sans, Inter, Fira Code -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    @fonts

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-[var(--color-background)] text-[var(--color-gray-900)] antialiased font-body" x-data="{ showMobileMenu: false }">
    <!-- Main Navigation Bar -->
    @include('components.navbar')

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h4 class="text-white text-lg font-semibold mb-4">PSA–LGU Portal</h4>
                    <p class="text-sm">Philippine Statistics Authority - Local Government Unit Submission and Monitoring Portal</p>
                </div>
                <div>
                    <h4 class="text-white text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('submissions.business-masterlist') }}" class="hover:text-white transition">Business Masterlist</a></li>
                        <li><a href="{{ route('dashboard.ppa') }}" class="hover:text-white transition">PPA Dashboard</a></li>
                        <li><a href="{{ route('dashboard.plds') }}" class="hover:text-white transition">PLDS-SBR Dashboard</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white text-lg font-semibold mb-4">Projects</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about.ppa') }}" class="hover:text-white transition">About PPA</a></li>
                        <li><a href="{{ route('about.plds') }}" class="hover:text-white transition">About PLDS-SBR</a></li>
                        <li><a href="{{ route('psic') }}" class="hover:text-white transition">2019 PSIC</a></li>
                        <li><a href="{{ route('ppa.results') }}" class="hover:text-white transition">PPA Results</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white text-lg font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm">
                        <li>PSA Central Office</li>
                        <li>PSA Complex, East Avenue</li>
                        <li>Diliman, Quezon City</li>
                        <li>Email: lgu-submissions@psa.gov.ph</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} Philippine Statistics Authority. All rights reserved.</p>
                <p class="mt-1">This is a DEMO system. Data shown is for demonstration purposes only.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
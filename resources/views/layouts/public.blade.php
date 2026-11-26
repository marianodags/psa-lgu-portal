<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PSA–LGU Submission and Monitoring Portal') }} @yield('title')</title>

    @fonts

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-white text-gray-900 antialiased">
    <!-- Header -->
    <header class="bg-blue-900 text-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold">
                        PSA–LGU Submission & Monitoring Portal
                    </a>
                </div>
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="hover:text-blue-200 transition">Home</a>
                    <a href="{{ route('guidelines') }}" class="hover:text-blue-200 transition">Submission Guidelines</a>
                    <a href="{{ route('lgu.directory') }}" class="hover:text-blue-200 transition">LGU Directory</a>
                    <a href="{{ route('contact') }}" class="hover:text-blue-200 transition">Contact</a>
                    <a href="{{ route('admin.login') }}" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded transition">
                        PSA Admin Login
                    </a>
                </nav>
                <div class="md:hidden">
                    <button type="button" class="text-white" wire:click="toggleMobileMenu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="md:hidden bg-blue-800" x-show="showMobileMenu" x-transition:enter="transition ease-out duration-200" x-transition:leave="transition ease-in duration-150">
        <div class="px-4 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block py-2 hover:bg-blue-700 rounded">Home</a>
            <a href="{{ route('guidelines') }}" class="block py-2 hover:bg-blue-700 rounded">Submission Guidelines</a>
            <a href="{{ route('lgu.directory') }}" class="block py-2 hover:bg-blue-700 rounded">LGU Directory</a>
            <a href="{{ route('contact') }}" class="block py-2 hover:bg-blue-700 rounded">Contact</a>
            <a href="{{ route('admin.login') }}" class="block py-2 bg-blue-600 rounded text-center">PSA Admin Login</a>
        </div>
    </div>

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
                        <li><a href="{{ route('guidelines') }}" class="hover:text-white transition">Guidelines</a></li>
                        <li><a href="{{ route('lgu.directory') }}" class="hover:text-white transition">LGU Directory</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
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
                <div>
                    <h4 class="text-white text-lg font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Privacy Notice</a></li>
                        <li><a href="#" class="hover:text-white transition">Terms of Use</a></li>
                        <li><a href="#" class="hover:text-white transition">Accessibility</a></li>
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
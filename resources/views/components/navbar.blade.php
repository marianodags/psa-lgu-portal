<!-- Main Navigation Bar Component -->
<header class="bg-[var(--color-gray-900)] text-white shadow-medium sticky top-0 z-50" role="banner">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-18">
            <!-- Left Section: Branding & Logos -->
            <div class="flex items-center gap-3 lg:gap-4 flex-shrink-0" role="navigation" aria-label="Portal branding">
                <!-- PSA Emblem -->
                <div class="flex items-center justify-center w-10 h-10 lg:w-11 lg:h-11 rounded-full bg-white/10 hover:bg-white/20 transition-colors" aria-label="Philippine Statistics Authority">
                    <svg class="w-7 h-7 lg:w-8 lg:h-8" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="2"/>
                        <circle cx="50" cy="50" r="30" stroke="currentColor" stroke-width="1.5"/>
                        <circle cx="50" cy="50" r="15" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M50 5V95M5 50H95" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M21.5 21.5L78.5 78.5M78.5 21.5L21.5 78.5" stroke="currentColor" stroke-width="1"/>
                    </svg>
                </div>

                <!-- PPA Logo -->
                <div class="hidden sm:flex items-center gap-1 px-2 py-1 bg-white/10 rounded-lg hover:bg-white/20 transition-colors" aria-label="Provincial Product Accounts">
                    <span class="text-lg font-bold text-green-400">P</span>
                    <span class="text-lg font-bold text-orange-400">P</span>
                    <span class="text-lg font-bold text-gray-200">A</span>
                    <span class="hidden md:inline-block text-[10px] leading-none text-gray-200 font-medium uppercase tracking-tighter">
                        PROVINCIAL<br>PRODUCT ACCOUNTS
                    </span>
                </div>

                <!-- PLDS-SBR Emblem -->
                <div class="flex items-center justify-center w-10 h-10 lg:w-11 lg:h-11 rounded-full bg-blue-500 hover:bg-blue-400 transition-colors" aria-label="PLDS-SBR">
                    <span class="text-xs lg:text-sm font-bold tracking-tight leading-none">PLDS<br>SBR</span>
                </div>

                <!-- Portal Title -->
                <div class="hidden lg:block pl-2 border-l border-white/20">
                    <h1 class="text-lg lg:text-xl font-bold text-white leading-tight tracking-tight">PPA/PLDS-SBR</h1>
                </div>
            </div>

            <!-- Right Section: Navigation Menu -->
            <nav class="hidden lg:flex items-center gap-1" role="navigation" aria-label="Main navigation">
                <!-- Home Link -->
                <a href="{{ route('home') }}"
                   class="px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors
                          {{ request()->routeIs('home') ? 'bg-white/20' : '' }}"
                   aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">
                    Home
                </a>

                <!-- Submissions Dropdown -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button"
                            class="flex items-center gap-1 px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true"
                            aria-label="Submissions menu">
                        Submissions
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 transform -translate-y-1"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-1 transform translate-y-0"
                         class="absolute right-0 mt-2 w-72 bg-[var(--color-gray-800)] rounded-lg shadow-large border border-white/10 py-2 z-50"
                         role="menu"
                         aria-orientation="vertical">
                        <a href="{{ route('submissions.business-masterlist') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            Business Masterlist
                        </a>
                        <a href="{{ route('submissions.construction-projects') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            Local Government Construction Projects
                        </a>
                        <a href="{{ route('submissions.human-resource') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            Inventory of Government Human Resource
                        </a>
                        <a href="{{ route('submissions.focal-person') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            Designated Focal Person for PPA
                        </a>
                    </div>
                </div>

                <!-- Dashboard Dropdown -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button"
                            class="flex items-center gap-1 px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true"
                            aria-label="Dashboard menu">
                        Dashboard
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 transform -translate-y-1"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-1 transform translate-y-0"
                         class="absolute right-0 mt-2 w-56 bg-[var(--color-gray-800)] rounded-lg shadow-large border border-white/10 py-2 z-50"
                         role="menu"
                         aria-orientation="vertical">
                        <a href="{{ route('dashboard.ppa') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            Provincial Product Accounts (PPA)
                        </a>
                        <a href="{{ route('dashboard.plds') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            PLDS-SBR
                        </a>
                        <hr class="my-2 border-white/10">
                        <a href="{{ route('psic') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            2019 PSIC
                        </a>
                        <a href="{{ route('ppa.results') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            PPA Results
                        </a>
                    </div>
                </div>

                <!-- About Us Dropdown -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button"
                            class="flex items-center gap-1 px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true"
                            aria-label="About Us menu">
                        About Us
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 transform -translate-y-1"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-1 transform translate-y-0"
                         class="absolute right-0 mt-2 w-56 bg-[var(--color-gray-800)] rounded-lg shadow-large border border-white/10 py-2 z-50"
                         role="menu"
                         aria-orientation="vertical">
                        <a href="{{ route('about.portal') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            About the Portal
                        </a>
                        <a href="{{ route('about.ppa') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            About PPA
                        </a>
                        <a href="{{ route('about.plds') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            About PLDS-SBR
                        </a>
                        <a href="{{ route('contact') }}"
                           class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                           role="menuitem">
                            Contact Information
                        </a>
                    </div>
                </div>

                <!-- LGU Portal Dropdown (for authenticated LGU users) -->
                @if(auth()->check() && auth()->user()->isLguUser())
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                        <button type="button"
                                class="flex items-center gap-1 px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors"
                                @click="open = !open"
                                :aria-expanded="open"
                                aria-haspopup="true"
                                aria-label="LGU Portal menu">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            LGU Portal
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 transform -translate-y-1"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-1 transform translate-y-0"
                             class="absolute right-0 mt-2 w-56 bg-[var(--color-gray-800)] rounded-lg shadow-large border border-white/10 py-2 z-50"
                             role="menu"
                             aria-orientation="vertical">
                            <a href="{{ route('lgu.dashboard') }}"
                               class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                               role="menuitem">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                My Dashboard
                            </a>
                            <a href="{{ route('lgu.submissions.index') }}"
                               class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                               role="menuitem">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                My Submissions
                            </a>
                            <hr class="my-2 border-white/10">
                            <a href="{{ route('submissions.business-masterlist') }}"
                               class="block px-4 py-2 text-sm text-white hover:bg-white/10 transition-colors"
                               role="menuitem">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Submit Data
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Search Button -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button"
                            class="p-2 text-white hover:bg-white/10 rounded-lg transition-colors"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true"
                            aria-label="Search">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 transform -translate-y-1"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-1 transform translate-y-0"
                         class="absolute right-0 mt-2 w-80 bg-[var(--color-gray-800)] rounded-lg shadow-large border border-white/10 p-4 z-50"
                         role="search"
                         aria-label="Search portal">
                        <form action="{{ route('search') }}" method="GET">
                            <label for="global-search" class="sr-only">Search</label>
                            <div class="flex gap-2">
                                <input type="search"
                                       id="global-search"
                                       name="q"
                                       placeholder="Search LGUs, submissions, requirements..."
                                       class="flex-1 px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                                       autocomplete="off">
                                <button type="submit"
                                        class="btn btn-primary">
                                    Search
                                </button>
                            </div>
                        </form>
                        <div class="mt-3 pt-3 border-t border-white/10">
                            <p class="text-xs text-white/50">Press <kbd class="px-1.5 py-0.5 bg-white/10 rounded">Esc</kbd> to close</p>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Mobile Menu Button -->
            <button type="button"
                    class="lg:hidden p-2 text-white hover:bg-white/10 rounded-lg transition-colors"
                    x-data="{ mobileOpen: false }"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen"
                    aria-label="Toggle navigation menu">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation Menu -->
        <div class="lg:hidden overflow-hidden" x-show="mobileOpen" x-transition:enter="transition ease-out duration-200" x-transition:leave="transition ease-in duration-150" x-cloak>
            <nav class="px-4 py-4 space-y-2 bg-[var(--color-gray-800)] border-t border-white/10" role="navigation" aria-label="Mobile navigation">
                <a href="{{ route('home') }}"
                   class="block px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors
                          {{ request()->routeIs('home') ? 'bg-white/20' : '' }}">
                    Home
                </a>

                <div class="space-y-1" x-data="{ subOpen: false }">
                    <button type="button"
                            class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors"
                            @click="subOpen = !subOpen"
                            :aria-expanded="subOpen">
                        Submissions
                        <svg class="w-4 h-4 transition-transform duration-150" :class="subOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="subOpen" x-transition class="pl-4 space-y-1 mt-1">
                        <a href="{{ route('submissions.business-masterlist') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">Business Masterlist</a>
                        <a href="{{ route('submissions.construction-projects') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">Local Government Construction Projects</a>
                        <a href="{{ route('submissions.human-resource') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">Inventory of Government Human Resource</a>
                        <a href="{{ route('submissions.focal-person') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">Designated Focal Person for PPA</a>
                    </div>
                </div>

                <div class="space-y-1" x-data="{ dashOpen: false }">
                    <button type="button"
                            class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors"
                            @click="dashOpen = !dashOpen"
                            :aria-expanded="dashOpen">
                        Dashboard
                        <svg class="w-4 h-4 transition-transform duration-150" :class="dashOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="dashOpen" x-transition class="pl-4 space-y-1 mt-1">
                        <a href="{{ route('dashboard.ppa') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">Provincial Product Accounts (PPA)</a>
                        <a href="{{ route('dashboard.plds') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">PLDS-SBR</a>
                        <a href="{{ route('psic') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">2019 PSIC</a>
                        <a href="{{ route('ppa.results') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">PPA Results</a>
                    </div>
                </div>

                <div class="space-y-1" x-data="{ aboutOpen: false }">
                    <button type="button"
                            class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-lg transition-colors"
                            @click="aboutOpen = !aboutOpen"
                            :aria-expanded="aboutOpen">
                        About Us
                        <svg class="w-4 h-4 transition-transform duration-150" :class="aboutOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="aboutOpen" x-transition class="pl-4 space-y-1 mt-1">
                        <a href="{{ route('about.portal') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">About the Portal</a>
                        <a href="{{ route('about.ppa') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">About PPA</a>
                        <a href="{{ route('about.plds') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">About PLDS-SBR</a>
                        <a href="{{ route('contact') }}" class="block px-4 py-2 text-sm text-white/80 hover:text-white hover:bg-white/5 rounded transition-colors">Contact Information</a>
                    </div>
                </div>

                <form action="{{ route('search') }}" method="GET" class="pt-2 mt-2 border-t border-white/10">
                    <label for="mobile-search" class="sr-only">Search</label>
                    <div class="flex gap-2">
                        <input type="search"
                               id="mobile-search"
                               name="q"
                               placeholder="Search..."
                               class="flex-1 px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                        <button type="submit" class="btn btn-primary">
                            Search
                        </button>
                    </div>
                </form>
            </nav>
        </div>
    </div>
</header>
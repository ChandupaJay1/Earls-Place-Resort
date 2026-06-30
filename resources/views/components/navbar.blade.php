@php
    $currentPage = $currentPage ?? 'home';
@endphp

<header
    x-data="navbar()"
    x-init="init()"
    class="fixed top-0 left-0 right-0 z-[80] transition-all duration-500"
    :class="scrolled ? 'bg-white/95 dark:bg-gray-900/95 backdrop-blur-md shadow-lg dark:shadow-black/40 shadow-black/5' : 'bg-transparent'"
>
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                {{-- Palm Tree SVG Icon --}}
                <svg
                    class="w-9 h-9 transition-transform duration-500 group-hover:rotate-12"
                    :class="scrolled ? 'text-[#0F766E]' : 'text-[#D4AF37]'"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                >
                    <path d="M12 2C12 2 10 6 6 8c0 0 2 1 3 1-3 2-6 5-6 5s3-1 5-1c0 2-2 6-2 6s3-3 4-6c1 3 4 6 4 6s-2-4-2-6c2 0 5 1 5 1s-3-3-6-5c1 0 3-1 3-1-4-2-6-6-6-6z"/>
                    <path d="M11 20v2h2v-2h-2z"/>
                </svg>
                <div class="flex flex-col">
                    <span
                        class="font-playfair text-xl sm:text-2xl font-bold tracking-tight leading-none transition-colors duration-500"
                        :class="scrolled ? 'text-[#1F2937]' : 'text-white'"
                    >Earl's</span>
                    <span
                        class="font-playfair text-[10px] sm:text-xs font-medium tracking-[0.25em] uppercase leading-none transition-colors duration-500"
                        :class="scrolled ? 'text-[#0F766E]' : 'text-[#D4AF37]'"
                    >Place</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center gap-1">
                @php
                    $navLinks = [
                        'home' => 'Home',
                        'about' => 'About',
                        'services' => 'Services',
                        'booking' => 'Booking',
                        'contact' => 'Contact',
                    ];
                @endphp

                @foreach($navLinks as $key => $label)
                    <a
                        href="{{ route($key === 'home' ? 'home' : $key) }}"
                        class="relative px-4 py-2 text-sm font-medium transition-colors duration-300 rounded-lg group"
                        :class="[
                            '{{ $currentPage }}' === '{{ $key }}'
                                ? (scrolled ? 'text-[#0F766E]' : 'text-[#D4AF37]')
                                : (scrolled ? 'text-gray-600 hover:text-[#0F766E]' : 'text-white/80 hover:text-white')
                        ]"
                    >
                        {{ $label }}
                        {{-- Active Indicator --}}
                        <span
                            class="absolute bottom-0 left-1/2 -translate-x-1/2 h-0.5 rounded-full transition-all duration-300"
                            :class="[
                                '{{ $currentPage }}' === '{{ $key }}'
                                    ? 'w-6 bg-[#D4AF37]'
                                    : 'w-0 group-hover:w-6',
                                scrolled ? 'bg-[#0F766E]' : 'bg-white'
                            ]"
                        ></span>
                    </a>
                @endforeach
            </div>

            {{-- Right Side: CTA Button & Mobile Toggle --}}
            <div class="flex items-center gap-3">

                {{-- Book Now CTA --}}
                <a
                    href="{{ route('booking') }}"
                    class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-white transition-all duration-300 hover:shadow-lg hover:shadow-[#D4AF37]/30 hover:scale-105 active:scale-95"
                    style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="hidden md:inline">Book Now</span>
                </a>

                {{-- Dark Mode Toggle --}}
                <button
                    @click="darkMode = !darkMode; document.documentElement.classList.toggle('dark'); localStorage.setItem('darkMode', darkMode)"
                    class="hidden lg:flex w-10 h-10 items-center justify-center rounded-full transition-colors duration-300"
                    :class="scrolled ? 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' : 'text-white/80 hover:bg-white/10'"
                    aria-label="Toggle dark mode"
                >
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </button>

                {{-- Mobile Hamburger Menu --}}
                <button
                    @click="mobileOpen = !mobileOpen"
                    class="lg:hidden relative w-10 h-10 flex items-center justify-center rounded-lg transition-colors duration-300"
                    :class="mobileOpen
                        ? 'text-[#1F2937] dark:text-gray-100 bg-gray-100 dark:bg-gray-700'
                        : (scrolled ? 'text-[#1F2937] dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700' : 'text-white hover:bg-white/10')"
                    aria-label="Toggle navigation menu"
                >
                    <div class="w-5 h-4 flex flex-col justify-between">
                        <span
                            class="block h-0.5 rounded-full transition-all duration-300 origin-center"
                            :class="mobileOpen ? 'rotate-45 translate-y-[7px] bg-[#0F766E]' : (scrolled ? 'bg-[#1F2937]' : 'bg-white')"
                        ></span>
                        <span
                            class="block h-0.5 rounded-full transition-all duration-300"
                            :class="mobileOpen ? 'opacity-0 scale-x-0' : 'opacity-100 scale-x-100'"
                            :style="scrolled ? 'background-color: #1F2937' : 'background-color: white'"
                        ></span>
                        <span
                            class="block h-0.5 rounded-full transition-all duration-300 origin-center"
                            :class="mobileOpen ? '-rotate-45 -translate-y-[7px] bg-[#0F766E]' : (scrolled ? 'bg-[#1F2937]' : 'bg-white')"
                        ></span>
                    </div>
                </button>
            </div>
        </div>
    </nav>

    {{-- Mobile Menu Overlay --}}
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileOpen = false"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 lg:hidden"
        style="display: none;"
    ></div>

    {{-- Mobile Menu Panel --}}
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-x-full"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 translate-x-full"
        class="fixed top-0 right-0 bottom-0 w-[min(320px,85vw)] bg-white dark:bg-gray-800 shadow-2xl dark:shadow-black/50 z-50 lg:hidden overflow-y-auto"
        style="display: none;"
        @click.away="mobileOpen = false"
    >
        {{-- Mobile Menu Header --}}
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 dark:border-gray-700">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <svg class="w-8 h-8 text-[#0F766E]" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C12 2 10 6 6 8c0 0 2 1 3 1-3 2-6 5-6 5s3-1 5-1c0 2-2 6-2 6s3-3 4-6c1 3 4 6 4 6s-2-4-2-6c2 0 5 1 5 1s-3-3-6-5c1 0 3-1 3-1-4-2-6-6-6-6z"/>
                    <path d="M11 20v2h2v-2h-2z"/>
                </svg>
                <span class="font-playfair text-xl font-bold text-[#1F2937] dark:text-gray-100">Earl's <span class="text-[#0F766E]">Place</span></span>
            </a>
            <button
                @click="mobileOpen = false"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Navigation Links --}}
        <div class="px-4 py-6">
            @foreach($navLinks as $key => $label)
                <a
                    href="{{ route($key === 'home' ? 'home' : $key) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium transition-all duration-200 mb-1 {{ $currentPage === $key ? 'bg-[#0F766E]/5 dark:bg-[#0F766E]/20 text-[#0F766E]' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-[#1F2937] dark:hover:text-gray-100' }}"
                >
                    @if($key === 'home')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    @elseif($key === 'about')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($key === 'services')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    @elseif($key === 'booking')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @elseif($key === 'contact')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    @endif
                    {{ $label }}
                    @if($currentPage === $key)
                        <span class="ml-auto w-2 h-2 rounded-full bg-[#D4AF37]"></span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- Mobile CTA --}}
        <div class="px-4 pb-8">
            <a
                href="{{ route('booking') }}"
                class="flex items-center justify-center gap-2 w-full py-3.5 rounded-xl font-semibold text-white transition-all duration-300 hover:shadow-lg hover:shadow-[#D4AF37]/30"
                style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Book Your Stay
            </a>

            {{-- Contact Info --}}
            <div class="mt-6 pt-6 border-t border-gray-100 dark:border-gray-700 space-y-3">
                <a href="tel:{{ config('app.phone', '+94771234567') }}" class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400 hover:text-[#0F766E] dark:hover:text-[#14B8A6] transition-colors px-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    {{ config('app.phone_display', '+94 77 123 4567') }}
                </a>
                <a href="mailto:{{ config('app.email', 'info@earlsplace.com') }}" class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400 hover:text-[#0F766E] dark:hover:text-[#14B8A6] transition-colors px-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ config('app.email', 'info@earlsplace.com') }}
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    function navbar() {
        return {
            scrolled: false,
            mobileOpen: false,
            init() {
                this.checkScroll();
                window.addEventListener('scroll', () => this.checkScroll());
            },
            checkScroll() {
                this.scrolled = window.scrollY > 50;
            }
        };
    }
</script>

<style>
    [x-cloak] { display: none !important; }
</style>

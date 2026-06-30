<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- SEO Meta Tags --}}
    <title>@yield('title', 'Earl\'s Place Tourist Resort | Luxury Beachfront Resort')</title>
    <meta name="description" content="@yield('description', 'Experience luxury beachfront living at Earl\'s Place Tourist Resort. Premium accommodations, world-class amenities, and unforgettable tropical adventures await you.')">
    <meta name="keywords" content="@yield('keywords', 'beachfront resort, luxury hotel, tropical vacation, beach resort, tourist resort, Earl\'s Place')">
    <meta name="author" content="Earl's Place Tourist Resort">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical', url('/'))">

    {{-- Open Graph Tags --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Earl\'s Place Tourist Resort | Luxury Beachfront Resort')">
    <meta property="og:description" content="@yield('og_description', 'Experience luxury beachfront living at Earl\'s Place Tourist Resort. Premium accommodations, world-class amenities, and unforgettable tropical adventures.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:url" content="@yield('og_url', url('/'))">
    <meta property="og:site_name" content="Earl's Place Tourist Resort">
    <meta property="og:locale" content="en_US">

    {{-- Twitter Card Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Earl\'s Place Tourist Resort')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Experience luxury beachfront living at Earl\'s Place Tourist Resort.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/og-default.jpg'))">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- CSRF Meta Tag --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- AOS CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    {{-- Swiper CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    {{-- Tailwind CSS via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Extra Styles --}}
    @stack('styles')

    {{-- Structured Data JSON-LD --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Resort",
        "name": "Earl's Place Tourist Resort",
        "description": "A premium beachfront resort offering luxury accommodations, world-class amenities, and unforgettable tropical adventures.",
        "url": "{{ url('/') }}",
        "image": "{{ asset('images/resort-hero.jpg') }}",
        "telephone": "{{ config('app.phone', '+94-77-123-4567') }}",
        "email": "{{ config('app.email', 'info@earlsplace.com') }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "123 Heritage Road",
            "addressLocality": "{{ config('app.city', 'Sigiriya') }}",
            "addressRegion": "{{ config('app.region', 'Central Province') }}",
            "addressCountry": "{{ config('app.country', 'LK') }}"
        },
        "geo": {
            "@@type": "GeoCoordinates",
            "latitude": "{{ config('app.latitude', '7.9572') }}",
            "longitude": "{{ config('app.longitude', '80.7603') }}"
        },
        "priceRange": "$$",
        "starRating": {
            "@@type": "Rating",
            "ratingValue": "5"
        },
        "aggregateRating": {
            "@@type": "AggregateRating",
            "ratingValue": "4.8",
            "reviewCount": "356"
        },
        "amenityFeature": [
            { "@@type": "LocationFeatureSpecification", "name": "Beachfront Access", "value": true },
            { "@@type": "LocationFeatureSpecification", "name": "Swimming Pool", "value": true },
            { "@@type": "LocationFeatureSpecification", "name": "Restaurant", "value": true },
            { "@@type": "LocationFeatureSpecification", "name": "Free WiFi", "value": true },
            { "@@type": "LocationFeatureSpecification", "name": "Spa", "value": true },
            { "@@type": "LocationFeatureSpecification", "name": "Water Sports", "value": true }
        ],
        "sameAs": [
            "https://www.facebook.com/eearlsplace",
            "https://www.instagram.com/eearlsplace",
            "https://twitter.com/eearlsplace"
        ]
    }
    </script>

    @yield('head')
</head>

<body class="font-poppins bg-[#F8F5F0] dark:bg-gray-950 text-[#1F2937] dark:text-gray-100 antialiased overflow-x-hidden" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$el.classList.toggle('dark', darkMode); document.documentElement.classList.toggle('dark', darkMode)" :class="darkMode ? 'dark' : ''">

    {{-- Loading Overlay --}}
    <div id="loading-overlay" class="fixed inset-0 z-[9999] bg-[#F8F5F0] dark:bg-gray-950 flex items-center justify-center transition-opacity duration-500">
        <div class="text-center">
            <div class="relative">
                <svg class="w-16 h-16 mx-auto text-[#0F766E] animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <p class="mt-4 font-playfair text-lg font-semibold text-[#0F766E] tracking-wide">Earl's Place</p>
        </div>
    </div>

    {{-- Navbar Component --}}
    @include('components.navbar')

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer Component --}}
    @include('components.footer')

    {{-- Back to Top Button --}}
    <button
        id="back-to-top"
        x-data="{ show: false }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        @scroll.window="show = (window.scrollY > 400)"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-24 right-6 z-50 w-12 h-12 rounded-full bg-[#0F766E] text-white shadow-lg hover:bg-[#0d6b5f] hover:shadow-xl transition-all duration-300 flex items-center justify-center group"
        aria-label="Back to top"
    >
        <svg class="w-5 h-5 transform group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
        </svg>
    </button>

    {{-- WhatsApp Floating Button --}}
    <a
        href="https://wa.me/{{ config('app.whatsapp', '94771234567') }}?text={{ urlencode('Hello! I would like to inquire about Earl\'s Place Tourist Resort.') }}"
        target="_blank"
        rel="noopener noreferrer"
        class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-[#25D366] rounded-full flex items-center justify-center shadow-lg hover:shadow-xl hover:scale-110 transition-all duration-300 group"
        aria-label="Chat on WhatsApp"
    >
        <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        <span class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 rounded-full text-white text-[10px] font-bold flex items-center justify-center animate-pulse">1</span>
    </a>

    {{-- Lightbox Modal for Gallery --}}
    <div
        x-data="lightbox()"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="close()"
        class="fixed inset-0 z-[100] bg-black/90 backdrop-blur-sm flex items-center justify-center p-4"
        style="display: none;"
    >
        {{-- Close Button --}}
        <button
            @click="close()"
            class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors z-10"
        >
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        {{-- Previous Button --}}
        <button
            @click="prev()"
            class="absolute left-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white transition-colors z-10 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 backdrop-blur-sm"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>

        {{-- Image --}}
        <div class="max-w-5xl max-h-[85vh] w-full" @click.stop>
            <img
                :src="images[index]"
                :alt="'Gallery image ' + (index + 1)"
                class="w-full h-full object-contain rounded-lg"
            >
        </div>

        {{-- Next Button --}}
        <button
            @click="next()"
            class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white transition-colors z-10 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 backdrop-blur-sm"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>

        {{-- Counter --}}
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/80 text-sm font-medium">
            <span x-text="index + 1"></span> / <span x-text="images.length"></span>
        </div>

        {{-- Thumbnails --}}
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 mt-12 flex gap-2 overflow-x-auto max-w-[80vw] pb-2" x-show="images.length > 1">
            <template x-for="(img, i) in images" :key="i">
                <button
                    @click="index = i"
                    :class="index === i ? 'ring-2 ring-[#D4AF37] opacity-100' : 'opacity-50 hover:opacity-75'"
                    class="w-14 h-14 rounded-md overflow-hidden flex-shrink-0 transition-all"
                >
                    <img :src="img" :alt="'Thumbnail ' + (i + 1)" class="w-full h-full object-cover">
                </button>
            </template>
        </div>
    </div>

    {{-- AOS JS --}}
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    {{-- Swiper JS --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 50
        });

        // Loading overlay
        window.addEventListener('load', () => {
            const overlay = document.getElementById('loading-overlay');
            if (overlay) {
                overlay.style.opacity = '0';
                setTimeout(() => overlay.style.display = 'none', 500);
            }
        });

        // Alpine lightbox component
        function lightbox() {
            return {
                open: false,
                index: 0,
                images: [],
                openLightbox(images, startIndex = 0) {
                    this.images = images;
                    this.index = startIndex;
                    this.open = true;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.open = false;
                    document.body.style.overflow = '';
                },
                next() {
                    this.index = (this.index + 1) % this.images.length;
                },
                prev() {
                    this.index = (this.index - 1 + this.images.length) % this.images.length;
                }
            };
        }
    </script>

    @stack('scripts')
</body>
</html>

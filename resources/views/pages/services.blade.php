@extends('layouts.main')

@php $currentPage = 'services'; @endphp
@section('title', 'Our Services | Earl\'s Place Tourist Resort')

@section('description', 'Explore the premium services offered at Earl\'s Place Tourist Resort including luxury rooms, restaurant, swimming pool, airport transfers, tour packages, and more.')

@section('content')

<section class="relative min-h-[420px] md:min-h-[480px] flex items-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] via-[#0D6358] to-[#1a3a35]"></div>
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 1440 480" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
            <circle cx="200" cy="100" r="300" stroke="#D4AF37" stroke-width="0.5" fill="none" opacity="0.3"/>
            <circle cx="1200" cy="380" r="250" stroke="#D4AF37" stroke-width="0.5" fill="none" opacity="0.3"/>
            <circle cx="700" cy="50" r="150" stroke="white" stroke-width="0.3" fill="none" opacity="0.2"/>
            <path d="M0 400 Q360 300 720 400 T1440 350" stroke="#D4AF37" stroke-width="0.5" fill="none" opacity="0.15"/>
            <path d="M0 420 Q360 320 720 420 T1440 370" stroke="white" stroke-width="0.3" fill="none" opacity="0.1"/>
        </svg>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full"><path d="M0 60V30C120 10 240 0 360 5C480 10 600 35 720 40C840 45 960 30 1080 20C1200 10 1320 5 1440 10V60H0Z" fill="#F8F5F0"/></svg>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <nav data-aos="fade-down" data-aos-duration="600" class="mb-6">
            <ol class="flex items-center gap-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-white/70 hover:text-[#D4AF37] transition-colors duration-300 flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>Home</a></li>
                <li><svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                <li><span class="text-[#D4AF37] font-medium">Services</span></li>
            </ol>
        </nav>
        <h1 class="font-playfair text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-5 leading-tight" data-aos="fade-up" data-aos-duration="800">Our <span class="text-[#D4AF37]">Services</span></h1>
        <p class="text-lg sm:text-xl text-white/80 max-w-2xl leading-relaxed" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">Everything you need for a perfect stay</p>
        <div class="mt-8 flex items-center gap-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200"><span class="block w-12 h-[3px] bg-[#D4AF37] rounded-full"></span><span class="block w-20 h-[3px] bg-gradient-to-r from-[#D4AF37] to-transparent rounded-full"></span></div>
    </div>
</section>

<section class="py-20 md:py-28 bg-[#F8F5F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up" data-aos-duration="800">
            <h2 class="font-playfair text-4xl md:text-5xl font-bold text-[#1F2937] mb-4">What We Offer</h2>
            <div class="flex items-center justify-center gap-3 mb-6"><span class="block w-12 h-[3px] bg-[#D4AF37] rounded-full"></span><span class="block w-20 h-[3px] bg-gradient-to-r from-[#D4AF37] to-[#F8F5F0] rounded-full"></span><span class="block w-12 h-[3px] bg-[#D4AF37] rounded-full"></span></div>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto leading-relaxed">From luxurious accommodations to unforgettable experiences, we provide everything for an extraordinary stay in paradise.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="0">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#0F766E] via-[#0D6358] to-[#1a3a35] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V6H1v15h2v-3h18v3h2V11c0-2.21-1.79-4-4-4z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Luxury Rooms</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Experience unparalleled comfort in our elegantly designed rooms featuring modern amenities, plush bedding, and stunning views of the surrounding nature.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="50">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#D4AF37] via-[#c9a227] to-[#B8941F] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Family Rooms</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Spacious family-friendly rooms designed to accommodate the whole family with extra space, connecting rooms, and child-safe facilities.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#8B4513] via-[#6d3710] to-[#4a2509] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M8.1 13.34l2.83-2.83L3.91 3.5c-1.56 1.56-1.56 4.09 0 5.66l4.19 4.18zm6.78-1.81c1.53.71 3.68.21 5.27-1.38 1.91-1.91 2.28-4.65.81-6.12-1.46-1.46-4.2-1.1-6.12.81-1.59 1.59-2.09 3.74-1.38 5.27L3.7 19.87l1.41 1.41L12 14.41l6.88 6.88 1.41-1.41L13.41 13l1.47-1.47z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Restaurant</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Savor authentic Sri Lankan cuisine and international delicacies prepared by our expert chefs using fresh, locally sourced ingredients.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#0ea5e9] via-[#0284c7] to-[#0369a1] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M22 21c-1.11 0-1.73-.37-2.18-.64-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.46.27-1.07.64-2.18.64s-1.73-.37-2.18-.64c-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.46.27-1.08.64-2.19.64-1.11 0-1.73-.37-2.18-.64-.37-.22-.6-.36-1.15-.36v-2c1.11 0 1.73.37 2.18.64.37.22.6.36 1.15.36.56 0 .78-.13 1.15-.36.46-.27 1.08-.64 2.19-.64s1.73.37 2.18.64c.37.22.6.36 1.15.36s.78-.13 1.15-.36c.45-.27 1.07-.64 2.18-.64s1.73.37 2.18.64c.37.22.6.36 1.15.36v2zM18.67 3.55L12 0 5.33 3.55l1.34 2.68L12 3.56l5.33 2.67 1.34-2.68zM12 5.5c-3.03 0-5.5 2.47-5.5 5.5 0 2 1.1 3.7 2.72 4.62l.58-1.82H12h2.2l.58 1.82C16.4 14.7 17.5 13 17.5 11c0-3.03-2.47-5.5-5.5-5.5z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Swimming Pool</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Take a refreshing dip in our crystal-clear infinity pool overlooking lush greenery, complete with a poolside bar and loungers.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#1F2937] via-[#374151] to-[#4b5563] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Airport Transfer</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Travel hassle-free with our comfortable airport transfer service. Our professional drivers ensure a safe and pleasant journey.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="250">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#6366f1] via-[#4f46e5] to-[#4338ca] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2.01L6 2c-1.1 0-2 .89-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.11-.9-1.99-2-1.99zM18 20H6v-9.02h12V20zm0-11H6V4h12v5zM8 5h2v3H8zm0 7h2v5H8z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Laundry</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Professional laundry and dry-cleaning service available daily to keep you looking your best throughout your stay.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="0">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#dc2626] via-[#b91c1c] to-[#991b1b] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Room Service</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Enjoy gourmet meals and refreshments delivered to your room 24/7. Experience fine dining in the comfort of your private space.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="50">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#059669] via-[#047857] to-[#065f46] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Free WiFi</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Stay connected with complimentary high-speed WiFi available throughout the resort, perfect for both leisure and business travelers.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#78716c] via-[#57534e] to-[#44403c] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Parking</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Secure, complimentary parking available for all guests with 24/7 surveillance for your peace of mind.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#ea580c] via-[#c2410c] to-[#9a3412] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M21 3L3 10.53v.98l6.84 2.65L12.48 21h.98L21 3z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Tour Packages</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Explore Sri Lanka's cultural triangle with our curated tour packages including guided visits to UNESCO World Heritage sites.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#f59e0b] via-[#d97706] to-[#b45309] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5.67s.74 2.65.74 4.8c0 2.06-1.35 3.73-3.41 3.73-2.07 0-3.63-1.67-3.63-3.73l.03-.36C5.21 7.51 4 10.62 4 14c0 4.42 3.58 8 8 8s8-3.58 8-8C20 8.61 17.41 3.8 13.5.67zM11.71 19c-1.78 0-3.22-1.4-3.22-3.14 0-1.62 1.05-2.76 2.81-3.12 1.77-.36 3.6-1.21 4.62-2.58.39 1.29.59 2.65.59 4.04 0 2.65-2.15 4.8-4.8 4.8z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Campfire</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Gather around our evening campfire under the stars, sharing stories and creating unforgettable memories with fellow travelers.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>

            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-duration="700" data-aos-delay="250">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10">
                    <div class="h-52 bg-gradient-to-br from-[#be123c] via-[#9f1239] to-[#881337] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M8.1 13.34l2.83-2.83L3.91 3.5c-1.56 1.56-1.56 4.09 0 5.66l4.19 4.18zm6.78-1.81c1.53.71 3.68.21 5.27-1.38 1.91-1.91 2.28-4.65.81-6.12-1.46-1.46-4.2-1.1-6.12.81-1.59 1.59-2.09 3.74-1.38 5.27L3.7 19.87l1.41 1.41L12 14.41l6.88 6.88 1.41-1.41L13.41 13l1.47-1.47z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    <div class="p-7">
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">BBQ Nights</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-6">Join our weekly BBQ nights featuring grilled meats, seafood, and vegetables prepared by our expert culinary team.</p>
                        <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
        </div>

        <div class="mt-8" data-aos="fade-up" data-aos-duration="700" data-aos-delay="300">
            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                <div class="relative z-10 flex flex-col md:flex-row">
                    <div class="md:w-1/2 h-52 md:h-auto min-h-[200px] bg-gradient-to-br from-[#1e3a5f] via-[#1a3352] to-[#0f2744] relative overflow-hidden">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <svg class="absolute inset-0 m-auto w-16 h-16 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/></svg>
                        <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white to-transparent md:bg-gradient-to-r md:from-transparent md:to-white/10"></div>
                    </div>
                    <div class="md:w-1/2 p-8 md:p-10 flex flex-col justify-center">
                        <h3 class="font-playfair text-2xl font-bold text-[#1F2937] mb-4 group-hover:text-[#0F766E] transition-colors duration-300">Conference Facilities</h3>
                        <p class="text-gray-500 leading-relaxed mb-6">State-of-the-art conference and meeting facilities equipped with modern technology for successful business events. Our versatile spaces accommodate everything from intimate board meetings to large-scale conferences with full AV support and catering.</p>
                        <div><a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold text-sm text-[#D4AF37] border-2 border-[#D4AF37] hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group/btn">Learn More<svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a></div>
                    </div>
                </div>
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
        </div>
    </div>
</section>

<section class="relative py-20 md:py-28 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] via-[#0D6358] to-[#1a3a35]"></div>
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 1440 400" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
            <circle cx="100" cy="200" r="200" stroke="#D4AF37" stroke-width="0.5" fill="none" opacity="0.3"/>
            <circle cx="1340" cy="200" r="180" stroke="#D4AF37" stroke-width="0.5" fill="none" opacity="0.3"/>
            <path d="M0 300 Q720 200 1440 300" stroke="white" stroke-width="0.3" fill="none" opacity="0.15"/>
        </svg>
    </div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div data-aos="zoom-in" data-aos-duration="800">
            <h2 class="font-playfair text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">Ready to Experience Our <span class="text-[#D4AF37]">Services</span>?</h2>
            <p class="text-lg text-white/80 max-w-2xl mx-auto mb-10 leading-relaxed">From the moment you arrive, every detail is taken care of. Let us make your stay truly unforgettable with our world-class services and warm Sri Lankan hospitality.</p>
            <a href="{{ route('booking') }}" class="inline-flex items-center gap-3 px-8 py-4 rounded-full font-bold text-base text-[#1F2937] transition-all duration-300 hover:shadow-xl hover:shadow-[#D4AF37]/30 hover:scale-105 active:scale-95" style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Book Your Stay
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection

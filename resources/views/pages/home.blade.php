@extends('layouts.main')

@php
    $currentPage = 'home';
@endphp

@section('title', "Earl's Place Tourist Resort | Experience Nature. Relax in Comfort.")
@section('description', 'Escape to Earl\'s Place Tourist Resort in Sigiriya, Sri Lanka. Luxury rooms, world-class amenities, and unforgettable adventures surrounded by ancient wonders.')
@section('keywords', 'Sigiriya resort, Sri Lanka hotel, luxury resort Sigiriya, tourist resort, nature retreat')

@section('content')

    {{-- 1. HERO SECTION --}}
    <section class="relative h-screen min-h-[700px] overflow-hidden">
        <div class="swiper hero-swiper absolute inset-0">
            <div class="swiper-wrapper">
                <div class="swiper-slide relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#0a5c54] via-[#0F766E] to-[#0D6358]"></div>
                    <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1600&q=80&auto=format&fit=crop" alt="Swimming pool and lounge area" class="absolute inset-0 w-full h-full object-cover opacity-60" fetchpriority="high" referrerpolicy="no-referrer">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#0a5c54]/60 via-[#0F766E]/40 to-[#0D6358]/60"></div>
                </div>
                <div class="swiper-slide relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#1a3a2f] via-[#0F766E] to-[#065f46]"></div>
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&q=80&auto=format&fit=crop" alt="Luxury resort building" class="absolute inset-0 w-full h-full object-cover opacity-60" referrerpolicy="no-referrer">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#1a3a2f]/60 via-[#0F766E]/40 to-[#065f46]/60"></div>
                </div>
                <div class="swiper-slide relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#064e3b] via-[#047857] to-[#0F766E]"></div>
                    <img src="https://images.unsplash.com/photo-1582560475093-ba66accbc424?w=1600&q=80&auto=format&fit=crop" alt="Tropical nature view" class="absolute inset-0 w-full h-full object-cover opacity-60" referrerpolicy="no-referrer">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#064e3b]/60 via-[#047857]/40 to-[#0F766E]/60"></div>
                </div>
            </div>
        </div>

        <div class="absolute inset-0 bg-gradient-to-b from-[#1F2937]/70 via-[#1F2937]/50 to-[#1F2937]/80 z-[1]"></div>

        <div class="relative z-[2] h-full flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-5 py-2 mb-8" data-aos="fade-down" data-aos-delay="200">
                        <span class="w-2 h-2 rounded-full bg-[#D4AF37] animate-pulse"></span>
                        <span class="text-white/90 text-sm font-medium">Welcome to Paradise</span>
                    </div>
                    <h1 class="font-playfair text-5xl sm:text-6xl lg:text-7xl xl:text-8xl font-bold text-white leading-[1.1] mb-6" data-aos="fade-up" data-aos-delay="400">
                        Experience Nature.
                        <span class="block text-[#D4AF37]">Relax in Comfort.</span>
                    </h1>
                    <p class="text-white/80 text-lg sm:text-xl max-w-xl leading-relaxed mb-10" data-aos="fade-up" data-aos-delay="600">
                        Escape to Earl's Place Tourist Resort and enjoy unforgettable moments surrounded by nature, ancient wonders, and world-class hospitality.
                    </p>
                    <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="800">
                        <a href="{{ url('/booking') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full font-semibold text-[#1F2937] transition-all duration-500 hover:shadow-xl hover:shadow-[#D4AF37]/30 hover:scale-105 active:scale-95" style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Book Now
                        </a>
                        <a href="{{ url('/about') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full font-semibold text-white border-2 border-white/30 hover:border-white hover:bg-white/10 backdrop-blur-sm transition-all duration-500 hover:scale-105 active:scale-95">
                            Explore More
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-[2] flex flex-col items-center gap-2" data-aos="fade-up" data-aos-delay="1200">
            <span class="text-white/60 text-xs font-medium tracking-widest uppercase">Scroll Down</span>
            <div class="w-6 h-10 border-2 border-white/30 rounded-full flex items-start justify-center p-1.5">
                <div class="w-1.5 h-3 bg-[#D4AF37] rounded-full animate-bounce"></div>
            </div>
        </div>

        <div class="absolute bottom-10 right-10 z-[2] hidden lg:block">
            <div class="hero-pagination flex flex-col gap-3"></div>
        </div>
    </section>

    {{-- 2. WHY CHOOSE US --}}
    <section class="py-20 lg:py-28 bg-[#F8F5F0] relative overflow-hidden">
        <div class="absolute top-0 left-0 w-72 h-72 bg-[#0F766E]/5 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-[#D4AF37]/5 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <x-section-header title="Why Choose Us" subtitle="Discover what makes Earl's Place Tourist Resort the perfect destination for your dream getaway in Sigiriya."/>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="group relative bg-white/60 backdrop-blur-md rounded-2xl p-8 border border-white/40 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="0">
                    <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0F766E] to-[#0D6358] rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Comfortable Rooms</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">Spacious, elegantly furnished rooms with modern amenities designed for your ultimate comfort and relaxation.</p>
                    </div>
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="group relative bg-white/60 backdrop-blur-md rounded-2xl p-8 border border-white/40 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0F766E] to-[#0D6358] rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Best Hospitality</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">Warm, genuine Sri Lankan hospitality with attentive staff dedicated to making your stay truly memorable.</p>
                    </div>
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="group relative bg-white/60 backdrop-blur-md rounded-2xl p-8 border border-white/40 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0F766E] to-[#0D6358] rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Delicious Food</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">Savor authentic Sri Lankan cuisine and international dishes prepared by our talented chefs using fresh local ingredients.</p>
                    </div>
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="group relative bg-white/60 backdrop-blur-md rounded-2xl p-8 border border-white/40 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0F766E] to-[#0D6358] rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </div>
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Beautiful Environment</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">Nestled among lush greenery with stunning views of Sigiriya Rock, our resort offers a serene tropical paradise.</p>
                    </div>
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="group relative bg-white/60 backdrop-blur-md rounded-2xl p-8 border border-white/40 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="400">
                    <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0F766E] to-[#0D6358] rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Affordable Prices</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">Premium luxury experiences at competitive prices, ensuring exceptional value without compromising on quality.</p>
                    </div>
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="group relative bg-white/60 backdrop-blur-md rounded-2xl p-8 border border-white/40 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="500">
                    <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0F766E] to-[#0D6358] rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="font-playfair text-xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">24/7 Support</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">Round-the-clock concierge service to assist with anything you need, ensuring a seamless and worry-free stay.</p>
                    </div>
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. TOURIST ATTRACTIONS --}}
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header title="Tourist Attractions" subtitle="Discover the wonders of Sigiriya and its surrounding areas, all just a short drive from our resort."/>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="0">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] to-[#064e3b]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>5km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>10min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Sigiriya Rock Fortress</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">UNESCO World Heritage Site and ancient royal fortress rising 200 meters above the jungle floor.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="100">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#1a3a2f] to-[#0F766E]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>6km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>12min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Pidurangala Rock</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">A spectacular climbing experience with breathtaking panoramic views and ancient rock temple ruins.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="200">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#064e3b] to-[#047857]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>17km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>25min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Dambulla Cave Temple</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">Largest cave temple complex in Sri Lanka with stunning Buddhist murals and over 150 Buddha statues.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="300">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#166534] to-[#065f46]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>30km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>40min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Minneriya National Park</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">Famous for "The Gathering" - the largest assembly of Asian elephants in the world during dry season.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="400">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#14532d] to-[#166534]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>35km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>45min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Kaudulla National Park</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">Another premier elephant watching destination with diverse wildlife including leopards and sloth bears.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="500">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#065f46] to-[#10b981]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>20km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>30min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Hurulu Eco Park</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">A pristine eco-tourism destination with jeep safaris through dense forests teeming with wildlife.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="600">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#713f12] to-[#a16207]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>8km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>15min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Village Safari</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">Immerse yourself in authentic rural Sri Lankan life with bullock cart rides, paddy fields, and traditional cooking.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="700">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#78350f] to-[#92400e]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>25km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>35min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Elephant Safari</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">Get up close with majestic elephants in their natural habitat during an unforgettable jeep safari adventure.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
                <div class="group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500" data-aos="slide-up" data-aos-delay="800">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#0d9488] to-[#14b8a6]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>3km</span>
                            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>5min</span>
                        </div>
                        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">Ayurveda Experience</h3>
                        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">Rejuvenate your body and soul with traditional Ayurvedic treatments and wellness therapies by expert practitioners.</p>
                        <div><span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">Explore <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. FEATURED ROOMS --}}
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header title="Featured Rooms" subtitle="Choose from our selection of beautifully designed rooms and suites, each offering a unique blend of comfort and elegance."/>
            <div class="relative" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper rooms-swiper pb-16">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="group relative bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                                <div class="relative h-64 overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] to-[#064e3b]"></div>
                                    <div class="absolute inset-0 flex items-center justify-center"><svg class="w-20 h-20 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 7h-3V6a4 4 0 00-8 0v1H5a1 1 0 00-1 1v11a3 3 0 003 3h10a3 3 0 003-3V8a1 1 0 00-1-1zM10 6a2 2 0 014 0v1h-4V6zm8 13a1 1 0 01-1 1H7a1 1 0 01-1-1V9h1v1a1 1 0 002 0V9h4v1a1 1 0 002 0V9h1v10z"/></svg></div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937]/60 via-transparent to-transparent"></div>
                                    <div class="absolute top-4 right-4 bg-[#D4AF37] text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">$120<span class="text-xs font-normal opacity-80">/night</span></div>
                                </div>
                                <div class="p-6">
                                    <h3 class="font-playfair text-2xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Deluxe Room</h3>
                                    <div class="flex flex-wrap gap-2 mb-5">
                                        @foreach(['WiFi', 'AC', 'TV', 'Mini Bar'] as $facility)
                                            <span class="inline-flex items-center gap-1.5 bg-[#F8F5F0] text-[#1F2937] text-xs font-medium px-3 py-1.5 rounded-full border border-[#D4AF37]/20"><svg class="w-3.5 h-3.5 text-[#0F766E]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $facility }}</span>
                                        @endforeach
                                    </div>
                                    <a href="{{ url('/booking') }}" class="block w-full text-center py-3 px-6 rounded-xl font-semibold text-white bg-gradient-to-r from-[#D4AF37] via-[#C5A028] to-[#D4AF37] bg-[length:200%_100%] hover:bg-right transition-all duration-500 shadow-md hover:shadow-xl">Book Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="group relative bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                                <div class="relative h-64 overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#D4AF37] to-[#92702B]"></div>
                                    <div class="absolute inset-0 flex items-center justify-center"><svg class="w-20 h-20 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg></div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937]/60 via-transparent to-transparent"></div>
                                    <div class="absolute top-4 right-4 bg-[#D4AF37] text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">$180<span class="text-xs font-normal opacity-80">/night</span></div>
                                </div>
                                <div class="p-6">
                                    <h3 class="font-playfair text-2xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Family Suite</h3>
                                    <div class="flex flex-wrap gap-2 mb-5">
                                        @foreach(['WiFi', 'AC', 'TV', 'Kitchen', 'Balcony'] as $facility)
                                            <span class="inline-flex items-center gap-1.5 bg-[#F8F5F0] text-[#1F2937] text-xs font-medium px-3 py-1.5 rounded-full border border-[#D4AF37]/20"><svg class="w-3.5 h-3.5 text-[#0F766E]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $facility }}</span>
                                        @endforeach
                                    </div>
                                    <a href="{{ url('/booking') }}" class="block w-full text-center py-3 px-6 rounded-xl font-semibold text-white bg-gradient-to-r from-[#D4AF37] via-[#C5A028] to-[#D4AF37] bg-[length:200%_100%] hover:bg-right transition-all duration-500 shadow-md hover:shadow-xl">Book Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="group relative bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                                <div class="relative h-64 overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#1F2937] to-[#374151]"></div>
                                    <div class="absolute inset-0 flex items-center justify-center"><svg class="w-20 h-20 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937]/60 via-transparent to-transparent"></div>
                                    <div class="absolute top-4 right-4 bg-[#D4AF37] text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">$250<span class="text-xs font-normal opacity-80">/night</span></div>
                                    <div class="absolute top-4 left-4 bg-[#0F766E] text-white px-3 py-1 rounded-full text-xs font-semibold">Premium</div>
                                </div>
                                <div class="p-6">
                                    <h3 class="font-playfair text-2xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Premium Villa</h3>
                                    <div class="flex flex-wrap gap-2 mb-5">
                                        @foreach(['WiFi', 'AC', 'TV', 'Pool', 'Kitchen', 'Garden'] as $facility)
                                            <span class="inline-flex items-center gap-1.5 bg-[#F8F5F0] text-[#1F2937] text-xs font-medium px-3 py-1.5 rounded-full border border-[#D4AF37]/20"><svg class="w-3.5 h-3.5 text-[#0F766E]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $facility }}</span>
                                        @endforeach
                                    </div>
                                    <a href="{{ url('/booking') }}" class="block w-full text-center py-3 px-6 rounded-xl font-semibold text-white bg-gradient-to-r from-[#D4AF37] via-[#C5A028] to-[#D4AF37] bg-[length:200%_100%] hover:bg-right transition-all duration-500 shadow-md hover:shadow-xl">Book Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="group relative bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                                <div class="relative h-64 overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#9f1239] to-[#4a0428]"></div>
                                    <div class="absolute inset-0 flex items-center justify-center"><svg class="w-20 h-20 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg></div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937]/60 via-transparent to-transparent"></div>
                                    <div class="absolute top-4 right-4 bg-[#D4AF37] text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">$300<span class="text-xs font-normal opacity-80">/night</span></div>
                                    <div class="absolute top-4 left-4 bg-[#9f1239] text-white px-3 py-1 rounded-full text-xs font-semibold">Exclusive</div>
                                </div>
                                <div class="p-6">
                                    <h3 class="font-playfair text-2xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">Honeymoon Suite</h3>
                                    <div class="flex flex-wrap gap-2 mb-5">
                                        @foreach(['WiFi', 'AC', 'TV', 'Jacuzzi', 'Private Pool', 'Butler'] as $facility)
                                            <span class="inline-flex items-center gap-1.5 bg-[#F8F5F0] text-[#1F2937] text-xs font-medium px-3 py-1.5 rounded-full border border-[#D4AF37]/20"><svg class="w-3.5 h-3.5 text-[#0F766E]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $facility }}</span>
                                        @endforeach
                                    </div>
                                    <a href="{{ url('/booking') }}" class="block w-full text-center py-3 px-6 rounded-xl font-semibold text-white bg-gradient-to-r from-[#D4AF37] via-[#C5A028] to-[#D4AF37] bg-[length:200%_100%] hover:bg-right transition-all duration-500 shadow-md hover:shadow-xl">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="rooms-prev absolute -left-5 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white rounded-full shadow-lg items-center justify-center text-[#1F2937] hover:bg-[#0F766E] hover:text-white transition-all duration-300 hidden lg:flex">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button class="rooms-next absolute -right-5 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white rounded-full shadow-lg items-center justify-center text-[#1F2937] hover:bg-[#0F766E] hover:text-white transition-all duration-300 hidden lg:flex">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div class="rooms-pagination flex justify-center gap-2 mt-4"></div>
            </div>
        </div>
    </section>

    {{-- 4. SERVICES PREVIEW --}}
    <section class="py-20 lg:py-28 bg-[#F8F5F0] relative overflow-hidden">
        <div class="absolute top-0 right-0 w-80 h-80 bg-[#0F766E]/5 rounded-full translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-[#D4AF37]/5 rounded-full -translate-x-1/3 translate-y-1/3 blur-3xl"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <x-section-header title="Our Services" subtitle="From fine dining to adventure tours, we offer a complete range of services to make your stay extraordinary."/>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <x-service-card title="Restaurant" description="Savor authentic Sri Lankan and international cuisines at our in-house restaurant with fresh, locally sourced ingredients." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>' data-aos="fade-up" data-aos-delay="0"/>
                <x-service-card title="Airport Pickup" description="Complimentary airport transfer service with comfortable vehicles to ensure a smooth arrival and departure experience." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>' data-aos="fade-up" data-aos-delay="100"/>
                <x-service-card title="Free WiFi" description="Stay connected with complimentary high-speed WiFi available throughout the resort, in rooms and common areas." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"/></svg>' data-aos="fade-up" data-aos-delay="200"/>
                <x-service-card title="Parking" description="Secure, spacious parking area available for guests with personal vehicles, at no additional charge." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>' data-aos="fade-up" data-aos-delay="300"/>
                <x-service-card title="Laundry" description="Professional laundry and dry-cleaning services available daily to keep you looking fresh throughout your stay." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>' data-aos="fade-up" data-aos-delay="400"/>
                <x-service-card title="Swimming Pool" description="Relax and rejuvenate in our stunning outdoor swimming pool surrounded by tropical gardens and comfortable loungers." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"/></svg>' data-aos="fade-up" data-aos-delay="500"/>
                <x-service-card title="Tour Packages" description="Explore Sigiriya's wonders with our curated tour packages including cultural sites, wildlife safaris, and village tours." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' data-aos="fade-up" data-aos-delay="600"/>
                <x-service-card title="BBQ Area" description="Enjoy outdoor grilling and barbecue nights under the stars with our well-equipped BBQ area and fresh local ingredients." icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/></svg>' data-aos="fade-up" data-aos-delay="700"/>
            </div>
            <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="800">
                <a href="{{ url('/services') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-semibold text-[#0F766E] border-2 border-[#0F766E]/30 hover:bg-[#0F766E] hover:text-white hover:border-[#0F766E] transition-all duration-500">View All Services <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
            </div>
        </div>
    </section>

    {{-- 6. GALLERY --}}
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header title="Our Gallery" subtitle="Take a visual tour of our resort and discover the beauty that awaits you at Earl's Place."/>
            <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 space-y-4">
                @php
                    $galleryGradients = [
                        'from-[#0F766E] to-[#064e3b]',
                        'from-[#D4AF37] to-[#92702B]',
                        'from-[#1F2937] to-[#374151]',
                        'from-[#064e3b] to-[#10b981]',
                        'from-[#14532d] to-[#166534]',
                        'from-[#9f1239] to-[#4a0428]',
                        'from-[#0d9488] to-[#14b8a6]',
                        'from-[#713f12] to-[#a16207]',
                        'from-[#1a3a2f] to-[#0F766E]',
                    ];
                    $galleryHeights = ['h-64', 'h-80', 'h-56', 'h-72', 'h-64', 'h-80', 'h-60', 'h-72', 'h-64'];
                @endphp
                @foreach($galleryGradients as $i => $gradient)
                    <div class="break-inside-avoid relative rounded-2xl overflow-hidden cursor-pointer group" data-aos="fade-in" data-aos-delay="{{ $i * 100 }}">
                        <div class="{{ $galleryHeights[$i] }} bg-gradient-to-br {{ $gradient }}"></div>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-500 flex items-center justify-center">
                            <div class="opacity-0 group-hover:opacity-100 transform scale-50 group-hover:scale-100 transition-all duration-500">
                                <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            </div>
        </div>
    </section>

    {{-- 7. GOOGLE REVIEWS --}}
    <section class="py-20 lg:py-28 bg-[#F8F5F0] relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header title="What Our Guests Say" subtitle="Don't just take our word for it. Hear from our guests who have experienced the magic of Earl's Place."/>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6 mb-14" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-6 h-6 text-[#D4AF37]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <span class="text-3xl font-bold text-[#1F2937] font-playfair">4.8</span>
                </div>
                <div class="hidden sm:block w-px h-10 bg-gray-200"></div>
                <p class="text-gray-500">Based on <span class="font-semibold text-[#1F2937]">4,500+</span> Google Reviews</p>
            </div>
            <div class="relative" data-aos="fade-up" data-aos-delay="300">
                <div class="swiper reviews-swiper pb-16">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide"><x-review-card name="Sarah Johnson" image="https://ui-avatars.com/api/?name=Sarah+Johnson&background=0F766E&color=fff&size=128" review="Absolutely stunning resort! The room was beautifully decorated, the staff were incredibly welcoming, and the views of Sigiriya Rock from our balcony were breathtaking." :rating="5"/></div>
                        <div class="swiper-slide"><x-review-card name="Michael Chen" image="https://ui-avatars.com/api/?name=Michael+Chen&background=D4AF37&color=fff&size=128" review="The best resort experience we've had in Sri Lanka. The food was exceptional, the swimming pool was pristine, and the tour arrangements were flawless." :rating="5"/></div>
                        <div class="swiper-slide"><x-review-card name="Emma Williams" image="https://ui-avatars.com/api/?name=Emma+Williams&background=1F2937&color=fff&size=128" review="A truly magical place. The Honeymoon Suite was beyond our expectations. The private pool and butler service made our anniversary unforgettable." :rating="5"/></div>
                        <div class="swiper-slide"><x-review-card name="David Perera" image="https://ui-avatars.com/api/?name=David+Perera&background=064e3b&color=fff&size=128" review="Perfect location for exploring Sigiriya. The resort arranged our elephant safari and village tour, both were incredible experiences." :rating="5"/></div>
                        <div class="swiper-slide"><x-review-card name="Lisa Tanaka" image="https://ui-avatars.com/api/?name=Lisa+Tanaka&background=9f1239&color=fff&size=128" review="The attention to detail is remarkable. Every meal was a culinary journey, every interaction with staff was warm and genuine." :rating="5"/></div>
                        <div class="swiper-slide"><x-review-card name="James Mitchell" image="https://ui-avatars.com/api/?name=James+Mitchell&background=713f12&color=fff&size=128" review="We stayed for 5 nights and it wasn't enough! The Ayurveda spa treatments were heavenly, the restaurant served the best curries we've ever tasted." :rating="5"/></div>
                    </div>
                </div>
                <button class="reviews-prev absolute -left-5 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white rounded-full shadow-lg hidden lg:flex items-center justify-center text-[#1F2937] hover:bg-[#0F766E] hover:text-white transition-all duration-300"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
                <button class="reviews-next absolute -right-5 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white rounded-full shadow-lg hidden lg:flex items-center justify-center text-[#1F2937] hover:bg-[#0F766E] hover:text-white transition-all duration-300"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
                <div class="reviews-pagination flex justify-center gap-2 mt-4"></div>
            </div>
            <div class="text-center mt-10" data-aos="fade-up" data-aos-delay="400">
                <a href="https://www.google.com/maps" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 px-8 py-3.5 rounded-full font-semibold text-[#1F2937] bg-white border-2 border-gray-200 hover:border-[#D4AF37] hover:shadow-lg transition-all duration-500">
                    <svg class="w-6 h-6" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    See All Reviews on Google
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- 8. STATISTICS --}}
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] via-[#0a5c54] to-[#064e3b]"></div>
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <x-stat-card value="5000" label="Happy Guests" icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' data-aos="fade-up" data-aos-delay="0"/>
                <x-stat-card value="25" label="Luxury Rooms" icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>' data-aos="fade-up" data-aos-delay="100"/>
                <x-stat-card value="10" label="Years Experience" icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' data-aos="fade-up" data-aos-delay="200"/>
                <x-stat-card value="4500" label="Positive Reviews" icon='<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>' data-aos="fade-up" data-aos-delay="300"/>
            </div>
        </div>
    </section>

    {{-- 9. CALL TO ACTION --}}
    <section class="py-20 lg:py-28 bg-gradient-to-br from-[#0F766E] via-[#0a5c54] to-[#064e3b] relative overflow-hidden">
        <div class="absolute inset-0 opacity-30 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MDAiIGhlaWdodD0iODAwIj48ZGVmcz48cGF0dGVybiBpZD0icSIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSIgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIj48cGF0aCBkPSJNMCA2MGw2MC02ME0wIDBsNjAgNjAiIHN0cm9rZT0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIgc3Ryb2tlLXdpZHRoPSIxIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCBmaWxsPSJ1cmwoInEpKSIgd2lkdGg9IjgwMCIgaGVpZ2h0PSI4MDAiLz48L3N2Zz4=')]"></div>
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-playfair text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6" data-aos="fade-up" data-aos-delay="200">Ready for Your Next Adventure?</h2>
            <p class="text-white/80 text-lg sm:text-xl mb-10 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="400">Book your stay at Earl's Place Tourist Resort today and create memories that will last a lifetime.</p>
            <a href="{{ url('/booking') }}" class="inline-flex items-center gap-2 px-10 py-4 rounded-full font-semibold text-[#1F2937] transition-all duration-500 hover:shadow-xl hover:shadow-[#D4AF37]/30 hover:scale-105 active:scale-95" style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);" data-aos="fade-up" data-aos-delay="600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Book Now
            </a>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper('.hero-swiper', {
            loop: true,
            autoplay: { delay: 6000, disableOnInteraction: false },
            effect: 'fade',
            fadeEffect: { crossFade: true },
            speed: 1200,
            pagination: { el: '.hero-pagination', clickable: true, type: 'bullets' }
        });
        new Swiper('.rooms-swiper', {
            loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            speed: 800,
            slidesPerView: 1,
            spaceBetween: 24,
            navigation: { nextEl: '.rooms-next', prevEl: '.rooms-prev' },
            pagination: { el: '.rooms-pagination', clickable: true },
            breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
        });
        new Swiper('.reviews-swiper', {
            loop: true,
            autoplay: { delay: 5000, disableOnInteraction: false },
            speed: 800,
            slidesPerView: 1,
            spaceBetween: 24,
            navigation: { nextEl: '.reviews-next', prevEl: '.reviews-prev' },
            pagination: { el: '.reviews-pagination', clickable: true },
            breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
        });
        const counters = document.querySelectorAll('.counter');
        const animateCounters = () => {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;
                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.textContent = Math.floor(current).toLocaleString();
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString();
                    }
                };
                updateCounter();
            });
        };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.disconnect();
                }
            });
        }, { threshold: 0.5 });
        const statsSection = document.querySelector('.grid.grid-cols-2');
        if (statsSection) observer.observe(statsSection);
    });
</script>
@endpush

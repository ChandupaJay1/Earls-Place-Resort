@extends('layouts.main')

@php
    $currentPage = 'about';
@endphp

@section('title', 'About Us | Earl\'s Place Tourist Resort')
@section('description', 'Discover the story of Earl\'s Place Tourist Resort - a luxury eco-resort nestled near Sigiriya, Sri Lanka, offering exceptional hospitality since 2015.')

@section('content')

    {{-- ============================================= --}}
    {{-- HERO BANNER --}}
    {{-- ============================================= --}}
    <section class="relative min-h-[500px] md:min-h-[600px] flex items-center justify-center overflow-hidden">
        {{-- Background Image with Parallax --}}
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat bg-fixed" style="background-image: url('{{ asset('images/about-hero.jpg') }}');">
        </div>

        {{-- Gradient Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E]/90 via-[#0F766E]/80 to-[#0F766E]/70"></div>

        {{-- Decorative Pattern --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23D4AF37&quot; fill-opacity=&quot;0.4&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            {{-- Breadcrumb --}}
            <nav class="flex items-center justify-center space-x-2 text-sm mb-8" data-aos="fade-down">
                <a href="{{ route('home') }}" class="text-white/70 hover:text-[#D4AF37] transition-colors duration-300 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Home</span>
                </a>
                <span class="text-white/40">/</span>
                <span class="text-[#D4AF37]">About</span>
            </nav>

            {{-- Title --}}
            <h1 class="font-playfair text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight" data-aos="fade-up" data-aos-delay="100">
                About <span class="text-[#D4AF37]">Earl's Place</span>
            </h1>

            {{-- Subtitle --}}
            <p class="font-poppins text-lg sm:text-xl text-white/80 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                Discover our story of hospitality and nature
            </p>

            {{-- Decorative Line --}}
            <div class="mt-8 flex items-center justify-center space-x-3" data-aos="fade-up" data-aos-delay="300">
                <div class="w-12 h-px bg-[#D4AF37]/50"></div>
                <div class="w-3 h-3 rotate-45 border-2 border-[#D4AF37]"></div>
                <div class="w-12 h-px bg-[#D4AF37]/50"></div>
            </div>
        </div>

        {{-- Scroll Indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    {{-- ============================================= --}}
    {{-- OUR STORY SECTION --}}
    {{-- ============================================= --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                {{-- Text Content --}}
                <div data-aos="slide-right" data-aos-duration="1000">
                    {{-- Section Label --}}
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-px bg-[#D4AF37]"></div>
                        <span class="font-poppins text-sm font-semibold text-[#D4AF37] uppercase tracking-widest">Our Story</span>
                    </div>

                    <h2 class="font-playfair text-3xl sm:text-4xl lg:text-5xl font-bold text-[#1F2937] mb-6 leading-tight">
                        A Legacy of <span class="text-[#0F766E]">Hospitality</span>
                    </h2>

                    <div class="space-y-5 text-[#4B5563] font-poppins leading-relaxed">
                        <p>
                            Founded in 2015, Earl's Place Tourist Resort was born from a family's deep passion for hospitality and a profound love for the natural beauty of Sri Lanka. Nestled in the heart of the cultural triangle, just a short drive from the iconic Sigiriya Rock Fortress, our resort offers a unique blend of luxury, comfort, and sustainability.
                        </p>
                        <p>
                            Our founders envisioned a sanctuary where travelers could escape the hustle of everyday life and immerse themselves in the serene beauty of Sri Lanka's lush landscapes. From humble beginnings with just five rooms, we have grown into a beloved destination that welcomes guests from around the world.
                        </p>
                        <p>
                            At Earl's Place, sustainability isn't just a practice—it's our philosophy. We have implemented eco-friendly initiatives throughout our operations, from solar energy and rainwater harvesting to organic gardens that supply our kitchen. Every detail is thoughtfully curated to minimize our environmental footprint while maximizing your comfort and experience.
                        </p>
                        <p>
                            Our commitment to exceptional service and environmental responsibility has earned us recognition as one of Sri Lanka's premier eco-luxury resorts. We invite you to become part of our story and create memories that will last a lifetime.
                        </p>
                    </div>

                    {{-- Stats --}}
                    <div class="mt-10 grid grid-cols-3 gap-6">
                        <div class="text-center p-4 rounded-xl bg-[#F8F5F0]">
                            <div class="font-playfair text-3xl font-bold text-[#0F766E]">25+</div>
                            <div class="font-poppins text-sm text-[#6B7280] mt-1">Luxury Rooms</div>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-[#F8F5F0]">
                            <div class="font-playfair text-3xl font-bold text-[#0F766E]">9+</div>
                            <div class="font-poppins text-sm text-[#6B7280] mt-1">Years Experience</div>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-[#F8F5F0]">
                            <div class="font-playfair text-3xl font-bold text-[#0F766E]">5K+</div>
                            <div class="font-poppins text-sm text-[#6B7280] mt-1">Happy Guests</div>
                        </div>
                    </div>
                </div>

                {{-- Image --}}
                <div class="relative" data-aos="slide-left" data-aos-duration="1000">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <div class="aspect-[4/5] bg-gradient-to-br from-[#0F766E] via-[#0d6b5f] to-[#065f46] flex items-center justify-center">
                            <div class="text-center text-white/80">
                                <svg class="w-24 h-24 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <p class="font-playfair text-lg">Resort Image</p>
                            </div>
                        </div>

                        {{-- Floating Card --}}
                        <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl p-6 max-w-[200px]" data-aos="fade-up" data-aos-delay="300">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-[#D4AF37]/10 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-[#D4AF37]" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-playfair text-xl font-bold text-[#1F2937]">4.8</div>
                                    <div class="font-poppins text-xs text-[#6B7280]">Guest Rating</div>
                                </div>
                            </div>
                        </div>

                        {{-- Gold Corner Accent --}}
                        <div class="absolute top-0 right-0 w-20 h-20">
                            <div class="absolute top-0 right-0 w-full h-full bg-[#D4AF37]" style="clip-path: polygon(100% 0, 0 0, 100% 100%);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================= --}}
    {{-- MISSION & VISION SECTION --}}
    {{-- ============================================= --}}
    <section class="py-20 lg:py-28 bg-[#F8F5F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
                {{-- Mission Card --}}
                <div class="group relative bg-white rounded-2xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    {{-- Decorative Background --}}
                    <div class="absolute top-0 right-0 w-40 h-40 bg-[#0F766E]/5 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-[#D4AF37]/5 rounded-full translate-y-1/2 -translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        {{-- Icon --}}
                        <div class="w-16 h-16 bg-[#0F766E]/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-[#0F766E] transition-colors duration-500">
                            <svg class="w-8 h-8 text-[#0F766E] group-hover:text-white transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>

                        {{-- Label --}}
                        <span class="font-poppins text-sm font-semibold text-[#D4AF37] uppercase tracking-widest">Our Mission</span>

                        {{-- Heading --}}
                        <h3 class="font-playfair text-2xl lg:text-3xl font-bold text-[#1F2937] mt-3 mb-5">What We Stand For</h3>

                        {{-- Description --}}
                        <p class="font-poppins text-[#4B5563] leading-relaxed">
                            To provide an exceptional hospitality experience that combines luxury, comfort, and sustainability while showcasing the natural beauty of Sri Lanka's cultural triangle.
                        </p>

                        {{-- Decorative Line --}}
                        <div class="mt-8 flex items-center space-x-2">
                            <div class="w-8 h-1 bg-[#0F766E] rounded-full"></div>
                            <div class="w-2 h-1 bg-[#D4AF37] rounded-full"></div>
                            <div class="w-1 h-1 bg-[#D4AF37]/50 rounded-full"></div>
                        </div>
                    </div>
                </div>

                {{-- Vision Card --}}
                <div class="group relative bg-white rounded-2xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    {{-- Decorative Background --}}
                    <div class="absolute top-0 left-0 w-40 h-40 bg-[#D4AF37]/5 rounded-full -translate-y-1/2 -translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="absolute bottom-0 right-0 w-32 h-32 bg-[#0F766E]/5 rounded-full translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        {{-- Icon --}}
                        <div class="w-16 h-16 bg-[#D4AF37]/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-[#D4AF37] transition-colors duration-500">
                            <svg class="w-8 h-8 text-[#D4AF37] group-hover:text-white transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>

                        {{-- Label --}}
                        <span class="font-poppins text-sm font-semibold text-[#D4AF37] uppercase tracking-widest">Our Vision</span>

                        {{-- Heading --}}
                        <h3 class="font-playfair text-2xl lg:text-3xl font-bold text-[#1F2937] mt-3 mb-5">Where We're Headed</h3>

                        {{-- Description --}}
                        <p class="font-poppins text-[#4B5563] leading-relaxed">
                            To become the most preferred eco-luxury resort destination in Sri Lanka, known for outstanding service, environmental responsibility, and creating lasting memories for every guest.
                        </p>

                        {{-- Decorative Line --}}
                        <div class="mt-8 flex items-center space-x-2">
                            <div class="w-8 h-1 bg-[#D4AF37] rounded-full"></div>
                            <div class="w-2 h-1 bg-[#0F766E] rounded-full"></div>
                            <div class="w-1 h-1 bg-[#0F766E]/50 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================= --}}
    {{-- CORE VALUES SECTION --}}
    {{-- ============================================= --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                    <span class="font-poppins text-sm font-semibold text-[#D4AF37] uppercase tracking-widest">What Drives Us</span>
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                </div>
                <h2 class="font-playfair text-3xl sm:text-4xl lg:text-5xl font-bold text-[#1F2937] mb-4">
                    Our Core <span class="text-[#0F766E]">Values</span>
                </h2>
                <p class="font-poppins text-[#6B7280] text-lg">
                    The principles that guide every aspect of our resort and guest experience
                </p>
            </div>

            {{-- Values Grid --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Excellence --}}
                <div class="group p-8 rounded-2xl bg-[#F8F5F0] hover:bg-[#0F766E] transition-all duration-500" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-[#D4AF37]/10 group-hover:bg-white/20 rounded-xl flex items-center justify-center mb-5 transition-colors duration-500">
                        <svg class="w-7 h-7 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-[#1F2937] group-hover:text-white mb-3 transition-colors duration-500">Excellence</h3>
                    <p class="font-poppins text-[#6B7280] group-hover:text-white/80 text-sm leading-relaxed transition-colors duration-500">
                        We strive for excellence in every detail, from the quality of our rooms to the warmth of our service, ensuring an unmatched guest experience.
                    </p>
                </div>

                {{-- Sustainability --}}
                <div class="group p-8 rounded-2xl bg-[#F8F5F0] hover:bg-[#0F766E] transition-all duration-500" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-[#D4AF37]/10 group-hover:bg-white/20 rounded-xl flex items-center justify-center mb-5 transition-colors duration-500">
                        <svg class="w-7 h-7 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-[#1F2937] group-hover:text-white mb-3 transition-colors duration-500">Sustainability</h3>
                    <p class="font-poppins text-[#6B7280] group-hover:text-white/80 text-sm leading-relaxed transition-colors duration-500">
                        Environmental responsibility is at our core. We implement eco-friendly practices to preserve Sri Lanka's natural beauty for future generations.
                    </p>
                </div>

                {{-- Hospitality --}}
                <div class="group p-8 rounded-2xl bg-[#F8F5F0] hover:bg-[#0F766E] transition-all duration-500" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 bg-[#D4AF37]/10 group-hover:bg-white/20 rounded-xl flex items-center justify-center mb-5 transition-colors duration-500">
                        <svg class="w-7 h-7 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-[#1F2937] group-hover:text-white mb-3 transition-colors duration-500">Hospitality</h3>
                    <p class="font-poppins text-[#6B7280] group-hover:text-white/80 text-sm leading-relaxed transition-colors duration-500">
                        Warm, genuine Sri Lankan hospitality is the heart of everything we do. Every guest is treated as family, with care and attention to their needs.
                    </p>
                </div>

                {{-- Integrity --}}
                <div class="group p-8 rounded-2xl bg-[#F8F5F0] hover:bg-[#0F766E] transition-all duration-500" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-[#D4AF37]/10 group-hover:bg-white/20 rounded-xl flex items-center justify-center mb-5 transition-colors duration-500">
                        <svg class="w-7 h-7 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-[#1F2937] group-hover:text-white mb-3 transition-colors duration-500">Integrity</h3>
                    <p class="font-poppins text-[#6B7280] group-hover:text-white/80 text-sm leading-relaxed transition-colors duration-500">
                        We conduct our business with transparency, honesty, and ethical practices, building trust with our guests, staff, and community.
                    </p>
                </div>

                {{-- Innovation --}}
                <div class="group p-8 rounded-2xl bg-[#F8F5F0] hover:bg-[#0F766E] transition-all duration-500" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-[#D4AF37]/10 group-hover:bg-white/20 rounded-xl flex items-center justify-center mb-5 transition-colors duration-500">
                        <svg class="w-7 h-7 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-[#1F2937] group-hover:text-white mb-3 transition-colors duration-500">Innovation</h3>
                    <p class="font-poppins text-[#6B7280] group-hover:text-white/80 text-sm leading-relaxed transition-colors duration-500">
                        We embrace new ideas and technologies to continuously improve our services and create unique, memorable experiences for our guests.
                    </p>
                </div>

                {{-- Community --}}
                <div class="group p-8 rounded-2xl bg-[#F8F5F0] hover:bg-[#0F766E] transition-all duration-500" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 bg-[#D4AF37]/10 group-hover:bg-white/20 rounded-xl flex items-center justify-center mb-5 transition-colors duration-500">
                        <svg class="w-7 h-7 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-[#1F2937] group-hover:text-white mb-3 transition-colors duration-500">Community</h3>
                    <p class="font-poppins text-[#6B7280] group-hover:text-white/80 text-sm leading-relaxed transition-colors duration-500">
                        We actively support and engage with our local community, creating positive impact through employment, partnerships, and social initiatives.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================= --}}
    {{-- MEET OUR TEAM SECTION --}}
    {{-- ============================================= --}}
    <section class="py-20 lg:py-28 bg-[#1F2937]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                    <span class="font-poppins text-sm font-semibold text-[#D4AF37] uppercase tracking-widest">The People Behind</span>
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                </div>
                <h2 class="font-playfair text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
                    Meet Our <span class="text-[#D4AF37]">Team</span>
                </h2>
                <p class="font-poppins text-gray-400 text-lg">
                    Dedicated professionals committed to making your stay extraordinary
                </p>
            </div>

            {{-- Team Grid --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Team Member 1 --}}
                <div class="group" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative rounded-2xl overflow-hidden bg-[#2D3748] hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        {{-- Photo Placeholder --}}
                        <div class="aspect-[3/4] bg-gradient-to-br from-[#0F766E] via-[#0d6b5f] to-[#D4AF37] flex items-center justify-center relative overflow-hidden">
                            <div class="text-center text-white/80">
                                <svg class="w-20 h-20 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <p class="font-playfair text-sm">Photo</p>
                            </div>

                            {{-- Overlay on Hover --}}
                            <div class="absolute inset-0 bg-[#0F766E]/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                                <div class="flex space-x-3">
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-6">
                            <h3 class="font-playfair text-xl font-bold text-white group-hover:text-[#D4AF37] transition-colors duration-300">Amal Perera</h3>
                            <p class="font-poppins text-[#D4AF37] text-sm mt-1">General Manager</p>
                            <p class="font-poppins text-gray-400 text-sm mt-3 leading-relaxed">
                                With over 15 years in hospitality, Amal leads our team with passion and dedication to excellence.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Team Member 2 --}}
                <div class="group" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative rounded-2xl overflow-hidden bg-[#2D3748] hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="aspect-[3/4] bg-gradient-to-br from-[#D4AF37] via-[#c9a227] to-[#0F766E] flex items-center justify-center relative overflow-hidden">
                            <div class="text-center text-white/80">
                                <svg class="w-20 h-20 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <p class="font-playfair text-sm">Photo</p>
                            </div>
                            <div class="absolute inset-0 bg-[#0F766E]/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                                <div class="flex space-x-3">
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-playfair text-xl font-bold text-white group-hover:text-[#D4AF37] transition-colors duration-300">Nipuni Silva</h3>
                            <p class="font-poppins text-[#D4AF37] text-sm mt-1">Head of Hospitality</p>
                            <p class="font-poppins text-gray-400 text-sm mt-3 leading-relaxed">
                                Nipuni ensures every guest interaction is warm, personalized, and exceeds expectations.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Team Member 3 --}}
                <div class="group" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative rounded-2xl overflow-hidden bg-[#2D3748] hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="aspect-[3/4] bg-gradient-to-br from-[#0F766E] via-[#D4AF37] to-[#065f46] flex items-center justify-center relative overflow-hidden">
                            <div class="text-center text-white/80">
                                <svg class="w-20 h-20 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <p class="font-playfair text-sm">Photo</p>
                            </div>
                            <div class="absolute inset-0 bg-[#0F766E]/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                                <div class="flex space-x-3">
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-playfair text-xl font-bold text-white group-hover:text-[#D4AF37] transition-colors duration-300">Kasun Fernando</h3>
                            <p class="font-poppins text-[#D4AF37] text-sm mt-1">Head Chef</p>
                            <p class="font-poppins text-gray-400 text-sm mt-3 leading-relaxed">
                                Kasun crafts authentic Sri Lankan and international cuisines using locally sourced ingredients.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Team Member 4 --}}
                <div class="group" data-aos="fade-up" data-aos-delay="400">
                    <div class="relative rounded-2xl overflow-hidden bg-[#2D3748] hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                        <div class="aspect-[3/4] bg-gradient-to-br from-[#D4AF37] via-[#0F766E] to-[#1F2937] flex items-center justify-center relative overflow-hidden">
                            <div class="text-center text-white/80">
                                <svg class="w-20 h-20 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <p class="font-playfair text-sm">Photo</p>
                            </div>
                            <div class="absolute inset-0 bg-[#0F766E]/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                                <div class="flex space-x-3">
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-playfair text-xl font-bold text-white group-hover:text-[#D4AF37] transition-colors duration-300">Tharaka Mendis</h3>
                            <p class="font-poppins text-[#D4AF37] text-sm mt-1">Tour Coordinator</p>
                            <p class="font-poppins text-gray-400 text-sm mt-3 leading-relaxed">
                                Tharaka curates unforgettable excursions to Sigiriya, Dambulla, and other cultural wonders.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================= --}}
    {{-- TIMELINE SECTION --}}
    {{-- ============================================= --}}
    <section class="py-20 lg:py-28 bg-[#F8F5F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                    <span class="font-poppins text-sm font-semibold text-[#D4AF37] uppercase tracking-widest">Milestones</span>
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                </div>
                <h2 class="font-playfair text-3xl sm:text-4xl lg:text-5xl font-bold text-[#1F2937] mb-4">
                    Our <span class="text-[#0F766E]">Journey</span>
                </h2>
                <p class="font-poppins text-[#6B7280] text-lg">
                    A timeline of key moments that shaped who we are today
                </p>
            </div>

            {{-- Timeline --}}
            <div class="relative">
                {{-- Vertical Line --}}
                <div class="absolute left-1/2 -translate-x-1/2 w-px h-full bg-[#D4AF37]/30 hidden md:block"></div>
                <div class="absolute left-8 w-px h-full bg-[#D4AF37]/30 md:hidden"></div>

                {{-- Timeline Items --}}
                <div class="space-y-12 md:space-y-16">
                    {{-- 2015 --}}
                    <div class="relative flex flex-col md:flex-row items-start md:items-center" data-aos="fade-right" data-aos-delay="100">
                        {{-- Content (Left on Desktop) --}}
                        <div class="w-full md:w-1/2 md:pr-16 md:text-right pl-16 md:pl-0">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <span class="font-playfair text-2xl font-bold text-[#D4AF37]">2015</span>
                                <h3 class="font-playfair text-xl font-bold text-[#1F2937] mt-2">Foundation</h3>
                                <p class="font-poppins text-[#6B7280] text-sm mt-3 leading-relaxed">
                                    Earl's Place was founded by a family passionate about hospitality, with a vision to create a sanctuary near the ancient Sigiriya Rock Fortress.
                                </p>
                            </div>
                        </div>

                        {{-- Dot --}}
                        <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-5 h-5 bg-[#D4AF37] rounded-full border-4 border-[#F8F5F0] z-10 shadow-lg"></div>

                        {{-- Spacer for Right Side --}}
                        <div class="hidden md:block w-1/2"></div>
                    </div>

                    {{-- 2017 --}}
                    <div class="relative flex flex-col md:flex-row items-start md:items-center" data-aos="fade-left" data-aos-delay="200">
                        <div class="hidden md:block w-1/2"></div>

                        <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-5 h-5 bg-[#D4AF37] rounded-full border-4 border-[#F8F5F0] z-10 shadow-lg"></div>

                        <div class="w-full md:w-1/2 md:pl-16 pl-16">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <span class="font-playfair text-2xl font-bold text-[#D4AF37]">2017</span>
                                <h3 class="font-playfair text-xl font-bold text-[#1F2937] mt-2">Expansion</h3>
                                <p class="font-poppins text-[#6B7280] text-sm mt-3 leading-relaxed">
                                    Added 10 new luxury rooms to accommodate growing demand, each designed with traditional Sri Lankan aesthetics and modern comforts.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- 2018 --}}
                    <div class="relative flex flex-col md:flex-row items-start md:items-center" data-aos="fade-right" data-aos-delay="300">
                        <div class="w-full md:w-1/2 md:pr-16 md:text-right pl-16 md:pl-0">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <span class="font-playfair text-2xl font-bold text-[#D4AF37]">2018</span>
                                <h3 class="font-playfair text-xl font-bold text-[#1F2937] mt-2">Restaurant</h3>
                                <p class="font-poppins text-[#6B7280] text-sm mt-3 leading-relaxed">
                                    Opened our signature restaurant, offering authentic Sri Lankan cuisine and international dishes prepared with locally sourced ingredients.
                                </p>
                            </div>
                        </div>

                        <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-5 h-5 bg-[#D4AF37] rounded-full border-4 border-[#F8F5F0] z-10 shadow-lg"></div>

                        <div class="hidden md:block w-1/2"></div>
                    </div>

                    {{-- 2019 --}}
                    <div class="relative flex flex-col md:flex-row items-start md:items-center" data-aos="fade-left" data-aos-delay="400">
                        <div class="hidden md:block w-1/2"></div>

                        <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-5 h-5 bg-[#D4AF37] rounded-full border-4 border-[#F8F5F0] z-10 shadow-lg"></div>

                        <div class="w-full md:w-1/2 md:pl-16 pl-16">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <span class="font-playfair text-2xl font-bold text-[#D4AF37]">2019</span>
                                <h3 class="font-playfair text-xl font-bold text-[#1F2937] mt-2">Recognition</h3>
                                <p class="font-poppins text-[#6B7280] text-sm mt-3 leading-relaxed">
                                    Won the prestigious Best Eco-Resort Award, recognizing our commitment to sustainability and exceptional guest experiences.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- 2022 --}}
                    <div class="relative flex flex-col md:flex-row items-start md:items-center" data-aos="fade-right" data-aos-delay="500">
                        <div class="w-full md:w-1/2 md:pr-16 md:text-right pl-16 md:pl-0">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <span class="font-playfair text-2xl font-bold text-[#D4AF37]">2022</span>
                                <h3 class="font-playfair text-xl font-bold text-[#1F2937] mt-2">Renovation</h3>
                                <p class="font-poppins text-[#6B7280] text-sm mt-3 leading-relaxed">
                                    Completed a comprehensive property renovation, upgrading all facilities while maintaining our eco-friendly standards and tropical charm.
                                </p>
                            </div>
                        </div>

                        <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-5 h-5 bg-[#D4AF37] rounded-full border-4 border-[#F8F5F0] z-10 shadow-lg"></div>

                        <div class="hidden md:block w-1/2"></div>
                    </div>

                    {{-- 2024 --}}
                    <div class="relative flex flex-col md:flex-row items-start md:items-center" data-aos="fade-left" data-aos-delay="600">
                        <div class="hidden md:block w-1/2"></div>

                        <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-5 h-5 bg-[#D4AF37] rounded-full border-4 border-[#F8F5F0] z-10 shadow-lg"></div>

                        <div class="w-full md:w-1/2 md:pl-16 pl-16">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <span class="font-playfair text-2xl font-bold text-[#D4AF37]">2024</span>
                                <h3 class="font-playfair text-xl font-bold text-[#1F2937] mt-2">Growth</h3>
                                <p class="font-poppins text-[#6B7280] text-sm mt-3 leading-relaxed">
                                    Expanded to 25 premium rooms with enhanced amenities, solidifying our position as a leading eco-luxury destination in Sri Lanka.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================= --}}
    {{-- PHOTO GALLERY SECTION --}}
    {{-- ============================================= --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                    <span class="font-poppins text-sm font-semibold text-[#D4AF37] uppercase tracking-widest">Visual Journey</span>
                    <div class="w-12 h-px bg-[#D4AF37]"></div>
                </div>
                <h2 class="font-playfair text-3xl sm:text-4xl lg:text-5xl font-bold text-[#1F2937] mb-4">
                    Photo <span class="text-[#0F766E]">Gallery</span>
                </h2>
                <p class="font-poppins text-[#6B7280] text-lg">
                    Glimpses of the beauty and tranquility that await you
                </p>
            </div>

            {{-- Masonry Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" x-data="{ lightboxOpen: false, currentImages: [], currentIndex: 0 }">
                {{-- Image 1 - Tall --}}
                <div class="row-span-2 group cursor-pointer" data-aos="fade-up" data-aos-delay="100" onclick="openGallery(0)">
                    <div class="relative rounded-xl overflow-hidden h-full min-h-[300px]">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] to-[#065f46] flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#0F766E]/0 group-hover:bg-[#0F766E]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image 2 --}}
                <div class="group cursor-pointer" data-aos="fade-up" data-aos-delay="150" onclick="openGallery(1)">
                    <div class="relative rounded-xl overflow-hidden aspect-square">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#D4AF37] to-[#c9a227] flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#D4AF37]/0 group-hover:bg-[#D4AF37]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image 3 --}}
                <div class="group cursor-pointer" data-aos="fade-up" data-aos-delay="200" onclick="openGallery(2)">
                    <div class="relative rounded-xl overflow-hidden aspect-square">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#1F2937] to-[#374151] flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#1F2937]/0 group-hover:bg-[#1F2937]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image 4 --}}
                <div class="group cursor-pointer" data-aos="fade-up" data-aos-delay="250" onclick="openGallery(3)">
                    <div class="relative rounded-xl overflow-hidden aspect-square">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] to-[#D4AF37] flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#0F766E]/0 group-hover:bg-[#0F766E]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image 5 --}}
                <div class="group cursor-pointer" data-aos="fade-up" data-aos-delay="300" onclick="openGallery(4)">
                    <div class="relative rounded-xl overflow-hidden aspect-square">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#065f46] to-[#0F766E] flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#065f46]/0 group-hover:bg-[#065f46]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image 6 --}}
                <div class="group cursor-pointer" data-aos="fade-up" data-aos-delay="350" onclick="openGallery(5)">
                    <div class="relative rounded-xl overflow-hidden aspect-square">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#c9a227] to-[#D4AF37] flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#D4AF37]/0 group-hover:bg-[#D4AF37]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image 7 - Tall --}}
                <div class="row-span-2 group cursor-pointer" data-aos="fade-up" data-aos-delay="400" onclick="openGallery(6)">
                    <div class="relative rounded-xl overflow-hidden h-full min-h-[300px]">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#374151] to-[#1F2937] flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#374151]/0 group-hover:bg-[#374151]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Image 8 --}}
                <div class="group cursor-pointer" data-aos="fade-up" data-aos-delay="450" onclick="openGallery(7)">
                    <div class="relative rounded-xl overflow-hidden aspect-square">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#0F766E] to-[#1F2937] flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-[#0F766E]/0 group-hover:bg-[#0F766E]/40 transition-all duration-500 flex items-center justify-center">
                            <div class="transform scale-0 group-hover:scale-100 transition-transform duration-300">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    function openGallery(index) {
        const images = [
            '{{ asset("images/gallery/1.jpg") }}',
            '{{ asset("images/gallery/2.jpg") }}',
            '{{ asset("images/gallery/3.jpg") }}',
            '{{ asset("images/gallery/4.jpg") }}',
            '{{ asset("images/gallery/5.jpg") }}',
            '{{ asset("images/gallery/6.jpg") }}',
            '{{ asset("images/gallery/7.jpg") }}',
            '{{ asset("images/gallery/8.jpg") }}'
        ];

        if (typeof Alpine !== 'undefined') {
            const lightboxData = Alpine.$data(document.querySelector('[x-data="lightbox()"]'));
            if (lightboxData) {
                lightboxData.openLightbox(images, index);
            }
        }
    }
</script>
@endpush
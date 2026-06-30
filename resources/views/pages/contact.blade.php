@extends('layouts.main')

@php
    $currentPage = 'contact';
@endphp

@section('title', 'Contact Us | Earl\'s Place Tourist Resort')
@section('description', 'Get in touch with Earl\'s Place Tourist Resort. We\'re here to help with bookings, inquiries, and special requests.')

@section('content')

{{-- Hero Banner --}}
<section class="relative min-h-[45vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img
            src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=1920&q=80"
            alt="Contact Earl's Place"
            class="w-full h-full object-cover"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-[#1F2937]/90 via-[#0F766E]/70 to-[#1F2937]/80"></div>
    </div>
    <div class="relative z-10 text-center px-4">
        <nav class="mb-6" data-aos="fade-down" data-aos-delay="100">
            <ol class="flex items-center justify-center gap-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-white/70 hover:text-[#D4AF37] transition-colors">Home</a></li>
                <li class="text-white/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </li>
                <li class="text-[#D4AF37] font-medium">Contact</li>
            </ol>
        </nav>
        <h1 class="font-playfair text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4" data-aos="fade-up" data-aos-delay="200">
            Contact <span class="text-[#D4AF37]">Us</span>
        </h1>
        <p class="text-white/80 text-lg max-w-xl mx-auto" data-aos="fade-up" data-aos-delay="300">
            Have a question or ready to plan your stay? We'd love to hear from you.
        </p>
    </div>
</section>

{{-- Contact Info & Form Section --}}
<section class="py-16 lg:py-24 bg-[#F8F5F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">

            {{-- Left: Contact Information --}}
            <div data-aos="fade-right" data-aos-delay="100">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-[#0F766E]/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-playfair text-2xl font-bold text-[#1F2937]">Get in Touch</h2>
                        <p class="text-gray-500 text-sm">We're here to help 24/7</p>
                    </div>
                </div>

                <div class="space-y-6">
                    {{-- Address --}}
                    <div class="flex items-start gap-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-xl bg-[#0F766E]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#1F2937] mb-1">Our Address</h4>
                            <p class="text-gray-500 text-sm leading-relaxed">123 Heritage Road, Sigiriya,<br>Sri Lanka 21120</p>
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div class="flex items-start gap-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-xl bg-[#0F766E]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#1F2937] mb-1">Phone</h4>
                            <a href="tel:+94771234567" class="text-gray-500 text-sm hover:text-[#0F766E] transition-colors">+94 77 123 4567</a>
                        </div>
                    </div>

                    {{-- WhatsApp --}}
                    <div class="flex items-start gap-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-xl bg-[#25D366]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#1F2937] mb-1">WhatsApp</h4>
                            <a href="https://wa.me/94771234567" target="_blank" rel="noopener noreferrer" class="text-gray-500 text-sm hover:text-[#25D366] transition-colors">+94 77 123 4567</a>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start gap-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-xl bg-[#0F766E]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#1F2937] mb-1">Email</h4>
                            <a href="mailto:info@earlsplace.com" class="text-gray-500 text-sm hover:text-[#0F766E] transition-colors">info@earlsplace.com</a>
                        </div>
                    </div>

                    {{-- Business Hours --}}
                    <div class="flex items-start gap-4 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="w-12 h-12 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#1F2937] mb-1">Business Hours</h4>
                            <div class="text-gray-500 text-sm space-y-1">
                                <p>Front Desk: <span class="text-[#1F2937] font-medium">Mon–Sun 24/7</span></p>
                                <p>Restaurant: <span class="text-[#1F2937] font-medium">6:00 AM – 10:00 PM</span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Social Media --}}
                    <div class="pt-4">
                        <h4 class="font-semibold text-[#1F2937] mb-4">Follow Us</h4>
                        <div class="flex items-center gap-3">
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-xl bg-[#1877F2]/10 flex items-center justify-center text-[#1877F2] hover:bg-[#1877F2] hover:text-white transition-all duration-300" aria-label="Facebook">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-xl bg-[#E4405F]/10 flex items-center justify-center text-[#E4405F] hover:bg-[#E4405F] hover:text-white transition-all duration-300" aria-label="Instagram">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            </a>
                            <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-xl bg-[#1DA1F2]/10 flex items-center justify-center text-[#1DA1F2] hover:bg-[#1DA1F2] hover:text-white transition-all duration-300" aria-label="Twitter">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Contact Form --}}
            <div data-aos="fade-left" data-aos-delay="200">
                <div class="bg-white rounded-2xl shadow-lg shadow-black/5 p-6 sm:p-8 lg:p-10 border border-gray-100">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-12 h-12 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-playfair text-2xl font-bold text-[#1F2937]">Send a Message</h2>
                            <p class="text-gray-500 text-sm">We'll get back to you within 24 hours</p>
                        </div>
                    </div>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf
                        {{-- Name --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-[#1F2937] mb-2">Your Name <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    placeholder="Enter your full name"
                                    required
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                >
                            </div>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-[#1F2937] mb-2">Email Address <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="you@example.com"
                                    required
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                >
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-[#1F2937] mb-2">Phone Number</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    placeholder="+94 77 123 4567"
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                >
                            </div>
                        </div>

                        {{-- Subject --}}
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-[#1F2937] mb-2">Subject <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <select
                                    id="subject"
                                    name="subject"
                                    required
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300 appearance-none"
                                >
                                    <option value="">Select a subject</option>
                                    <option value="booking">Booking Inquiry</option>
                                    <option value="reservation">Reservation Change</option>
                                    <option value="cancellation">Cancellation</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="events">Events & Weddings</option>
                                    <option value="partnership">Business Partnership</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        {{-- Message --}}
                        <div>
                            <label for="message" class="block text-sm font-semibold text-[#1F2937] mb-2">Message <span class="text-red-500">*</span></label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                placeholder="Write your message here..."
                                required
                                class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300 resize-none"
                            ></textarea>
                        </div>

                        {{-- Submit Button --}}
                        <button
                            type="submit"
                            class="w-full py-4 rounded-xl font-bold text-white text-base transition-all duration-300 hover:shadow-xl hover:shadow-[#D4AF37]/30 hover:scale-[1.02] active:scale-[0.98]"
                            style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);"
                        >
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                Send Message
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Google Map Section --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 bg-[#0F766E]/10 text-[#0F766E] text-sm font-semibold rounded-full mb-4">Location</span>
            <h2 class="font-playfair text-3xl sm:text-4xl font-bold text-[#1F2937] mb-4">Find Us on the Map</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Located in the cultural heart of Sigiriya, just minutes from the iconic Sigiriya Rock Fortress.</p>
        </div>
        <div class="relative rounded-2xl overflow-hidden shadow-xl shadow-black/10 border border-gray-200" data-aos="fade-up" data-aos-delay="100">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63371.41538638768!2d80.7887!3d7.9572!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3aeca5ea27b4c4d1%3A0x2c5e2e6e7e3c5e2e!2sSigiriya%2C%20Sri%20Lanka!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Earl's Place Tourist Resort Location"
                class="w-full h-[350px] sm:h-[450px]"
            ></iframe>
            {{-- Map Overlay Card --}}
            <div class="absolute bottom-4 left-4 right-4 sm:left-6 sm:right-auto sm:max-w-sm bg-white/95 backdrop-blur-md rounded-xl p-5 shadow-lg border border-white/20">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-[#0F766E]/10 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-playfair font-bold text-[#1F2937]">Earl's Place</h4>
                        <p class="text-gray-500 text-xs mt-0.5">123 Heritage Road, Sigiriya</p>
                        <a
                            href="https://maps.google.com/?q=Sigiriya+ Sri+Lanka"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 mt-2 text-[#0F766E] text-xs font-semibold hover:underline"
                        >
                            Get Directions
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ Section --}}
<section class="py-16 lg:py-24 bg-[#F8F5F0]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 bg-[#0F766E]/10 text-[#0F766E] text-sm font-semibold rounded-full mb-4">FAQ</span>
            <h2 class="font-playfair text-3xl sm:text-4xl font-bold text-[#1F2937] mb-4">General Questions</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Common questions about Earl's Place and our services.</p>
        </div>

        <div class="space-y-4" data-aos="fade-up" data-aos-delay="100" x-data="{ openFaq: null }">
            {{-- FAQ 1 --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                <button
                    @click="openFaq = openFaq === 1 ? null : 1"
                    class="w-full flex items-center justify-between p-6 text-left"
                >
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">Where is Earl's Place located?</span>
                    </div>
                    <svg
                        class="w-5 h-5 text-gray-400 shrink-0 transition-transform duration-300"
                        :class="openFaq === 1 ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div
                    x-show="openFaq === 1"
                    x-collapse
                    class="px-6 pb-6"
                >
                    <p class="text-gray-500 text-sm leading-relaxed pl-13">
                        Earl's Place Tourist Resort is located at <strong class="text-[#1F2937]">123 Heritage Road, Sigiriya, Sri Lanka 21120</strong>. We are nestled in the cultural triangle of Sri Lanka, surrounded by lush greenery and ancient historical sites.
                    </p>
                </div>
            </div>

            {{-- FAQ 2 --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                <button
                    @click="openFaq = openFaq === 2 ? null : 2"
                    class="w-full flex items-center justify-between p-6 text-left"
                >
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">How far is the resort from Sigiriya Rock?</span>
                    </div>
                    <svg
                        class="w-5 h-5 text-gray-400 shrink-0 transition-transform duration-300"
                        :class="openFaq === 2 ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div
                    x-show="openFaq === 2"
                    x-collapse
                    class="px-6 pb-6"
                >
                    <p class="text-gray-500 text-sm leading-relaxed pl-13">
                        Earl's Place is approximately <strong class="text-[#1F2937]">5 km (about 10 minutes by car)</strong> from the iconic Sigiriya Rock Fortress. We can arrange transportation for you, or you can take a scenic tuk-tuk ride through the countryside.
                    </p>
                </div>
            </div>

            {{-- FAQ 3 --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                <button
                    @click="openFaq = openFaq === 3 ? null : 3"
                    class="w-full flex items-center justify-between p-6 text-left"
                >
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">Do you arrange airport transfers?</span>
                    </div>
                    <svg
                        class="w-5 h-5 text-gray-400 shrink-0 transition-transform duration-300"
                        :class="openFaq === 3 ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div
                    x-show="openFaq === 3"
                    x-collapse
                    class="px-6 pb-6"
                >
                    <p class="text-gray-500 text-sm leading-relaxed pl-13">
                        Yes! We offer <strong class="text-[#1F2937]">private airport transfers</strong> from Bandaranaike International Airport (CMB) and domestic airports. Our air-conditioned vehicles will pick you up and drop you off comfortably. Please contact us in advance to arrange your transfer.
                    </p>
                </div>
            </div>

            {{-- FAQ 4 --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                <button
                    @click="openFaq = openFaq === 4 ? null : 4"
                    class="w-full flex items-center justify-between p-6 text-left"
                >
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0A1.5 1.5 0 003 15.546M3 6a2 2 0 012-2h4l2 3h2l2-3h4a2 2 0 012 2v1H3V6z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">Is breakfast included in the room rate?</span>
                    </div>
                    <svg
                        class="w-5 h-5 text-gray-400 shrink-0 transition-transform duration-300"
                        :class="openFaq === 4 ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div
                    x-show="openFaq === 4"
                    x-collapse
                    class="px-6 pb-6"
                >
                    <p class="text-gray-500 text-sm leading-relaxed pl-13">
                        Yes, a <strong class="text-[#1F2937]">complimentary breakfast</strong> is included with all room bookings. Enjoy a freshly prepared buffet spread featuring local Sri Lankan delicacies, tropical fruits, and international favorites at our on-site restaurant.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

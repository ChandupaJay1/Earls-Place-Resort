@extends('layouts.main')

@php
    $currentPage = 'booking';
@endphp

@section('title', 'Book Your Stay | Earl\'s Place Tourist Resort')
@section('description', 'Reserve your luxury room at Earl\'s Place Tourist Resort in Sigiriya, Sri Lanka. Choose from Deluxe Rooms, Family Suites, Premium Villas, and Honeymoon Suites.')

@section('content')

{{-- Hero Banner --}}
<section class="relative min-h-[45vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img
            src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80"
            alt="Luxury Resort Room"
            class="w-full h-full object-cover"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-[#1F2937]/90 via-[#0F766E]/70 to-[#1F2937]/80"></div>
    </div>
    <div class="relative z-10 text-center px-4">
        {{-- Breadcrumb --}}
        <nav class="mb-6" data-aos="fade-down" data-aos-delay="100">
            <ol class="flex items-center justify-center gap-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-white/70 hover:text-[#D4AF37] transition-colors">Home</a></li>
                <li class="text-white/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </li>
                <li class="text-[#D4AF37] font-medium">Booking</li>
            </ol>
        </nav>
        <h1 class="font-playfair text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4" data-aos="fade-up" data-aos-delay="200">
            Book Your <span class="text-[#D4AF37]">Stay</span>
        </h1>
        <p class="text-white/80 text-lg max-w-xl mx-auto" data-aos="fade-up" data-aos-delay="300">
            Secure your perfect escape in the heart of Sigiriya. Luxury awaits.
        </p>
    </div>
</section>

{{-- Booking Form Section --}}
<section class="py-16 lg:py-24 bg-[#F8F5F0]" x-data="bookingForm()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">

            {{-- Left: Booking Form --}}
            <div class="lg:col-span-2" data-aos="fade-right" data-aos-delay="100">
                <div class="bg-white rounded-2xl shadow-lg shadow-black/5 p-6 sm:p-8 lg:p-10 border border-gray-100">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-12 h-12 rounded-xl bg-[#0F766E]/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-playfair text-2xl font-bold text-[#1F2937]">Reservation Details</h2>
                            <p class="text-gray-500 text-sm">Fill in your details to reserve your stay</p>
                        </div>
                    </div>

                    <form action="{{ route('booking.store') }}" method="POST" class="space-y-6">
                        @csrf
                        {{-- Guest Name --}}
                        <div>
                            <label for="guest_name" class="block text-sm font-semibold text-[#1F2937] mb-2">Guest Name <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input
                                    type="text"
                                    id="guest_name"
                                    name="guest_name"
                                    placeholder="Enter full name"
                                    required
                                    x-model="form.guestName"
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                >
                            </div>
                        </div>

                        {{-- Email & Phone --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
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
                                        x-model="form.email"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                    >
                                </div>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-[#1F2937] mb-2">Phone Number <span class="text-red-500">*</span></label>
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
                                        required
                                        x-model="form.phone"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- Check-in & Check-out --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="check_in" class="block text-sm font-semibold text-[#1F2937] mb-2">Check-in Date <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <input
                                        type="date"
                                        id="check_in"
                                        name="check_in"
                                        required
                                        x-model="form.checkIn"
                                        :min="today"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                    >
                                </div>
                            </div>
                            <div>
                                <label for="check_out" class="block text-sm font-semibold text-[#1F2937] mb-2">Check-out Date <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <input
                                        type="date"
                                        id="check_out"
                                        name="check_out"
                                        required
                                        x-model="form.checkOut"
                                        :min="form.checkIn || today"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- Adults & Children --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="adults" class="block text-sm font-semibold text-[#1F2937] mb-2">Adults</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <select
                                        id="adults"
                                        name="adults"
                                        x-model="form.adults"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300 appearance-none"
                                    >
                                        @for($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Adult' : 'Adults' }}</option>
                                        @endfor
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="children" class="block text-sm font-semibold text-[#1F2937] mb-2">Children</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <select
                                        id="children"
                                        name="children"
                                        x-model="form.children"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300 appearance-none"
                                    >
                                        @for($i = 0; $i <= 6; $i++)
                                            <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Child' : 'Children' }}</option>
                                        @endfor
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Room Type --}}
                        <div>
                            <label for="room_type" class="block text-sm font-semibold text-[#1F2937] mb-2">Room Type <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <select
                                    id="room_type"
                                    name="room_type"
                                    required
                                    x-model="form.roomType"
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300 appearance-none"
                                >
                                    <option value="">Select a room type</option>
                                    <option value="deluxe">Deluxe Room — $120/night</option>
                                    <option value="family">Family Suite — $180/night</option>
                                    <option value="premium">Premium Villa — $250/night</option>
                                    <option value="honeymoon">Honeymoon Suite — $300/night</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        {{-- Special Requests --}}
                        <div>
                            <label for="special_requests" class="block text-sm font-semibold text-[#1F2937] mb-2">Special Requests</label>
                            <textarea
                                id="special_requests"
                                name="special_requests"
                                rows="4"
                                placeholder="Any dietary requirements, accessibility needs, or special occasions?"
                                x-model="form.specialRequests"
                                class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-[#1F2937] placeholder-gray-400 text-sm focus:outline-none focus:border-[#0F766E] focus:ring-2 focus:ring-[#0F766E]/20 transition-all duration-300 resize-none"
                            ></textarea>
                        </div>

                        {{-- Submit Button (Mobile only — desktop uses sticky sidebar) --}}
                        <button
                            type="submit"
                            class="lg:hidden w-full py-4 rounded-xl font-bold text-white text-base transition-all duration-300 hover:shadow-xl hover:shadow-[#D4AF37]/30 hover:scale-[1.02] active:scale-[0.98]"
                            style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);"
                        >
                            Confirm Booking
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right: Price Summary Card (Sticky on desktop) --}}
            <div class="lg:col-span-1" data-aos="fade-left" data-aos-delay="200">
                <div class="lg:sticky lg:top-24">
                    <div class="bg-white rounded-2xl shadow-lg shadow-black/5 border border-gray-100 overflow-hidden">
                        {{-- Card Header --}}
                        <div class="p-6 bg-gradient-to-r from-[#0F766E] to-[#0d6b5f]">
                            <h3 class="font-playfair text-xl font-bold text-white">Price Summary</h3>
                            <p class="text-white/70 text-sm mt-1">Review your booking details</p>
                        </div>

                        <div class="p-6 space-y-5">
                            {{-- Room Type --}}
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Room Type</span>
                                <span class="text-[#1F2937] font-semibold text-sm" x-text="roomName">—</span>
                            </div>

                            {{-- Check-in --}}
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Check-in</span>
                                <span class="text-[#1F2937] font-semibold text-sm" x-text="form.checkIn || '—'">—</span>
                            </div>

                            {{-- Check-out --}}
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Check-out</span>
                                <span class="text-[#1F2937] font-semibold text-sm" x-text="form.checkOut || '—'">—</span>
                            </div>

                            {{-- Nights --}}
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Number of Nights</span>
                                <span class="text-[#1F2937] font-semibold text-sm" x-text="nights > 0 ? nights : '—'">—</span>
                            </div>

                            {{-- Price per night --}}
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Price per Night</span>
                                <span class="text-[#1F2937] font-semibold text-sm" x-text="pricePerNight > 0 ? '$' + pricePerNight : '—'">—</span>
                            </div>

                            {{-- Subtotal --}}
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Subtotal</span>
                                <span class="text-[#1F2937] font-semibold text-sm" x-text="subtotal > 0 ? '$' + subtotal.toFixed(2) : '—'">—</span>
                            </div>

                            {{-- Taxes --}}
                            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Taxes & Fees (10%)</span>
                                <span class="text-[#1F2937] font-semibold text-sm" x-text="taxes > 0 ? '$' + taxes.toFixed(2) : '—'">—</span>
                            </div>

                            {{-- Total --}}
                            <div class="flex items-center justify-between pt-2">
                                <span class="text-[#1F2937] font-bold text-lg">Total</span>
                                <span class="text-[#0F766E] font-bold text-2xl font-playfair" x-text="total > 0 ? '$' + total.toFixed(2) : '—'">—</span>
                            </div>

                            {{-- Confirm Button --}}
                            <button
                                type="submit"
                                form="booking-form"
                                class="w-full py-4 rounded-xl font-bold text-white text-base transition-all duration-300 hover:shadow-xl hover:shadow-[#D4AF37]/30 hover:scale-[1.02] active:scale-[0.98] mt-2"
                                style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 50%, #D4AF37 100%);"
                                @click="$el.closest('form') && $el.closest('form').submit()"
                            >
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Confirm Booking
                                </span>
                            </button>

                            <p class="text-center text-gray-400 text-xs mt-3">
                                Free cancellation up to 48 hours before check-in
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Availability Calendar --}}
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 bg-[#0F766E]/10 text-[#0F766E] text-sm font-semibold rounded-full mb-4">Availability</span>
            <h2 class="font-playfair text-3xl sm:text-4xl font-bold text-[#1F2937] mb-4">Check Availability</h2>
            <p class="text-gray-500 max-w-xl mx-auto">View room availability for the current month. Green dates are available, red dates are fully booked.</p>
        </div>

        <div class="max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100" x-data="calendar()">
            <div class="bg-[#F8F5F0] rounded-2xl p-6 sm:p-8 border border-gray-100">
                {{-- Calendar Header --}}
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-playfair text-xl font-bold text-[#1F2937]" x-text="monthName + ' ' + year"></h3>
                    <div class="flex items-center gap-3">
                        <button @click="prevMonth()" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-[#0F766E] hover:text-white hover:border-[#0F766E] transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button @click="nextMonth()" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-[#0F766E] hover:text-white hover:border-[#0F766E] transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Weekday Headers --}}
                <div class="grid grid-cols-7 gap-1 mb-2">
                    <template x-for="day in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']" :key="day">
                        <div class="text-center text-xs font-semibold text-gray-400 py-2" x-text="day"></div>
                    </template>
                </div>

                {{-- Calendar Days --}}
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="blank in firstDayOfMonth" :key="'blank-'+blank">
                        <div></div>
                    </template>
                    <template x-for="day in daysInMonth" :key="day">
                        <div
                            class="aspect-square flex items-center justify-center rounded-xl text-sm font-medium transition-all duration-200 cursor-default"
                            :class="getDayClass(day)"
                            x-text="day"
                        ></div>
                    </template>
                </div>

                {{-- Legend --}}
                <div class="flex items-center justify-center gap-6 mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-[#0F766E]"></span>
                        <span class="text-xs text-gray-500">Available</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-red-400"></span>
                        <span class="text-xs text-gray-500">Fully Booked</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-[#D4AF37]"></span>
                        <span class="text-xs text-gray-500">Today</span>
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
            <h2 class="font-playfair text-3xl sm:text-4xl font-bold text-[#1F2937] mb-4">Booking Questions</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Everything you need to know about making a reservation.</p>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">What is the check-in/check-out time?</span>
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
                        Check-in is available from <strong class="text-[#1F2937]">2:00 PM</strong> onwards, and check-out is until <strong class="text-[#1F2937]">12:00 PM (noon)</strong>. Early check-in and late check-out may be arranged upon request, subject to availability. Please contact our front desk for assistance.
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">Can I cancel my booking?</span>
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
                        Yes, we offer free cancellation up to <strong class="text-[#1F2937]">48 hours</strong> before your scheduled check-in date. Cancellations made within 48 hours will incur a charge equivalent to one night's stay. No-shows will be charged the full reservation amount.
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">Do you offer group discounts?</span>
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
                        Absolutely! We offer special rates for groups of <strong class="text-[#1F2937]">5 or more rooms</strong>. Whether you're planning a family reunion, corporate retreat, or wedding party, contact us directly at <a href="mailto:info@earlsplace.com" class="text-[#0F766E] hover:underline">info@earlsplace.com</a> for a custom group quote.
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-[#1F2937]">What payment methods do you accept?</span>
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
                        We accept all major <strong class="text-[#1F2937]">credit and debit cards</strong> (Visa, MasterCard, American Express), <strong class="text-[#1F2937]">bank transfers</strong>, and <strong class="text-[#1F2937]">PayPal</strong>. On-site payments can also be made via cash in Sri Lankan Rupees (LKR) or US Dollars (USD).
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function bookingForm() {
        const today = new Date().toISOString().split('T')[0];

        return {
            today: today,
            form: {
                guestName: '',
                email: '',
                phone: '',
                checkIn: '',
                checkOut: '',
                adults: '2',
                children: '0',
                roomType: '',
                specialRequests: '',
            },
            roomPrices: {
                '': 0,
                'deluxe': 120,
                'family': 180,
                'premium': 250,
                'honeymoon': 300,
            },
            roomNames: {
                '': '—',
                'deluxe': 'Deluxe Room',
                'family': 'Family Suite',
                'premium': 'Premium Villa',
                'honeymoon': 'Honeymoon Suite',
            },
            get roomName() {
                return this.roomNames[this.form.roomType] || '—';
            },
            get pricePerNight() {
                return this.roomPrices[this.form.roomType] || 0;
            },
            get nights() {
                if (!this.form.checkIn || !this.form.checkOut) return 0;
                const diff = new Date(this.form.checkOut) - new Date(this.form.checkIn);
                return Math.max(0, Math.ceil(diff / (1000 * 60 * 60 * 24)));
            },
            get subtotal() {
                return this.nights * this.pricePerNight;
            },
            get taxes() {
                return this.subtotal * 0.10;
            },
            get total() {
                return this.subtotal + this.taxes;
            },
        };
    }

    function calendar() {
        const now = new Date();
        const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];

        return {
            month: now.getMonth(),
            year: now.getFullYear(),
            unavailableDays: [3, 7, 12, 15, 21, 25, 28],
            get monthName() {
                return months[this.month];
            },
            get daysInMonth() {
                return new Date(this.year, this.month + 1, 0).getDate();
            },
            get firstDayOfMonth() {
                return new Date(this.year, this.month, 1).getDay();
            },
            getDayClass(day) {
                const today = new Date();
                const isToday = day === today.getDate() && this.month === today.getMonth() && this.year === today.getFullYear();
                const isUnavailable = this.unavailableDays.includes(day);
                const isPast = new Date(this.year, this.month, day) < new Date(today.getFullYear(), today.getMonth(), today.getDate());

                if (isToday) return 'bg-[#D4AF37] text-white shadow-md';
                if (isPast) return 'text-gray-300 bg-gray-50';
                if (isUnavailable) return 'text-red-400 bg-red-50 line-through';
                return 'text-[#0F766E] bg-[#0F766E]/5 hover:bg-[#0F766E]/15 cursor-pointer';
            },
            prevMonth() {
                if (this.month === 0) {
                    this.month = 11;
                    this.year--;
                } else {
                    this.month--;
                }
            },
            nextMonth() {
                if (this.month === 11) {
                    this.month = 0;
                    this.year++;
                } else {
                    this.month++;
                }
            },
        };
    }
</script>
@endpush

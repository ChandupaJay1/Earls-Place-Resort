<footer class="relative bg-[#1F2937] dark:bg-gray-950 text-white overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-[#1F2937] dark:from-gray-950 via-[#1a2332] dark:via-gray-900 to-[#0F766E]/10 opacity-80"></div>

    <div class="relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">

                {{-- Column 1: Logo & Social --}}
                <div class="space-y-5">
                    <a href="{{ url('/') }}" class="inline-block">
                        <span class="text-2xl font-serif font-bold tracking-wide">
                            <span class="text-[#D4AF37]">Earl's</span>
                            <span class="text-white"> Place</span>
                        </span>
                        <span class="block text-[10px] uppercase tracking-[0.3em] text-gray-400 mt-0.5">Tourist Resort</span>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        An exclusive luxury retreat nestled in the heart of Sigiriya, Sri Lanka. Experience world-class hospitality surrounded by ancient wonder.
                    </p>
                    <div class="flex items-center gap-3">
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300" aria-label="Facebook">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300" aria-label="Instagram">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300" aria-label="Twitter">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="https://tripadvisor.com" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#D4AF37] transition-colors duration-300" aria-label="TripAdvisor">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.006 4.295c-2.67 0-5.338.784-7.647 2.354a.626.626 0 00.015 1.082c.26.136.557.114.794-.03A9.466 9.466 0 0112.006 5.9c2.295 0 4.455.725 6.382 2.1a.97.97 0 001.258-.158.626.626 0 00-.015-1.082A13.708 13.708 0 0012.006 4.295zM7.66 10.053a1.69 1.69 0 110 3.38 1.69 1.69 0 010-3.38zm3.682 0a1.69 1.69 0 110 3.38 1.69 1.69 0 010-3.38zm3.322 0a1.69 1.69 0 110 3.38 1.69 1.69 0 010-3.38zM1.92 14.672c-.27.14-.46.42-.46.73 0 .47.38.85.85.85.13 0 .26-.03.37-.09 4.14-2.17 9.26-2.17 13.4 0 .26.14.57.14.83 0 2.89-1.57 6.36-1.57 9.24 0 .11.06.24.09.37.09.47 0 .85-.38.85-.85 0-.31-.19-.59-.46-.73-3.4-1.78-7.47-1.78-10.87 0-3.4 1.78-7.47 1.78-10.87 0zm.72 3.05c-.27.14-.46.42-.46.73 0 .47.38.85.85.85.13 0 .26-.03.37-.09 4.14-2.17 9.26-2.17 13.4 0 .26.14.57.14.83 0 2.89-1.57 6.36-1.57 9.24 0 .11.06.24.09.37.09.47 0 .85-.38.85-.85 0-.31-.19-.59-.46-.73-3.4-1.78-7.47-1.78-10.87 0-3.4 1.78-7.47 1.78-10.87 0z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Column 2: Quick Links --}}
                <div>
                    <h3 class="text-[#D4AF37] font-serif text-lg font-semibold mb-5">Quick Links</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ url('/') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]/40"></span>Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/about') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]/40"></span>About
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/services') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]/40"></span>Services
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/booking') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]/40"></span>Booking
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/contact') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]/40"></span>Contact
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Column 3: Services --}}
                <div>
                    <h3 class="text-[#D4AF37] font-serif text-lg font-semibold mb-5">Our Services</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ url('/services#rooms') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E]/60"></span>Luxury Rooms
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/services#restaurant') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E]/60"></span>Restaurant
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/services#pool') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E]/60"></span>Swimming Pool
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/services#tours') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E]/60"></span>Tour Packages
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/services#transfer') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors duration-300 text-sm flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E]/60"></span>Airport Transfer
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Column 4: Contact Info --}}
                <div>
                    <h3 class="text-[#D4AF37] font-serif text-lg font-semibold mb-5">Contact Info</h3>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Lakmini, Sigiriya,<br>Sri Lanka 21120</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+94771234567" class="hover:text-[#D4AF37] transition-colors duration-300">+94 77 123 4567</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <a href="https://wa.me/94771234567" target="_blank" rel="noopener noreferrer" class="hover:text-[#D4AF37] transition-colors duration-300">WhatsApp</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:info@earlsplace.com" class="hover:text-[#D4AF37] transition-colors duration-300">info@earlsplace.com</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#0F766E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Open Daily: 6:00 AM - 10:00 PM</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Newsletter --}}
            <div class="mt-14 border-t border-white/10 pt-10">
                <div class="max-w-xl mx-auto text-center">
                    <h4 class="text-[#D4AF37] font-serif text-lg font-semibold mb-2">Stay Updated</h4>
                    <p class="text-gray-400 text-sm mb-5">Subscribe to receive exclusive offers, travel tips, and updates from Earl's Place.</p>
                    <form action="#" method="POST" class="flex gap-2">
                        @csrf
                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email address"
                            required
                            class="flex-1 px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-gray-500 text-sm focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37]/50 transition-all duration-300"
                        >
                        <button
                            type="submit"
                            class="px-6 py-3 bg-[#D4AF37] hover:bg-[#c9a227] text-[#1F2937] font-semibold text-sm rounded-lg transition-all duration-300 hover:shadow-lg hover:shadow-[#D4AF37]/20 shrink-0"
                        >
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-gray-500 text-xs text-center md:text-left">
                        &copy; {{ date('Y') }} Earl's Place Tourist Resort. All rights reserved.
                    </div>
                    <div class="text-gray-500 text-xs text-center">
                        Designed by <a href="#" class="text-[#0F766E] hover:text-[#D4AF37] transition-colors duration-300">Earl's Place Team</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2 text-gray-500 text-xs">
                            <svg class="w-8 h-5" viewBox="0 0 36 24" fill="currentColor"><rect width="36" height="24" rx="3" fill="#1A1F71"/><text x="18" y="15" text-anchor="middle" fill="#FFFFFF" font-size="7" font-weight="bold" font-family="Arial">VISA</text></svg>
                            <svg class="w-8 h-5" viewBox="0 0 36 24" fill="currentColor"><rect width="36" height="24" rx="3" fill="#252525"/><circle cx="14" cy="12" r="7" fill="#EB001B" opacity="0.9"/><circle cx="22" cy="12" r="7" fill="#F79E1B" opacity="0.9"/></svg>
                            <svg class="w-8 h-5" viewBox="0 0 36 24" fill="currentColor"><rect width="36" height="24" rx="3" fill="#000000"/><text x="18" y="15" text-anchor="middle" fill="#FFFFFF" font-size="6" font-weight="bold" font-family="Arial">AMEX</text></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

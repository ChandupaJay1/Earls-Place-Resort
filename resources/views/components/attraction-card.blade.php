@props([
    'image',
    'name',
    'distance',
    'travelTime',
    'description',
])

<div
    {{ $attributes->merge(['class' => 'group relative h-96 rounded-3xl overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-500']) }}
    data-aos="slide-up"
    data-aos-duration="800"
>
    {{-- Background Image --}}
    <img
        src="{{ $image }}"
        alt="{{ $name }}"
        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
    />

    {{-- Gradient Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937] via-[#1F2937]/40 to-transparent opacity-90 group-hover:opacity-95 transition-opacity duration-500"></div>

    {{-- Content --}}
    <div class="absolute inset-0 flex flex-col justify-end p-8">
        {{-- Distance Badge --}}
        <div class="flex items-center gap-3 mb-3">
            <span class="inline-flex items-center gap-1.5 bg-[#0F766E]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                {{ $distance }}
            </span>

            <span class="inline-flex items-center gap-1.5 bg-[#D4AF37]/90 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $travelTime }}
            </span>
        </div>

        {{-- Name --}}
        <h3 class="font-playfair text-3xl font-bold text-white mb-2 group-hover:text-[#D4AF37] transition-colors duration-300">
            {{ $name }}
        </h3>

        {{-- Description --}}
        <p class="text-gray-300 text-sm leading-relaxed mb-5 max-w-lg line-clamp-2">
            {{ $description }}
        </p>

        {{-- Explore Button --}}
        <div>
            <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-xl border border-white/20 group-hover:bg-[#D4AF37] group-hover:border-[#D4AF37] transition-all duration-500">
                Explore
                <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </span>
        </div>
    </div>
</div>

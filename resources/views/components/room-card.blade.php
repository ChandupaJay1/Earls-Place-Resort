@props([
    'image',
    'name',
    'price',
    'facilities' => [],
    'slug',
])

<div
    {{ $attributes->merge(['class' => 'group relative bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2']) }}
    data-aos="zoom-in"
    data-aos-duration="700"
>
    {{-- Image --}}
    <div class="relative h-64 overflow-hidden">
        <img
            src="{{ $image }}"
            alt="{{ $name }}"
            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-[#1F2937]/60 via-transparent to-transparent"></div>

        {{-- Price Badge --}}
        <div class="absolute top-4 right-4 bg-[#D4AF37] text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">
            ${{ number_format($price) }}
            <span class="text-xs font-normal opacity-80">/night</span>
        </div>
    </div>

    {{-- Content --}}
    <div class="p-6">
        <h3 class="font-playfair text-2xl font-bold text-[#1F2937] mb-3 group-hover:text-[#0F766E] transition-colors duration-300">
            {{ $name }}
        </h3>

        {{-- Facilities --}}
        @if(count($facilities) > 0)
            <div class="flex flex-wrap gap-2 mb-5">
                @foreach($facilities as $facility)
                    <span class="inline-flex items-center gap-1.5 bg-[#F8F5F0] text-[#1F2937] text-xs font-medium px-3 py-1.5 rounded-full border border-[#D4AF37]/20">
                        <svg class="w-3.5 h-3.5 text-[#0F766E]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        {{ $facility }}
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Book Now Button --}}
        <a
            href="{{ route('rooms.show', $slug) }}"
            class="block w-full text-center py-3 px-6 rounded-xl font-semibold text-white bg-gradient-to-r from-[#D4AF37] via-[#C5A028] to-[#D4AF37] bg-[length:200%_100%] hover:bg-right transition-all duration-500 shadow-md hover:shadow-xl"
        >
            Book Now
        </a>
    </div>
</div>

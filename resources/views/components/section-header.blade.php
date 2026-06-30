@props([
    'title',
    'subtitle' => null,
    'center' => true,
])

<div
    {{ $attributes->merge(['class' => 'mb-12' . ($center ? ' text-center' : '')]) }}
    data-aos="fade-up"
    data-aos-duration="800"
>
    <h2 class="font-playfair text-4xl md:text-5xl font-bold text-[#1F2937] mb-4">
        {{ $title }}
    </h2>

    <div class="flex items-center {{ $center ? 'justify-center' : '' }} gap-3 mb-5">
        <span class="block w-12 h-[3px] bg-[#D4AF37] rounded-full"></span>
        <span class="block w-20 h-[3px] bg-gradient-to-r from-[#D4AF37] to-[#F8F5F0] rounded-full"></span>
        <span class="block w-12 h-[3px] bg-[#D4AF37] rounded-full"></span>
    </div>

    @if($subtitle)
        <p class="text-gray-500 text-lg max-w-2xl {{ $center ? 'mx-auto' : '' }} leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>

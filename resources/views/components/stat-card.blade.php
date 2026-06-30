@props([
    'icon',
    'value',
    'label',
])

<div
    {{ $attributes->merge(['class' => 'group text-center p-6']) }}
    data-aos="fade-up"
    data-aos-duration="700"
>
    {{-- Icon --}}
    <div class="w-16 h-16 mx-auto mb-4 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20 group-hover:bg-[#D4AF37]/20 group-hover:border-[#D4AF37]/40 transition-all duration-500">
        <div class="text-white w-8 h-8">
            {!! $icon !!}
        </div>
    </div>

    {{-- Value --}}
    <div class="text-4xl md:text-5xl font-bold text-white mb-2 font-playfair">
        <span class="counter" data-target="{{ $value }}">0</span>
        @if(is_numeric($value))
            <span class="text-[#D4AF37]">+</span>
        @endif
    </div>

    {{-- Label --}}
    <p class="text-white/70 text-sm font-medium uppercase tracking-wider">
        {{ $label }}
    </p>
</div>

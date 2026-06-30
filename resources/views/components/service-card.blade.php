@props([
    'icon',
    'title',
    'description',
])

<div
    {{ $attributes->merge(['class' => 'group relative bg-white/60 dark:bg-gray-800/60 backdrop-blur-md rounded-2xl p-8 border border-white/40 dark:border-gray-700/40 hover:border-[#D4AF37]/50 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-1']) }}
    data-aos="fade-up"
    data-aos-duration="700"
>
    {{-- Glow Effect --}}
    <div class="absolute -inset-[1px] bg-gradient-to-br from-[#D4AF37]/20 via-transparent to-[#0F766E]/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>

    <div class="relative z-10">
        {{-- Icon --}}
        <div class="w-16 h-16 bg-gradient-to-br from-[#0F766E] to-[#0D6358] rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
            <div class="text-white w-8 h-8">
                {!! $icon !!}
            </div>
        </div>

        {{-- Title --}}
        <h3 class="font-playfair text-xl font-bold text-[#1F2937] dark:text-gray-100 mb-3 group-hover:text-[#0F766E] dark:group-hover:text-emerald-400 transition-colors duration-300">
            {{ $title }}
        </h3>

        {{-- Description --}}
        <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-sm">
            {{ $description }}
        </p>
    </div>

    {{-- Corner Accent --}}
    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-[#D4AF37]/10 to-transparent rounded-bl-3xl rounded-tr-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
</div>

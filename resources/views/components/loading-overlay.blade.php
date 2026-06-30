<div
    id="loading-overlay"
    class="fixed inset-0 z-[9999] bg-[#1F2937] flex flex-col items-center justify-center transition-opacity duration-700"
>
    {{-- Logo / Brand --}}
    <div class="mb-8">
        <h1 class="font-playfair text-4xl md:text-5xl font-bold text-white tracking-tight">
            Earl's <span class="text-[#D4AF37]">Place</span>
        </h1>
        <p class="text-white/50 text-sm mt-2 tracking-widest uppercase">Tourist Resort</p>
    </div>

    {{-- Spinner --}}
    <div class="relative w-16 h-16">
        {{-- Outer Ring --}}
        <div class="absolute inset-0 border-4 border-white/10 rounded-full"></div>
        {{-- Spinning Ring --}}
        <div class="absolute inset-0 border-4 border-transparent border-t-[#D4AF37] border-r-[#0F766E] rounded-full animate-spin"></div>
        {{-- Center Dot --}}
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-2.5 h-2.5 bg-[#D4AF37] rounded-full animate-pulse"></div>
        </div>
    </div>

    {{-- Loading Text --}}
    <div class="mt-6 flex items-center gap-1">
        <span class="text-white/60 text-sm tracking-widest uppercase">Loading</span>
        <span class="flex gap-1 ml-1">
            <span class="w-1 h-1 bg-[#D4AF37] rounded-full animate-bounce" style="animation-delay: 0s;"></span>
            <span class="w-1 h-1 bg-[#D4AF37] rounded-full animate-bounce" style="animation-delay: 0.15s;"></span>
            <span class="w-1 h-1 bg-[#D4AF37] rounded-full animate-bounce" style="animation-delay: 0.3s;"></span>
        </span>
    </div>
</div>

<script>
    window.addEventListener('load', function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            setTimeout(function() {
                overlay.style.opacity = '0';
                setTimeout(function() {
                    overlay.style.display = 'none';
                }, 700);
            }, 500);
        }
    });
</script>

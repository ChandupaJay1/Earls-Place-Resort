<button
    id="back-to-top"
    type="button"
    class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full bg-[#0F766E] text-[#D4AF37] flex items-center justify-center shadow-lg hover:bg-[#0d6b5f] hover:shadow-xl hover:shadow-[#0F766E]/30 opacity-0 invisible transition-all duration-300 cursor-pointer"
    aria-label="Back to top"
>
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 15l7-7 7 7"/>
    </svg>
</button>

<script>
    (function () {
        var btn = document.getElementById('back-to-top');
        if (!btn) return;

        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                btn.classList.remove('opacity-0', 'invisible');
                btn.classList.add('opacity-100', 'visible');
            } else {
                btn.classList.remove('opacity-100', 'visible');
                btn.classList.add('opacity-0', 'invisible');
            }
        });

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    })();
</script>

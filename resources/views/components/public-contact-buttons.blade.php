<div class="hidden md:flex items-center gap-3">
    <a
        href="https://wa.me/5551985450905"
        target="_blank"
        rel="noopener noreferrer"
        class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold hover:shadow-lg hover:shadow-amber-500/50 transition-smooth"
    >
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20.52 3.48A11.86 11.86 0 0012.07 0C5.53 0 .2 5.33.2 11.87c0 2.09.54 4.13 1.58 5.94L0 24l6.36-1.67a11.82 11.82 0 005.71 1.46h.01c6.54 0 11.87-5.33 11.87-11.87 0-3.17-1.23-6.15-3.43-8.44z"/>
        </svg>

        <span>Contato via WhatsApp</span>
    </a>

    <a
        href="{{ route('contact.index') }}"
        class="inline-flex items-center gap-2 px-5 py-2.5 border border-amber-500 rounded-lg font-semibold text-amber-500 hover:bg-amber-500 hover:text-white hover:shadow-lg hover:shadow-amber-500/30 transition-smooth {{ request()->routeIs('contact.*') ? 'bg-amber-500 text-white' : '' }}"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>

        <span>Contato por E-mail</span>
    </a>
</div>
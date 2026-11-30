@unless (request()->routeIs('shop.checkout.*'))
    @php
        $whatsappPhone = '918106155111';
        $whatsappText = urlencode('Hello SOX N SOX, I would like to inquire about your bamboo socks.');
        $whatsappUrl = "https://wa.me/{$whatsappPhone}?text={$whatsappText}";
        $isAuthRoute = request()->routeIs('shop.customer.session.*', 'shop.customers.register.*', 'shop.customers.forgot_password.*');
    @endphp

    <div
        id="soxnsox-whatsapp-float"
        class="soxnsox-wa-float-wrap fixed right-3.5 sm:right-8 z-[89] flex items-center group transition-all duration-300 {{ $isAuthRoute ? 'max-md:hidden' : '' }}"
    >
        <!-- Tooltip (Desktop) -->
        <span
            class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#133b63] text-white text-xs font-semibold shadow-xl border border-white/20 opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-0 transition-all duration-300 pointer-events-none mr-3 whitespace-nowrap"
        >
            <span class="w-2 h-2 rounded-full bg-[#25D366] animate-pulse"></span>
            Chat with us
        </span>

        <!-- WhatsApp Floating Action Button -->
        <a
            href="{{ $whatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="soxnsox-wa-fab relative flex items-center justify-center w-11 h-11 sm:w-12 sm:h-12 rounded-full text-white shadow-2xl transition-all duration-300 hover:scale-110 active:scale-95 focus:outline-none focus:ring-4 focus:ring-[#25D366]/40 cursor-pointer"
            style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); border: 2px solid #ffffff;"
            aria-label="Chat with SOX N SOX on WhatsApp"
            title="Chat on WhatsApp (+91 81061 55111)"
        >
            <!-- WhatsApp Brand Icon -->
            <i class="fa-brands fa-whatsapp text-xl sm:text-2xl text-white relative z-10 transition-transform duration-300 group-hover:rotate-6"></i>
        </a>
    </div>
@endunless

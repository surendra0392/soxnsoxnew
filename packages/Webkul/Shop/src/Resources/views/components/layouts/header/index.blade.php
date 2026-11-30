@php
    $channel = core()->getCurrentChannel();
    $logoUrl = ($channel->logo && file_exists(public_path('storage/' . $channel->logo)))
        ? asset('storage/' . $channel->logo)
        : (file_exists(public_path('logo.png'))
            ? asset('logo.png')
            : ($channel->logo_url ?: null));
@endphp

{!! view_render_event('bagisto.shop.layout.header.before') !!}

<div class="relative z-50 max-lg:hidden">
    <x-shop::layouts.header.desktop.top />
</div>

<header role="banner" class="site-header sticky top-0 z-40 border-b border-soxnsox-border/80 bg-white/95 backdrop-blur-md shadow-soxnsox-subtle transition-all duration-300">
    <v-header-switcher>
        <!-- Desktop Header Shimmer -->
        <div class="flex flex-wrap max-lg:hidden">
            <div class="site-container flex min-h-[80px] xl:min-h-[92px] items-center justify-between gap-4 xl:gap-6">
                <!-- Left: Logo -->
                <div class="flex items-center shrink-0">
                    @if ($logoUrl)
                        <img
                            src="{{ $logoUrl }}"
                            alt="SOX N SOX - India's Premier Bamboo &amp; Diabetic Socks"
                            width="1024"
                            height="205"
                            fetchpriority="high"
                            decoding="sync"
                            class="h-8 xl:h-11 w-auto max-w-[155px] xl:max-w-[215px] object-contain"
                        />
                    @else
                        <div class="flex flex-col">
                            <span class="font-display text-2xl lg:text-3xl font-extrabold tracking-tight text-[#133b63]">
                                SOX<span class="text-[#f29a38]">N</span>SOX
                            </span>
                            <span class="text-[9px] tracking-[0.28em] uppercase text-[#2ca7a3] -mt-0.5 font-sans font-bold">
                                Bamboo Socks
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Center Navigation -->
                <div class="flex items-center gap-4 xl:gap-8">
                    <span class="w-16 h-4 rounded shimmer" role="presentation"></span>
                    <span class="w-16 h-4 rounded shimmer" role="presentation"></span>
                    <span class="w-24 h-4 rounded shimmer" role="presentation"></span>
                    <span class="w-20 h-4 rounded shimmer" role="presentation"></span>
                    <span class="w-20 h-4 rounded shimmer" role="presentation"></span>
                </div>

                <!-- Right Utility Icons -->
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-9 h-9 rounded-full shimmer" role="presentation"></span>
                    <span class="w-9 h-9 rounded-full shimmer" role="presentation"></span>
                    <span class="w-9 h-9 rounded-full shimmer" role="presentation"></span>
                    <span class="w-9 h-9 rounded-full shimmer" role="presentation"></span>
                </div>
            </div>
        </div>

        <!-- Mobile Header Shimmer -->
        <div class="flex flex-wrap gap-3 px-3 sm:px-4 md:px-8 py-3 sm:py-3.5 shadow-sm lg:hidden bg-white border-b border-slate-200">
            <div class="flex w-full items-center justify-between gap-2">
                <div class="flex items-center gap-x-1 sm:gap-x-2 min-w-0 flex-1">
                    <span class="shimmer block h-9 w-9 sm:h-10 sm:w-10 rounded-full shrink-0" role="presentation"></span>
                    @if ($logoUrl)
                        <img
                            src="{{ $logoUrl }}"
                            alt="SOX N SOX - India's Premier Bamboo &amp; Diabetic Socks"
                            width="1024"
                            height="205"
                            fetchpriority="high"
                            decoding="sync"
                            class="block h-[22px] min-[360px]:h-7 sm:h-9 w-auto max-w-full object-contain object-left"
                        />
                    @else
                        <span class="font-display text-2xl font-black text-[#133b63]">SOX<span class="text-[#f29a38]">N</span>SOX</span>
                    @endif
                </div>
                <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                    <span class="shimmer block h-9 w-9 sm:h-10 sm:w-10 rounded-full" role="presentation"></span>
                    <span class="shimmer block h-9 w-9 sm:h-10 sm:w-10 rounded-full" role="presentation"></span>
                    <span class="shimmer block h-9 w-9 sm:h-10 sm:w-10 rounded-full" role="presentation"></span>
                </div>
            </div>

            <div class="w-full">
                <span class="shimmer block h-[46px] sm:h-[50px] w-full rounded-lg sm:rounded-xl" role="presentation"></span>
            </div>
        </div>
    </v-header-switcher>
</header>

{!! view_render_event('bagisto.shop.layout.header.after') !!}

@pushOnce('scripts')
    <script 
        type="text/x-template" 
        id="v-header-switcher-template"
    >
        <v-desktop-header v-if="isDesktop"></v-desktop-header>
        
        <v-mobile-header v-else></v-mobile-header>
    </script>

    <script type="module">
        app.component('v-header-switcher', {
            template: '#v-header-switcher-template',

            data() {
                return {
                    isDesktop: window.innerWidth >= 1024
                }
            },

            mounted() {
                this.media = window.matchMedia('(min-width: 1024px)');

                this.media.addEventListener('change', this.handleMedia);
            },

            beforeUnmount() {
                this.media.removeEventListener('change', this.handleMedia);
            },

            methods: {
                handleMedia(e) {
                    this.isDesktop = e.matches;
                }
            }
        });

        app.component('v-desktop-header', {
            template: '#v-desktop-header-template'
        });

        app.component('v-mobile-header', {
            template: '#v-mobile-header-template'
        });
    </script>

    <script 
        type="text/x-template" 
        id="v-desktop-header-template"
    >
        <x-shop::layouts.header.desktop />
    </script>

    <script 
        type="text/x-template" 
        id="v-mobile-header-template"
    >
        <x-shop::layouts.header.mobile />
    </script>
@endPushOnce

<!-- For large screens (desktop) -->
<div class="sticky top-28 flex flex-col h-max gap-3 max-lg:hidden w-full">
    <!-- Top Media Toolbar (Outside Image — Zero Overlap) -->
    <div class="flex items-center justify-between gap-3 px-0.5">
        <div class="flex items-center gap-2">
            <span class="soxnsox-badge-bamboo text-[10px] shadow-sm">
                100% Pure Bamboo
            </span>
            <span
                v-if="lengthOfMedia > 1"
                class="inline-flex items-center px-2.5 py-1 rounded-full bg-white border border-soxnsox-border/80 text-soxnsox-charcoal text-[11px] font-bold shadow-xs"
            >
                @{{ activeIndex + 1 }} / @{{ lengthOfMedia }}
            </span>
        </div>

        <button
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-soxnsox-border/90 text-soxnsox-charcoal text-xs font-bold shadow-xs hover:bg-[#133b63] hover:text-white hover:border-[#133b63] transition-colors cursor-pointer"
            aria-label="Zoom image"
            @click="openZoom"
        >
            <i class="fa-solid fa-magnifying-glass-plus text-[11px]"></i>
            <span>Zoom</span>
        </button>
    </div>

    <!-- Main Product Stage Display (100% Unobstructed Image) -->
    <div class="w-full">
        <div
            class="relative aspect-square w-full rounded-2xl bg-white border border-soxnsox-border/80 overflow-hidden shadow-soxnsox-subtle flex items-center justify-center"
        >
            <!-- Main Image -->
            <img
                class="w-full h-full object-contain scale-[1.01] cursor-zoom-in"
                :src="baseFile.path"
                v-if="baseFile.type == 'image' && baseFile.path"
                alt="{{ $product->name }}"
                width="800"
                height="800"
                tabindex="0"
                @click="openZoom"
                @keydown.enter.prevent="openZoom"
                @load="onMediaLoad()"
                v-on:error="onMediaLoad()"
                fetchpriority="high"
            />

            <!-- Main Video -->
            <div
                class="w-full h-full rounded-xl overflow-hidden"
                tabindex="0"
                v-if="baseFile.type == 'video'"
            >
                <video
                    controls
                    class="w-full h-full object-contain rounded-xl"
                    alt="{{ $product->name }}"
                    @click="openZoom"
                    @loadeddata="onMediaLoad()"
                    :key="baseFile.path"
                >
                    <source
                        :src="baseFile.path"
                        type="video/mp4"
                    />
                </video>
            </div>
        </div>
    </div>

    <!-- Product Image and Videos Thumbnails Slider (Outside Image — Zero Overlap) -->
    <div
        class="relative flex items-center justify-center w-full gap-2.5 pt-0.5"
        v-if="lengthOfMedia > 1"
    >
        <!-- Arrow Left -->
        <button
            type="button"
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white border border-soxnsox-border/90 text-soxnsox-charcoal shadow-sm hover:text-white hover:border-[#133b63] hover:bg-[#133b63] transition-colors focus:outline-none cursor-pointer"
            aria-label="@lang('shop::app.components.products.carousel.previous')"
            @click="prevMedia"
        >
            <i class="fa-solid fa-chevron-left text-xs"></i>
        </button>

        <!-- Swiper Container -->
        <div
            ref="swiperContainer"
            class="flex overflow-x-auto scroll-smooth scrollbar-hide py-1.5 px-1 max-w-full min-w-0"
            style="scrollbar-width: none;"
        >
            <div class="flex items-center gap-3 mx-auto min-w-max">
                <template v-for="(item, index) in [...media.images, ...media.videos]" :key="'desk-thumb-' + index">
                    <button
                        type="button"
                        v-if="item.type == 'videos'"
                        :key="'desk-thumb-vid-' + index"
                        class="gallery-thumb-item relative aspect-square w-[80px] h-[80px] shrink-0 cursor-pointer rounded-xl overflow-hidden border-2 transition-colors duration-200"
                        :class="index === activeIndex ? 'border-[#2ca7a3] ring-2 ring-[#2ca7a3]/20 shadow-sm opacity-100' : 'border-slate-200 hover:border-[#2ca7a3]/60 opacity-75 hover:opacity-100'"
                        :aria-label="'View video ' + (index + 1)"
                        @click="change(item, index)"
                    >
                        <video
                            class="w-full h-full object-cover"
                            alt="{{ $product->name }}"
                        >
                            <source
                                :src="item.video_url"
                                type="video/mp4"
                            />
                        </video>
                        <span class="absolute inset-0 flex items-center justify-center bg-black/20 pointer-events-none">
                            <i class="fa-solid fa-play text-white text-xs"></i>
                        </span>
                    </button>

                    <button
                        type="button"
                        v-else
                        :key="'desk-thumb-img-' + index"
                        class="gallery-thumb-item relative aspect-square w-[80px] h-[80px] shrink-0 cursor-pointer rounded-xl overflow-hidden border-2 bg-white transition-colors duration-200"
                        :class="index === activeIndex ? 'border-[#2ca7a3] ring-2 ring-[#2ca7a3]/20 shadow-sm opacity-100' : 'border-slate-200 hover:border-[#2ca7a3]/60 opacity-75 hover:opacity-100'"
                        :aria-label="'View image ' + (index + 1)"
                        @click="change(item, index)"
                    >
                        <img
                            class="w-full h-full object-contain scale-[1.02]"
                            :src="item.small_image_url"
                            alt="{{ $product->name }}"
                            width="80"
                            height="80"
                            loading="lazy"
                        />
                    </button>
                </template>
            </div>
        </div>

        <!-- Arrow Right -->
        <button
            type="button"
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white border border-soxnsox-border/90 text-soxnsox-charcoal shadow-sm hover:text-white hover:border-[#133b63] hover:bg-[#133b63] transition-colors focus:outline-none cursor-pointer"
            aria-label="@lang('shop::app.components.products.carousel.next')"
            @click="nextMedia"
        >
            <i class="fa-solid fa-chevron-right text-xs"></i>
        </button>
    </div>
</div>


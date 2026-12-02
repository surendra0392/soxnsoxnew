<div class="scrollbar-hide flex w-full overflow-hidden lg:hidden rounded-2xl border border-soxnsox-border/80 bg-[#f8fafc] p-2.5 shadow-soxnsox-subtle">
    <v-product-carousel
        :options="[
            ...media.images,
            ...media.videos
        ]"
        @slide-change="onMobileSlideChange($event)"
        @zoom-request="openZoom"
    >
        <x-shop::shimmer.products.gallery />
    </v-product-carousel>
</div>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-product-carousel-template"
    >
        <div class="w-full">
            <!-- Top Gallery Bar (Zero Image Overlap) -->
            <div class="mb-2 flex items-center justify-between gap-2">
                <span class="inline-flex items-center rounded-full bg-[#133b63] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow-sm">
                    100% Pure Bamboo
                </span>

                <div
                    class="flex items-center gap-1.5"
                    @click.stop
                >
                    <span
                        v-if="options?.length > 1"
                        class="inline-flex items-center rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-bold text-[#133b63] shadow-sm"
                    >
                        @{{ Math.abs(currentIndex) + 1 }} / @{{ options.length }}
                    </span>

                    <button
                        type="button"
                        class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-[#133b63] shadow-sm transition-colors hover:border-[#2ca7a3] hover:text-[#2ca7a3]"
                        aria-label="Zoom product image"
                        @click.stop="requestZoom"
                    >
                        <span class="icon-search text-xs"></span>
                        <span>Zoom</span>
                    </button>
                </div>
            </div>

            <!-- Main Image Stage -->
            <div class="relative m-auto flex w-full overflow-hidden rounded-xl border border-slate-100 bg-white">
                <!-- Slider -->
                <div
                    class="inline-flex w-full translate-x-0 touch-pan-y transition-transform duration-300 ease-out will-change-transform"
                    ref="sliderContainer"
                >
                    <div
                        class="grid w-full shrink-0 content-center overflow-hidden bg-white"
                        v-for="(media, index) in options"
                        :key="'mob-slide-' + (media.large_image_url || media.video_url || index)"
                        ref="slide"
                    >
                        <template v-if="media.type == 'videos'">
                            <video
                                controls
                                class="aspect-square w-full rounded-xl bg-white object-contain"
                                :alt="media.video_url"
                                :key="media.video_url"
                            >
                                <source
                                    :src="media.video_url"
                                    type="video/mp4"
                                />
                            </video>
                        </template>

                        <template v-else>
                            <img
                                class="aspect-square w-full cursor-zoom-in select-none bg-white object-contain p-1"
                                :src="media.large_image_url"
                                alt="{{ $product->name }}"
                                @click="handleStageClick"
                            />
                        </template>
                    </div>
                </div>
            </div>

            <!-- Below-Image Arrows & Pagination Dots -->
            <div
                class="mt-2.5 flex items-center justify-between gap-2"
                v-if="options?.length > 1"
                @click.stop
            >
                <button
                    type="button"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-[#133b63] shadow-sm transition-all active:scale-95"
                    aria-label="Previous image"
                    @click.stop="prevSlide"
                >
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>

                <div class="flex items-center justify-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-3 py-1.5 shadow-sm">
                    <button
                        type="button"
                        v-for="(media, index) in options"
                        :key="'mob-dot-' + index"
                        class="h-2 cursor-pointer rounded-full transition-all duration-300"
                        :class="index === Math.abs(currentIndex) ? 'w-5 bg-soxnsox-teal' : 'w-2 bg-slate-300'"
                        :aria-label="'Slide ' + (index + 1)"
                        @click.stop="goToSlide(index)"
                    ></button>
                </div>

                <button
                    type="button"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-[#133b63] shadow-sm transition-all active:scale-95"
                    aria-label="Next image"
                    @click.stop="nextSlide"
                >
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </div>

            <!-- Scrollable Mobile Thumbnail Strip -->
            <div
                class="flex items-center gap-2 overflow-x-auto pt-2.5 pb-0.5 scrollbar-hide"
                v-if="options?.length > 1"
                @click.stop
            >
                <button
                    type="button"
                    v-for="(media, index) in options"
                    :key="'mob-thumb-' + index"
                    class="relative h-14 w-14 shrink-0 overflow-hidden rounded-lg border-2 bg-white transition-all"
                    :class="index === Math.abs(currentIndex) ? 'border-[#2ca7a3] ring-2 ring-[#2ca7a3]/20' : 'border-slate-200 opacity-75'"
                    :aria-label="'View image ' + (index + 1)"
                    @click.stop="goToSlide(index)"
                >
                    <img
                        v-if="media.type !== 'videos'"
                        :src="media.small_image_url || media.medium_image_url || media.large_image_url"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-contain bg-white"
                    />
                    <span v-else class="flex h-full w-full items-center justify-center bg-slate-100 text-[#133b63]">
                        <i class="fa-solid fa-play text-xs"></i>
                    </span>
                </button>
            </div>
        </div>
    </script>

    <script type="module">
        app.component("v-product-carousel", {
            template: '#v-product-carousel-template',

            props: ['options'],

            emits: ['slide-change', 'zoom-request'],

            data() {
                return {
                    isDragging: false,
                    didSwipe: false,
                    startPos: 0,
                    currentTranslate: 0,
                    prevTranslate: 0,
                    animationID: 0,
                    currentIndex: 0,
                    slider: null,
                    slides: [],
                    direction: 'ltr',
                    viewportWidth: window.innerWidth,
                };
            },

            mounted() {
                this.direction = document.dir || 'ltr';
                this.slider = this.$refs.sliderContainer;

                if (this.slider) {
                    this.slider.addEventListener('touchstart', this.handleDragStart, { passive: true });
                    this.slider.addEventListener('touchmove', this.handleDrag, { passive: true });
                    this.slider.addEventListener('touchend', this.handleDragEnd);
                }

                this.syncSlides(true);
                window.addEventListener('resize', this.onResize);
            },

            beforeUnmount() {
                window.removeEventListener('resize', this.onResize);
                cancelAnimationFrame(this.animationID);

                if (this.slider) {
                    this.slider.removeEventListener('touchstart', this.handleDragStart);
                    this.slider.removeEventListener('touchmove', this.handleDrag);
                    this.slider.removeEventListener('touchend', this.handleDragEnd);
                }
            },

            watch: {
                options(newOptions, oldOptions) {
                    if (this.optionsSignature(newOptions) === this.optionsSignature(oldOptions)) {
                        return;
                    }

                    this.currentIndex = 0;

                    this.$nextTick(() => {
                        this.syncSlides(true);
                    });
                },
            },

            methods: {
                optionsSignature(list) {
                    return (list || [])
                        .map((item) => item?.large_image_url || item?.video_url || item?.id || '')
                        .join('|');
                },

                syncSlides(emitChange = false) {
                    this.slider = this.$refs.sliderContainer;

                    this.slides = this.$refs.slide && typeof this.$refs.slide[Symbol.iterator] === 'function'
                        ? Array.from(this.$refs.slide)
                        : [];

                    this.slides.forEach((slide) => {
                        const img = slide.querySelector('img');
                        if (img) {
                            img.ondragstart = (e) => e.preventDefault();
                        }
                    });

                    const max = Math.max(0, (this.options?.length || 1) - 1);
                    if (this.currentIndex > max) {
                        this.currentIndex = 0;
                    }

                    this.setPositionByIndex(emitChange);
                },

                goToSlide(index) {
                    const max = Math.max(0, (this.options?.length || 1) - 1);
                    this.currentIndex = Math.min(Math.max(0, index), max);
                    this.setPositionByIndex(true);
                },

                prevSlide() {
                    const len = this.options?.length || 1;
                    this.currentIndex = this.currentIndex > 0 ? this.currentIndex - 1 : len - 1;
                    this.setPositionByIndex(true);
                },

                nextSlide() {
                    const len = this.options?.length || 1;
                    this.currentIndex = this.currentIndex < len - 1 ? this.currentIndex + 1 : 0;
                    this.setPositionByIndex(true);
                },

                handleStageClick() {
                    if (this.didSwipe) {
                        this.didSwipe = false;
                        return;
                    }

                    this.$emit('zoom-request');
                },

                requestZoom() {
                    this.$emit('zoom-request');
                },

                handleDragStart(event) {
                    if ((this.options?.length || 0) <= 1) {
                        return;
                    }

                    this.didSwipe = false;
                    this.startPos = event.type === 'mousedown' ? event.clientX : event.touches[0].clientX;
                    this.isDragging = true;
                    this.animationID = requestAnimationFrame(this.animation);
                },

                handleDrag(event) {
                    if (! this.isDragging) {
                        return;
                    }

                    const currentPosition = event.type === 'mousemove' ? event.clientX : event.touches[0].clientX;
                    const delta = currentPosition - this.startPos;

                    if (Math.abs(delta) > 8) {
                        this.didSwipe = true;
                    }

                    this.currentTranslate = this.prevTranslate + delta;
                },

                handleDragEnd() {
                    if (! this.isDragging) {
                        return;
                    }

                    cancelAnimationFrame(this.animationID);
                    this.isDragging = false;

                    const movedBy = this.currentTranslate - this.prevTranslate;
                    const max = Math.max(0, (this.options?.length || 1) - 1);

                    if (movedBy < -45 && this.currentIndex < max) {
                        this.currentIndex += 1;
                    } else if (movedBy > 45 && this.currentIndex > 0) {
                        this.currentIndex -= 1;
                    }

                    this.setPositionByIndex(true);
                },

                animation() {
                    if (this.slider && this.isDragging) {
                        this.slider.style.transform = `translateX(${this.currentTranslate}px)`;
                        this.animationID = requestAnimationFrame(this.animation);
                    }
                },

                setPositionByIndex(emitChange = true) {
                    const slideWidth = this.$refs.sliderContainer?.clientWidth || this.viewportWidth;

                    this.currentTranslate = this.currentIndex * -slideWidth;
                    this.prevTranslate = this.currentTranslate;
                    this.setSliderPosition();

                    if (emitChange) {
                        this.$emit('slide-change', Math.abs(this.currentIndex));
                    }
                },

                setSliderPosition() {
                    if (! this.slider) {
                        return;
                    }

                    if (this.isDragging) {
                        this.slider.style.transform = `translateX(${this.currentTranslate}px)`;
                    } else {
                        const sign = this.direction === 'rtl' ? 1 : -1;
                        this.slider.style.transform = `translateX(${sign * Math.abs(this.currentIndex) * 100}%)`;
                    }
                },

                onResize() {
                    this.viewportWidth = this.$refs.sliderContainer?.clientWidth || window.innerWidth;
                    this.setPositionByIndex(false);
                },
            },
        });
    </script>
@endpushOnce

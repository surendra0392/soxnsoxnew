<div
    class="overflow-hidden lg:hidden rounded-2xl border border-soxnsox-border/70 bg-[#f8fafc] p-2"
    v-if="isMediaLoading"
>
    <div class="shimmer aspect-square w-full rounded-xl bg-zinc-200"></div>
</div>

<div
    class="scrollbar-hide flex w-full overflow-hidden lg:hidden rounded-2xl border border-soxnsox-border/80 bg-[#f8fafc] p-2 shadow-soxnsox-subtle"
    v-else
>
    <v-product-carousel
        :options="[
            ...media.images,
            ...media.videos
        ]"
        @slide-change="activeIndex = $event"
        @click="isImageZooming = ! isImageZooming"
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
            <div class="relative m-auto flex w-full overflow-hidden rounded-xl bg-white">
                <!-- Slider -->
                <div
                    class="inline-flex translate-x-0 cursor-pointer transition-transform duration-500 ease-out will-change-transform w-full"
                    ref="sliderContainer"
                >
                    <div
                        class="grid w-full shrink-0 content-center bg-white"
                        v-for="(media, index) in options"
                        ref="slide"
                    >
                        <template v-if="media.type == 'videos'">
                            <video
                                controls
                                class="aspect-square w-full object-contain rounded-xl bg-white"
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
                                class="aspect-square w-full object-contain bg-white rounded-xl select-none transition-transform duration-300 ease-in-out"
                                :src="media.large_image_url"
                                alt="{{ $product->name }}"
                            />
                        </template>
                    </div>
                </div>

                <!-- Prev / Next Navigation Arrows -->
                <template v-if="options?.length > 1">
                    <button
                        type="button"
                        class="absolute left-2 top-1/2 -translate-y-1/2 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-[#133b63] shadow-md border border-slate-200/80 active:scale-95 transition-all"
                        aria-label="Previous image"
                        @click.stop="prevSlide"
                    >
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>

                    <button
                        type="button"
                        class="absolute right-2 top-1/2 -translate-y-1/2 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-[#133b63] shadow-md border border-slate-200/80 active:scale-95 transition-all"
                        aria-label="Next image"
                        @click.stop="nextSlide"
                    >
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </template>

                <!-- Pagination Dots -->
                <div
                    class="absolute bottom-2.5 left-1/2 -translate-x-1/2 flex items-center justify-center gap-1.5 rounded-full bg-white/85 backdrop-blur-sm px-2.5 py-1.5 shadow-sm border border-slate-200/60"
                    v-if="options?.length > 1"
                >
                    <button
                        type="button"
                        v-for="(media, index) in options"
                        :key="index"
                        class="h-1.5 cursor-pointer rounded-full transition-all duration-300"
                        :class="index === Math.abs(currentIndex) ? 'bg-soxnsox-teal w-4' : 'w-1.5 opacity-45 bg-soxnsox-charcoal'"
                        :aria-label="'Slide ' + (index + 1)"
                        @click.stop="goToSlide(index)"
                    ></button>
                </div>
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

            data() {
                return {
                    isDragging: false,
                    startPos: 0,
                    currentTranslate: 0,
                    prevTranslate: 0,
                    animationID: 0,
                    currentIndex: 0,
                    slider: '',
                    slides: [],
                    autoPlayInterval: null,
                    direction: 'ltr',
                    startFrom: 1,
                    viewportWidth: window.innerWidth,
                };
            },

            mounted() {
                this.slider = this.$refs.sliderContainer;

                if (
                    this.$refs.slide
                    && typeof this.$refs.slide[Symbol.iterator] === 'function'
                ) {
                    this.slides = Array.from(this.$refs.slide);
                }

                this.init();

                window.addEventListener('resize', this.onResize);
            },

            beforeUnmount() {
                window.removeEventListener('resize', this.onResize);
            },

            watch: {
                options: function() {
                    this.$nextTick(() => {
                        this.slider = this.$refs.sliderContainer;

                        if (
                            this.$refs.slide
                            && typeof this.$refs.slide[Symbol.iterator] === 'function'
                        ) {
                            this.slides = Array.from(this.$refs.slide);
                        }

                        this.resetIndex();

                        this.init();
                    });
                }
            },

            methods: {
                goToSlide(index) {
                    const max = Math.max(0, (this.options?.length || 1) - 1);
                    this.currentIndex = Math.min(Math.max(0, index), max);
                    this.setPositionByIndex();
                },

                prevSlide() {
                    const len = this.options?.length || 1;
                    this.currentIndex = this.currentIndex > 0 ? this.currentIndex - 1 : len - 1;
                    this.setPositionByIndex();
                },

                nextSlide() {
                    const len = this.options?.length || 1;
                    this.currentIndex = this.currentIndex < len - 1 ? this.currentIndex + 1 : 0;
                    this.setPositionByIndex();
                },

                init() {
                    this.direction = document.dir;

                    if (this.direction === 'rtl') {
                        this.startFrom = -1;
                    }

                    this.slides.forEach((slide, index) => {
                        slide.querySelector('img')?.addEventListener('dragstart', (e) => e.preventDefault());

                        slide.addEventListener('touchstart', this.handleDragStart, { passive: true });

                        slide.addEventListener('touchend', this.handleDragEnd);

                        slide.addEventListener('touchmove', this.handleDrag, { passive: true });
                    });

                    this.setPositionByIndex();
                },

                resetIndex() {
                    if (this.slides.length && this.currentIndex >= this.slides.length) {
                        this.currentIndex = this.slides.length - 1;
                    }

                    this.setPositionByIndex();
                },

                handleDragStart(event) {
                    this.startPos = event.type === 'mousedown' ? event.clientX : event.touches[0].clientX;

                    this.isDragging = true;

                    this.animationID = requestAnimationFrame(this.animation);
                },

                handleDrag(event) {
                    if (! this.isDragging) {
                        return;
                    }

                    const currentPosition = event.type === 'mousemove' ? event.clientX : event.touches[0].clientX;

                    this.currentTranslate = this.prevTranslate + currentPosition - this.startPos;
                },

                handleDragEnd(event) {
                    clearInterval(this.autoPlayInterval);

                    cancelAnimationFrame(this.animationID);

                    this.isDragging = false;

                    const movedBy = this.currentTranslate - this.prevTranslate;

                    if (this.direction === 'ltr') {
                        if (
                            movedBy < -60
                            && this.currentIndex < this.slides.length - 1
                        ) {
                            this.currentIndex += 1;
                        }

                        if (
                            movedBy > 60
                            && this.currentIndex > 0
                        ) {
                            this.currentIndex -= 1;
                        }
                    } else {
                        if (
                            movedBy > 60
                            && this.currentIndex < this.slides.length - 1
                        ) {
                            if (Math.abs(this.currentIndex) !== this.slides.length - 1) {
                                this.currentIndex -= 1;
                            }
                        }

                        if (
                            movedBy < -60
                            && this.currentIndex < 0
                        ) {
                            this.currentIndex += 1;
                        }
                    }

                    this.setPositionByIndex();
                },

                animation() {
                    if (this.slider && this.isDragging) {
                        this.slider.style.transform = `translateX(${this.currentTranslate}px)`;
                        requestAnimationFrame(this.animation);
                    }
                },

                setPositionByIndex() {
                    const slideWidth = this.$refs.sliderContainer?.clientWidth || this.viewportWidth;

                    this.currentTranslate = this.currentIndex * -slideWidth;

                    this.prevTranslate = this.currentTranslate;

                    this.setSliderPosition();

                    this.$emit('slide-change', Math.abs(this.currentIndex));
                },

                setSliderPosition() {
                    if (this.slider) {
                        if (this.isDragging) {
                            this.slider.style.transform = `translateX(${this.currentTranslate}px)`;
                        } else {
                            this.slider.style.transform = `translateX(-${Math.abs(this.currentIndex) * 100}%)`;
                        }
                    }
                },

                onResize() {
                    this.viewportWidth = this.$refs.sliderContainer?.clientWidth || window.innerWidth;
                    this.setPositionByIndex();
                },
            },
        });
    </script>
@endpushOnce

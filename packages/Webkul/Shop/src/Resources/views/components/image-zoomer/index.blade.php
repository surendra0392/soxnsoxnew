<v-gallery-zoomer {{ $attributes }}></v-gallery-zoomer>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-gallery-zoomer-template"
    >
        <teleport to="body">
            <div v-if="isOpen">
                <!-- Modal Overlay Backdrop with Blur -->
                <transition
                    enter-active-class="transition-opacity duration-300 ease-out"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="transition-opacity duration-200 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        class="fixed inset-0 transition-opacity"
                        style="position: fixed; inset: 0; z-index: 9998; background-color: rgba(12, 31, 51, 0.6); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);"
                        @click="toggle"
                    ></div>
                </transition>

                <!-- Modal Content Dialog Wrapper -->
                <transition
                    enter-active-class="transition-all duration-300 ease-out"
                    enter-from-class="opacity-0 scale-95 translate-y-4"
                    enter-to-class="opacity-100 scale-100 translate-y-0"
                    leave-active-class="transition-all duration-200 ease-in"
                    leave-from-class="opacity-100 scale-100 translate-y-0"
                    leave-to-class="opacity-0 scale-95 translate-y-4"
                >
                    <div
                        class="fixed inset-0 flex items-center justify-center p-2 sm:p-4 overflow-y-auto"
                        style="position: fixed; inset: 0; z-index: 9999;"
                        @click.self="toggle"
                    >
                        <!-- Modal Frame -->
                        <div
                            class="relative w-full my-auto"
                            style="max-width: min(94vw, calc(94vh - 130px), 780px);"
                            role="dialog"
                            aria-modal="true"
                        >
                            <!-- Modal Card Body -->
                            <div class="relative z-10 w-full rounded-2xl sm:rounded-3xl bg-white border border-soxnsox-border shadow-2xl p-3 sm:p-4 flex flex-col gap-3">
                                <!-- Top Header Bar (Outside Image — Zero Overlap) -->
                                <div class="flex items-center justify-between gap-3 px-1">
                                    <div class="flex items-center gap-2">
                                        <span
                                            v-if="attachments.length >= 2"
                                            class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-[#133b63] text-xs font-bold"
                                        >
                                            @{{ currentIndex }} / @{{ attachments.length }}
                                        </span>
                                        <span
                                            v-else
                                            class="text-xs font-bold uppercase tracking-wider text-soxnsox-muted"
                                        >
                                            Product Preview
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <div
                                            v-if="attachments[currentIndex - 1]?.type === 'image'"
                                            class="inline-flex items-center rounded-full border border-soxnsox-border bg-slate-50/90 p-0.5"
                                        >
                                            <button
                                                type="button"
                                                class="flex h-7 w-7 items-center justify-center rounded-full text-[#133b63] hover:bg-white transition-colors disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer"
                                                :disabled="zoomLevel <= 1"
                                                @click.stop="zoomOut()"
                                                aria-label="Zoom out"
                                                title="Zoom out"
                                            >
                                                <i class="fa-solid fa-magnifying-glass-minus text-xs"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="min-w-[44px] px-2 py-1 text-center text-xs font-bold text-[#133b63] hover:text-[#1d5b8f] transition-colors cursor-pointer"
                                                @click.stop="toggleZoom()"
                                                :aria-label="zoomLevel > 1 ? 'Reset zoom to 1x' : 'Zoom in to 2x'"
                                                :title="zoomLevel > 1 ? 'Click to reset (1x)' : 'Click to zoom (2x)'"
                                            >
                                                @{{ zoomLevel }}x
                                            </button>

                                            <button
                                                type="button"
                                                class="flex h-7 w-7 items-center justify-center rounded-full text-[#133b63] hover:bg-white transition-colors disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer"
                                                :disabled="zoomLevel >= maxZoom"
                                                @click.stop="zoomIn()"
                                                aria-label="Zoom in"
                                                title="Zoom in"
                                            >
                                                <i class="fa-solid fa-magnifying-glass-plus text-xs"></i>
                                            </button>
                                        </div>

                                        <button
                                            type="button"
                                            class="flex h-8 w-8 items-center justify-center rounded-full bg-[#133b63] text-white hover:bg-[#1d5b8f] transition-colors cursor-pointer"
                                            aria-label="Close zoomed view"
                                            @click="toggle"
                                        >
                                            <i class="fa-solid fa-xmark text-sm"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Main Image Stage (100% Unobstructed) -->
                                <div
                                    ref="mediaContainer"
                                    class="relative w-full aspect-square flex items-center justify-center overflow-hidden rounded-xl sm:rounded-2xl bg-white border border-soxnsox-border/70"
                                >
                                    <!-- Slides Container -->
                                    <div
                                        v-for="(attachment, index) in attachments"
                                        class="h-full w-full flex items-center justify-center"
                                        ref="slides"
                                        :key="index"
                                    >
                                        <video
                                            class="w-full h-full object-contain rounded-xl"
                                            controls
                                            v-if="attachment.type == 'video'"
                                        >
                                            <source :src="attachment.url" type="video/mp4">
                                            <source :src="attachment.url" type="video/ogg">
                                            Your browser does not support HTML video.
                                        </video>

                                        <template v-if="attachment.type === 'image'">
                                            <img
                                                :src="attachment.url"
                                                alt="Enlarged sock view"
                                                class="w-full h-full object-contain select-none transition-transform duration-200 ease-out"
                                                :class="{
                                                    'cursor-zoom-in': zoomLevel === 1,
                                                    'cursor-grab': ! isDragging && zoomLevel > 1,
                                                    'cursor-grabbing': isDragging && zoomLevel > 1,
                                                }"
                                                :style="{transform: `translate(${translateX}px, ${translateY}px) scale(${zoomLevel > 1 ? zoomLevel : 1.01})`}"
                                                @click.stop="handleClick"
                                                @mousedown.prevent="handleMouseDown"
                                                @mousemove.prevent="handleMouseMove"
                                                @mouseleave="stopDrag"
                                                @mouseup="stopDrag"
                                                @wheel.prevent="handleMouseWheel"
                                            />
                                        </template>
                                    </div>
                                </div>

                                <!-- Bottom Controls & Thumbnails Bar (Outside Image — Zero Overlap) -->
                                <div
                                    class="flex items-center justify-center gap-3 w-full pt-0.5"
                                    v-if="attachments.length > 1"
                                >
                                    <button
                                        type="button"
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white border border-soxnsox-border text-[#133b63] hover:bg-[#133b63] hover:text-white hover:border-[#133b63] transition-colors cursor-pointer shadow-sm"
                                        @click.stop="navigate(currentIndex -= 1)"
                                        aria-label="Previous image"
                                    >
                                        <i class="fa-solid fa-chevron-left text-xs"></i>
                                    </button>

                                    <div class="flex items-center justify-center gap-2.5 overflow-x-auto">
                                        <template v-for="(attachment, index) in attachments" :key="index">
                                            <button
                                                type="button"
                                                class="relative h-14 w-14 shrink-0 overflow-hidden rounded-xl border-2 bg-white transition-all cursor-pointer"
                                                :class="currentIndex === index + 1 ? 'border-soxnsox-teal ring-2 ring-soxnsox-teal/20 shadow-sm' : 'border-soxnsox-border opacity-70 hover:opacity-100'"
                                                @click="navigate(currentIndex = index + 1)"
                                            >
                                                <img
                                                    :src="attachment.url"
                                                    alt="Sock thumbnail"
                                                    class="h-full w-full object-contain scale-[1.02]"
                                                    v-if="attachment.type === 'image'"
                                                />
                                                <video
                                                    :src="attachment.url"
                                                    class="h-full w-full object-cover"
                                                    v-if="attachment.type === 'video'"
                                                />
                                            </button>
                                        </template>
                                    </div>

                                    <button
                                        type="button"
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white border border-soxnsox-border text-[#133b63] hover:bg-[#133b63] hover:text-white hover:border-[#133b63] transition-colors cursor-pointer shadow-sm"
                                        @click.stop="navigate(currentIndex += 1)"
                                        aria-label="Next image"
                                    >
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </transition>
            </div>
        </teleport>
    </script>

    <script type="module">
        app.component('v-gallery-zoomer', {
            template: '#v-gallery-zoomer-template',

            props: {
                attachments: {
                    type: Object,

                    required: true,

                    default: () => [],
                },

                isImageZooming: {
                    type: Boolean,

                    default: false,
                },

                initialIndex: {
                    type: String,
                    
                    default: 0,
                },
            },

            watch: {
                isImageZooming(newVal, oldVal) {  
                    this.currentIndex = parseInt(this.initialIndex.split('_').pop()) + 1;

                    this.isOpen = true;

                    this.$nextTick(() => {
                        this.navigate(this.currentIndex);
                    });

                    document.body.style.overflow = 'hidden';
                },
            },
        
            data() {
                return {
                    isOpen: false,

                    isDragging: false,

                    zoomLevel: 1,

                    zoomSteps: [1, 1.5, 2, 3, 4],

                    maxZoom: 4,

                    currentIndex: 1,

                    startDragX: 0,

                    startDragY: 0,

                    translateX: 0,

                    translateY: 0,

                    hasDragged: false,
                };
            },

            mounted() {
                window.addEventListener('keydown', this.handleKeydown);
            },

            beforeUnmount() {
                window.removeEventListener('keydown', this.handleKeydown);

                if (this.isOpen) {
                    document.body.style.overflow = '';
                }
            },

            methods: {
                handleKeydown(e) {
                    if (! this.isOpen) {
                        return;
                    }

                    if (e.key === 'Escape') {
                        this.close();
                    } else if (e.key === 'ArrowLeft' && this.attachments.length >= 2) {
                        this.navigate(this.currentIndex -= 1);
                    } else if (e.key === 'ArrowRight' && this.attachments.length >= 2) {
                        this.navigate(this.currentIndex += 1);
                    } else if (e.key === '+' || e.key === '=') {
                        this.zoomIn();
                    } else if (e.key === '-') {
                        this.zoomOut();
                    } else if (e.key === '0') {
                        this.resetZoom();
                    }
                },

                toggleZoom() {
                    if (this.zoomLevel > 1) {
                        this.resetZoom();
                    } else {
                        this.zoomLevel = 2;
                    }
                },

                zoomIn() {
                    const nextStep = this.zoomSteps.find((step) => step > this.zoomLevel);

                    if (nextStep) {
                        this.zoomLevel = nextStep;
                    }
                },

                zoomOut() {
                    const prevSteps = this.zoomSteps.filter((step) => step < this.zoomLevel);

                    this.zoomLevel = prevSteps.length ? prevSteps[prevSteps.length - 1] : 1;

                    if (this.zoomLevel <= 1) {
                        this.resetDrag();
                    } else {
                        this.clampDrag();
                    }
                },

                resetZoom() {
                    this.zoomLevel = 1;
                    this.resetDrag();
                },

                clampDrag() {
                    const container = this.$refs.mediaContainer;
                    const maxOffsetX = container ? Math.max(0, (container.clientWidth * (this.zoomLevel - 1)) / 2) : 0;
                    const maxOffsetY = container ? Math.max(0, (container.clientHeight * (this.zoomLevel - 1)) / 2) : 0;

                    this.translateX = Math.max(-maxOffsetX, Math.min(this.translateX, maxOffsetX));
                    this.translateY = Math.max(-maxOffsetY, Math.min(this.translateY, maxOffsetY));
                },

                toggle() {
                    this.isOpen = ! this.isOpen;

                    document.body.style.overflow = this.isOpen ? 'hidden' : '';

                    this.$emit('toggle', { isActive: this.isOpen });
                },

                close() {
                    this.isOpen = false;

                    document.body.style.overflow = '';
                },

                navigate(index) {
                    if (index > this.attachments.length) {
                        this.currentIndex = 1;
                    }

                    if (index < 1) {
                        this.currentIndex = this.attachments.length;
                    }

                    let slides = this.$refs.slides;

                    if (slides && slides.length) {
                        for (let i = 0; i < slides.length; i++) {
                            if (i == this.currentIndex - 1) {
                                slides[i].style.display = 'flex';
                            } else {
                                slides[i].style.display = 'none';
                            }
                        }
                    }

                    this.resetZoom();
                },

                handleClick(event) {
                    if (this.hasDragged) {
                        this.hasDragged = false;

                        return;
                    }

                    if (this.zoomLevel < 2) {
                        this.zoomLevel = 2;
                    } else if (this.zoomLevel < 3) {
                        this.zoomLevel = 3;
                    } else if (this.zoomLevel < 4) {
                        this.zoomLevel = 4;
                    } else {
                        this.resetZoom();
                    }
                },

                handleMouseDown(event) {
                    this.hasDragged = false;

                    if (this.zoomLevel <= 1) {
                        return;
                    }

                    this.isDragging = true;

                    this.startDragX = event.clientX;

                    this.startDragY = event.clientY;
                },

                handleMouseMove(event) {
                    if (! this.isDragging || this.zoomLevel <= 1) {
                        return;
                    }

                    const deltaX = event.clientX - this.startDragX;

                    const deltaY = event.clientY - this.startDragY;

                    if (Math.abs(deltaX) > 2 || Math.abs(deltaY) > 2) {
                        this.hasDragged = true;
                    }

                    this.translateX += deltaX;
                    this.translateY += deltaY;
                    this.clampDrag();

                    this.startDragX = event.clientX;
                    this.startDragY = event.clientY;
                },

                handleMouseWheel(event) {
                    if (event.deltaY < 0) {
                        this.zoomIn();
                    } else if (event.deltaY > 0) {
                        this.zoomOut();
                    }
                },

                stopDrag() {
                    this.isDragging = false;
                },

                resetDrag() {
                    this.isDragging = false;
                    this.hasDragged = false;
                    this.startDragX = 0;
                    this.startDragY = 0;
                    this.translateX = 0;
                    this.translateY = 0;
                },
            },
        });
    </script>
@endPushOnce
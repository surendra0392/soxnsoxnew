{!! view_render_event('bagisto.shop.categories.view.filters.before') !!}

<!-- Desktop Filters Navigation -->
<div v-if="! isMobile">
    <!-- Filters Vue Component -->
    <v-filters
        @filter-applied="setFilters('filter', $event)"
        @filter-clear="clearFilters('filter', $event)"
    >
        <!-- Category Filter Shimmer Effect -->
        <x-shop::shimmer.categories.filters />
    </v-filters>
</div>

<!-- Mobile Filters Navigation -->
<div
    class="fixed bottom-0 z-40 grid w-full max-w-full grid-cols-[1fr_auto_1fr] items-center justify-items-center border-t border-slate-200 bg-white/95 backdrop-blur-md px-3 shadow-[0_-4px_16px_rgba(19,59,99,0.08)] ltr:left-0 rtl:right-0"
    v-if="isMobile"
>
    <!-- Filter Drawer -->
    <x-shop::drawer
        position="left"
        width="min(90vw, 360px)"
        ::is-active="isDrawerActive.filter"
    >
        <!-- Drawer Toggler -->
        <x-slot:toggle>
            <button
                type="button"
                class="flex w-full cursor-pointer items-center justify-center gap-x-2 px-3 py-3 text-xs font-bold uppercase tracking-wider text-[#133b63] active:bg-slate-50 transition-colors"
                @click="isDrawerActive.filter = true"
            >
                <i class="fa-solid fa-sliders text-sm text-[#2ca7a3]"></i>

                <span>@lang('shop::app.categories.filters.filter')</span>
            </button>
        </x-slot>

        <!-- Drawer Header -->
        <x-slot:header>
            <div class="flex items-center justify-between">
                <p class="text-lg font-semibold text-[#133b63]">
                    @lang('shop::app.categories.filters.filters')
                </p>

                <button
                    type="button"
                    class="cursor-pointer px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-amber-700 bg-amber-50 border border-amber-200/60 ltr:mr-3 rtl:ml-3"
                    @click="$refs.mobileFilters?.clear(); clearFilters('filter', '')"
                >
                    @lang('shop::app.categories.filters.clear-all')
                </button>
            </div>
        </x-slot>

        <!-- Drawer Content -->
        <x-slot:content class="px-5 py-3">
            <!-- Filters Vue Component -->
            <v-filters
                ref="mobileFilters"
                @filter-applied="setFilters('filter', $event)"
                @filter-clear="clearFilters('filter', $event)"
            >
                <!-- Category Filter Shimmer Effect -->
                <x-shop::shimmer.categories.filters />
            </v-filters>
        </x-slot>
    </x-shop::drawer>

    <!-- Separator -->
    <span class="h-5 w-px bg-slate-200"></span>

    <!-- Sort Drawer -->
    <x-shop::drawer
        position="bottom"
        width="100%"
        ::is-active="isDrawerActive.toolbar"
    >
        <!-- Drawer Toggler -->
        <x-slot:toggle>
            <button
                type="button"
                class="flex w-full cursor-pointer items-center justify-center gap-x-2 px-3 py-3 text-xs font-bold uppercase tracking-wider text-[#133b63] active:bg-slate-50 transition-colors"
                @click="isDrawerActive.toolbar = true"
            >
                <i class="fa-solid fa-arrow-down-wide-short text-sm text-[#2ca7a3]"></i>

                <span>@lang('shop::app.categories.filters.sort')</span>
            </button>
        </x-slot>

        <!-- Drawer Header -->
        <x-slot:header>
            <div class="flex items-center justify-between">
                <p class="text-lg font-semibold text-[#133b63]">
                    @lang('shop::app.categories.filters.sort')
                </p>
            </div>
        </x-slot>

        <!-- Drawer Content -->
        <x-slot:content class="!px-0 !py-0">
            @include('shop::categories.toolbar')
        </x-slot>
    </x-shop::drawer>
</div>

{!! view_render_event('bagisto.shop.categories.view.filters.after') !!}

@pushOnce('scripts')
    <style>
        @media (max-width: 767px) {
            :root {
                --soxnsox-float-bottom-offset: 3.75rem;
            }
            footer {
                padding-bottom: 3.25rem;
            }
        }
    </style>
    <!-- Filters Vue template -->
    <script
        type="text/x-template"
        id="v-filters-template"
    >
        <!-- Filter Shimmer Effect -->
        <template v-if="isLoading">
            <x-shop::shimmer.categories.filters />
        </template>

        <!-- Filters Container -->
        <template v-else>
            <div class="panel-side journal-scroll grid max-h-[1320px] w-full md:min-w-[250px] grid-cols-[1fr] overflow-y-auto overflow-x-hidden md:max-w-[250px] md:ltr:pr-7 md:rtl:pl-7">
                <!-- Filters Header Container -->
                <div class="flex h-[50px] items-center justify-between border-b border-slate-200/80 pb-2.5 max-md:hidden">
                    <p class="text-base font-bold font-display text-[#133b63]">
                        @lang('shop::app.categories.filters.filters')
                    </p>

                    <button
                        type="button"
                        class="cursor-pointer px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/60 transition-all active:scale-95"
                        tabindex="0"
                        @click="clear()"
                    >
                        @lang('shop::app.categories.filters.clear-all')
                    </button>
                </div>

                <!-- Categories -->
                @php
                    $categoriesTree = app('Webkul\Category\Repositories\CategoryRepository')->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
                @endphp
                @if ($categoriesTree && $categoriesTree->count())
                    <x-shop::accordion class="border-b border-slate-200/80">
                        <x-slot:header class="px-0 py-3 max-sm:!pb-1.5">
                            <p class="text-sm font-bold font-display text-[#133b63] uppercase tracking-wider">
                                Categories
                            </p>
                        </x-slot>
                        <x-slot:content class="!p-0 pb-3">
                            <ul class="flex flex-col gap-1 text-xs">
                                <li>
                                    <a 
                                        href="{{ route('shop.products.index') }}" 
                                        class="block w-full cursor-pointer rounded-xl px-3 py-2 transition-all {{ request()->is('shop') || request()->is('products') || (isset($category) && $category->id == core()->getCurrentChannel()->root_category_id) ? 'font-bold text-[#2ca7a3] bg-teal-50/80 border-l-2 border-[#2ca7a3]' : 'text-slate-600 hover:text-[#133b63] hover:bg-slate-50' }}"
                                    >
                                        All Socks & Styles
                                    </a>
                                </li>
                                @foreach ($categoriesTree as $cat)
                                    @php
                                        $catUrl = $cat->url_path ?: $cat->slug;
                                    @endphp
                                    <li>
                                        <a 
                                            href="{{ route('shop.category.view', $catUrl) }}" 
                                            class="block w-full cursor-pointer rounded-xl px-3 py-2 transition-all {{ request()->is('shop/category/'.$catUrl) || request()->is($catUrl) || request()->is($cat->slug) || (isset($category) && $category->id == $cat->id) ? 'font-bold text-[#2ca7a3] bg-teal-50/80 border-l-2 border-[#2ca7a3]' : 'text-slate-600 hover:text-[#133b63] hover:bg-slate-50' }}"
                                        >
                                            {{ $cat->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </x-slot>
                    </x-shop::accordion>
                @endif

                <!-- Filters Items Vue Component -->
                <v-filter-item
                    ref="filterItemComponent"
                    :key="filterIndex"
                    :filter="filter"
                    v-for='(filter, filterIndex) in filters.available'
                    @values-applied="applyFilter(filter, $event)"
                >
                </v-filter-item>
            </div>
        </template>
    </script>

    <!-- Filter Item Vue template -->
    <script
        type="text/x-template"
        id="v-filter-item-template"
    >
        <x-shop::accordion class="last:border-b-0">
            <!-- Filter Item Header -->
            <x-slot:header class="px-0 py-2.5 max-sm:!pb-1.5">
                <div class="flex items-center justify-between">
                    <p class="text-lg font-semibold max-sm:text-base max-sm:font-medium">
                        @{{ filter.name }}
                    </p>
                </div>
            </x-slot>

            <!-- Filter Item Content -->
            <x-slot:content class="!p-0">
                <!-- Price Range Filter -->
                <ul v-if="filter.type === 'price'">
                    <li>
                        <v-price-filter
                            :key="refreshKey"
                            :default-price-range="appliedValues"
                            :default-attribute-code="filter.code"
                            @set-price-range="applyValue($event)"
                        >
                        </v-price-filter>
                    </li>
                </ul>

                <!-- Checkbox Filter Options -->
                <template v-else>
                    <!-- Search Box For Options -->
                    <div
                        class="flex flex-col gap-1"
                        v-if="filter.type !== 'boolean'"
                    >
                        <div class="relative flex items-center">
                            <span class="pointer-events-none absolute inset-y-0 ltr:left-3.5 rtl:right-3.5 flex items-center justify-center text-zinc-400 text-xs sm:text-sm">
                                <i class="fa-solid fa-magnifying-glass leading-none"></i>
                            </span>

                            <input
                                type="text"
                                class="block w-full rounded-xl border border-zinc-200 ltr:pl-9 ltr:pr-3 rtl:pr-9 rtl:pl-3 py-2.5 sm:py-3 text-xs sm:text-sm font-medium text-gray-900 max-md:rounded-lg max-md:font-normal"
                                placeholder="@lang('shop::app.categories.filters.search.title')"
                                v-model="searchQuery"
                                v-debounce:500="searchOptions"
                            />
                        </div>

                        <p
                            class="mt-1 flex flex-row-reverse text-xs text-gray-600"
                            v-text="
                                '@lang('shop::app.categories.filters.search.results-info', ['currentCount' => 'currentCount', 'totalCount' => 'totalCount'])'
                                    .replace('currentCount', options.length)
                                    .replace('totalCount', meta.total)
                            "
                            v-if="meta && meta.total > 0"
                        >
                        </p>
                    </div>

                    <!-- Filter Options -->
                    <ul class="pb-3 text-base text-gray-700">
                        <template v-if="options.length">
                            <li
                                :key="`${filter.id}_${option.id}`"
                                v-for="(option, optionIndex) in options"
                            >
                                <div class="flex select-none items-center gap-x-4 rounded hover:bg-gray-100 max-sm:gap-x-1 max-sm:!p-0 ltr:pl-2 rtl:pr-2">
                                    <input
                                        type="checkbox"
                                        :id="`filter_${instanceUid}_${filter.id}_option_${option.id}`"
                                        class="peer hidden"
                                        :value="option.id"
                                        v-model="appliedValues"
                                        @change="applyValue"
                                    />

                                    <label
                                        class="icon-uncheck peer-checked:icon-check-box cursor-pointer text-2xl text-navyBlue peer-checked:text-navyBlue max-sm:text-xl"
                                        role="checkbox"
                                        :aria-checked="isOptionApplied(option.id) ? 'true' : 'false'"
                                        :aria-label="option.name"
                                        :aria-labelledby="`label_${instanceUid}_option_${option.id}`"
                                        tabindex="0"
                                        :for="`filter_${instanceUid}_${filter.id}_option_${option.id}`"
                                    >
                                    </label>

                                    <label
                                        class="w-full cursor-pointer p-2 text-base text-gray-900 max-sm:p-1 max-sm:text-sm ltr:pl-0 rtl:pr-0"
                                        :id="`label_${instanceUid}_option_${option.id}`"
                                        :for="`filter_${instanceUid}_${filter.id}_option_${option.id}`"
                                        role="button"
                                        tabindex="0"
                                    >
                                        @{{ option.name }}
                                    </label>
                                </div>
                            </li>
                        </template>

                        <template v-else>
                            <li
                                class="flex flex-col items-center justify-center gap-2 py-2"
                                v-if="! isLoadingMore"
                            >
                                @lang('shop::app.categories.filters.search.no-options-available')
                            </li>

                            <div
                                class="mt-2"
                                v-else
                            >
                                <div class="flex flex-col items-center justify-between">
                                    <div class="shimmer h-5 w-[50%] self-end rounded"></div>
                                </div>

                                <div class="z-10 grid gap-1 rounded-lg bg-white">
                                    <div class="flex items-center gap-x-4 ltr:pl-2 rtl:pr-2">
                                        <div class="shimmer h-5 w-5 rounded"></div>

                                        <div class="p-2 ltr:pl-0 rtl:pr-0">
                                            <div class="shimmer h-5 w-[100px]"></div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-x-4 rounded ltr:pl-2 rtl:pr-2">
                                        <div class="shimmer h-5 w-5 rounded"></div>

                                        <div class="p-2 ltr:pl-0 rtl:pr-0">
                                            <div class="shimmer h-5 w-[100px]"></div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-x-4 rounded ltr:pl-2 rtl:pr-2">
                                        <div class="shimmer h-5 w-5 rounded"></div>

                                        <div class="p-2 ltr:pl-0 rtl:pr-0">
                                            <div class="shimmer h-5 w-[100px]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </ul>

                    <!-- Load More Button -->
                    <div class="flex justify-center pb-3" v-if="meta && meta.current_page < meta.last_page">
                        <button
                            type="button"
                            class="rounded border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                            @click="loadMoreOptions"
                            :disabled="isLoadingMore"
                        >
                            <span v-if="isLoadingMore">
                                @lang('shop::app.categories.filters.search.loading')
                            </span>

                            <span v-else>
                                @lang('shop::app.categories.filters.search.load-more')
                            </span>
                        </button>
                    </div>
                </template>
            </x-slot>
        </x-shop::accordion>
    </script>

    <script
        type="text/x-template"
        id="v-price-filter-template"
    >
        <div>
            <!-- Price Range Filter Shimmer -->
            <template v-if="isLoading">
                <x-shop::shimmer.range-slider />
            </template>

            <template v-else>
                <x-shop::range-slider
                    ::key="refreshKey"
                    default-type="price"
                    ::default-allowed-max-range="allowedMaxPrice"
                    ::default-min-range="minRange"
                    ::default-max-range="maxRange"
                    @change-range="setPriceRange($event)"
                />
            </template>
        </div>
    </script>

    <script type='module'>
        app.component('v-filters', {
            template: '#v-filters-template',

            data() {
                return {
                    isLoading: true,

                    filters: {
                        available: {},

                        applied: {},
                    },
                };
            },

            mounted() {
                this.getFilters();

                this.setFilters();
            },

            methods: {
                getFilters() {
                    this.$axios.get('{{ route("shop.api.categories.attributes") }}', {
                            params: {
                                category_id: "{{ isset($category) ? $category->id : ''  }}",
                            }
                        })
                        .then((response) => {
                            this.isLoading = false;

                            this.filters.available = response.data.data;
                        })
                        .catch((error) => {
                            console.log(error);
                        });
                },

                setFilters() {
                    let queryParams = new URLSearchParams(window.location.search);

                    queryParams.forEach((value, filter) => {
                        /**
                         * Removed all toolbar filters, pagination, and search queries in order to prevent key duplication.
                         */
                        if (! ['sort', 'limit', 'mode', 'page', 'query'].includes(filter)) {
                            this.filters.applied[filter] = value.split(',');
                        }
                    });

                    this.$emit('filter-applied', this.filters.applied);
                },

                applyFilter(filter, values) {
                    if (values.length) {
                        this.filters.applied[filter.code] = values;
                    } else {
                        delete this.filters.applied[filter.code];
                    }

                    this.$emit('filter-applied', this.filters.applied);
                },

                clear() {
                    /**
                     * Clearing parent component.
                     */
                    this.filters.applied = {};

                    /**
                     * Clearing child components.
                     */
                    const items = this.$refs.filterItemComponent;
                    const itemList = Array.isArray(items) ? items : (items ? [items] : []);

                    itemList.forEach((filterItem) => {
                        filterItem.$data.searchQuery = '';

                        if (filterItem.filter.type === 'price') {
                            filterItem.$data.appliedValues = null;
                        } else {
                            filterItem.$data.appliedValues = [];
                        }
                    });

                    this.$emit('filter-applied', this.filters.applied);
                },
            },
        });

        let filterItemInstanceCounter = 0;

        app.component('v-filter-item', {
            template: '#v-filter-item-template',

            props: ['filter'],

            data() {
                return {
                    instanceUid: ++filterItemInstanceCounter,

                    options: [],

                    meta: null,

                    appliedValues: null,

                    currentPage: 1,

                    searchQuery: '',

                    isLoadingMore: true,

                    refreshKey: 0,
                }
            },

            created() {
                // Initialize values in created hook
                if (this.filter.type === 'price') {
                    this.appliedValues = this.$parent.$data.filters.applied[this.filter.code]?.join(',');
                } else {
                    this.appliedValues = this.$parent.$data.filters.applied[this.filter.code] ?? [];
                }
            },

            mounted() {
                this.fetchFilterOptions();
            },

            watch: {
                appliedValues: {
                    handler(newVal, oldVal) {
                        if (
                            this.filter.type === 'price' &&
                            newVal !== oldVal &&
                            !newVal
                        ) {
                            this.refreshKey++;
                        }
                    }
                }
            },


            methods: {
                isOptionApplied(optionId) {
                    if (! Array.isArray(this.appliedValues)) {
                        return false;
                    }

                    const normalized = String(optionId);

                    return this.appliedValues.some((val) => String(val) === normalized);
                },

                applyValue($event) {
                    if (this.filter.type === 'price') {
                        this.appliedValues = $event;

                        this.$emit('values-applied', this.appliedValues);

                        return;
                    }

                    this.$emit('values-applied', this.appliedValues);
                },

                /**
                 * Search options based on query
                 */
                searchOptions() {
                    this.currentPage = 1;

                    this.fetchFilterOptions(true);
                },

                /**
                 * Load more options when "Load more" button is clicked
                 */
                loadMoreOptions() {
                    this.currentPage++;

                    this.fetchFilterOptions(false);
                },

                fetchFilterOptions(replace = true) {
                    this.isLoadingMore = true;

                    const url = `{{ route("shop.api.categories.attribute_options", 'attribute_id') }}`.replace('attribute_id', this.filter.id);

                    this.$axios.get(url, {
                        params: {
                            page: this.currentPage,
                            search: this.searchQuery,
                        }
                    })
                    .then(response => {
                        this.isLoadingMore = false;

                        this.options = replace
                            ? response.data.data
                            : [...this.options, ...response.data.data];

                        this.meta = response.data.meta;
                    })
                    .catch(error => {
                        this.isLoadingMore = false;
                    });
                },
            },
        });

        app.component('v-price-filter', {
            template: '#v-price-filter-template',

            props: ['defaultPriceRange', 'defaultAttributeCode'],

            data() {
                return {
                    refreshKey: 0,
                    isLoading: true,
                    allowedMaxPrice: 100,
                    priceRange: null,
                };
            },

            computed: {
                minRange() {
                    let priceRange = (this.priceRange || '0,100').split(',');
                    return priceRange[0];
                },

                maxRange() {
                    let priceRange = (this.priceRange || '0,100').split(',');
                    return priceRange[1];
                }
            },

            created() {
                // Initialize price range in created hook
                let defaultRange = Array.isArray(this.defaultPriceRange)
                    ? this.defaultPriceRange.join(',')
                    : this.defaultPriceRange;

                this.priceRange = defaultRange || [0, 100].join(',');
            },

            mounted() {
                this.getMaxPrice();
            },

            methods: {
                getMaxPrice() {
                    this.$axios.get('{{ route("shop.api.categories.max_price", isset($category) && $category->id ? $category->id : null) }}', {
                            params: {
                                attribute_code: this.defaultAttributeCode || 'price',
                            }
                        })
                        .then((response) => {
                            this.isLoading = false;

                            /**
                             * If data is zero, then default price will be displayed.
                             */
                            if (response.data.data.max_price) {
                                this.allowedMaxPrice = response.data.data.max_price;
                            }

                            if (! this.defaultPriceRange) {
                                this.priceRange = [0, this.allowedMaxPrice].join(',');
                            }

                            ++this.refreshKey;
                        })
                        .catch((error) => {
                            console.log(error);
                        });
                },

                setPriceRange($event) {
                    this.priceRange = [$event.minRange, $event.maxRange].join(',');

                    this.$emit('set-price-range', this.priceRange);
                },
            },
        });
    </script>
@endPushOnce

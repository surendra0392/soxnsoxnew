@if (Webkul\Product\Helpers\ProductType::hasVariants($product->type))
    {!! view_render_event('bagisto.shop.products.view.configurable-options.before', ['product' => $product]) !!}

    <v-product-configurable-options :errors="errors"></v-product-configurable-options>

    {!! view_render_event('bagisto.shop.products.view.configurable-options.after', ['product' => $product]) !!}

    @push('scripts')
        <script
            type="text/x-template"
            id="v-product-configurable-options-template"
        >
            <div class="w-full">
                <input
                    type="hidden"
                    name="selected_configurable_option"
                    id="selected_configurable_option"
                    :value="selectedOptionVariant"
                    ref="selected_configurable_option"
                >

                <div
                    class="mt-4 first:mt-2"
                    v-for='(attribute, index) in childAttributes'
                >
                    <!-- Dropdown Options Container -->
                    <template v-if="! attribute.swatch_type || attribute.swatch_type == '' || attribute.swatch_type == 'dropdown'">
                        <!-- Dropdown Label -->
                        <div class="flex items-center justify-between mb-2">
                            <h2 class="text-xs uppercase tracking-wider font-semibold text-soxnsox-charcoal">
                                @{{ attribute.label }}:
                                <span class="font-bold text-[#133b63] normal-case ml-1" v-if="getSelectedOptionLabel(attribute)">
                                    @{{ getSelectedOptionLabel(attribute) }}
                                </span>
                            </h2>
                        </div>
                        
                        <!-- Dropdown Options -->
                        <v-field
                            as="select"
                            :name="'super_attribute[' + attribute.id + ']'"
                            class="custom-select mb-3 block w-full cursor-pointer rounded-xl border border-soxnsox-border bg-white px-4 py-3 text-sm text-soxnsox-charcoal focus:border-soxnsox-teal focus:ring-soxnsox-teal"
                            :class="[errors['super_attribute[' + attribute.id + ']'] ? 'border border-red-500' : '']"
                            :id="'attribute_' + attribute.id"
                            v-model="attribute.selectedValue"
                            rules="required"
                            :label="attribute.label"
                            :aria-label="attribute.label"
                            :disabled="attribute.disabled"
                            @change="configure(attribute, $event.target.value)"
                        >
                            <option
                                v-for='(option, index) in attribute.options'
                                :value="option.id"
                            >
                                @{{ option.label }}
                            </option>
                        </v-field>
                    </template>

                    <!-- Swatch Options Container -->
                    <template v-else>
                        <!-- Option Label & Selected Value -->
                        <div class="flex items-center justify-between mb-2">
                            <h2 class="text-xs uppercase tracking-wider font-semibold text-soxnsox-charcoal">
                                @{{ attribute.label }}:
                                <span class="font-bold text-[#133b63] normal-case ml-1" v-if="getSelectedOptionLabel(attribute)">
                                    @{{ getSelectedOptionLabel(attribute) }}
                                </span>
                            </h2>
                        </div>

                        <!-- Swatch Options -->
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <template v-for="(option, index) in attribute.options">
                                <template v-if="option.id">
                                    <!-- Color Swatch Options -->
                                    <label
                                        class="relative -m-0.5 flex cursor-pointer items-center justify-center rounded-full p-0.5 focus:outline-none"
                                        :class="{'ring-2 ring-soxnsox-teal' : option.id == attribute.selectedValue}"
                                        :title="option.label"
                                        v-if="attribute.swatch_type == 'color'"
                                    >
                                        <v-field
                                            type="radio"
                                            :name="'super_attribute[' + attribute.id + ']'"
                                            v-model="attribute.selectedValue"
                                            :value="option.id"
                                            v-slot="{ field }"
                                            rules="required"
                                            :label="attribute.label"
                                            :aria-label="attribute.label"
                                        >
                                            <input
                                                type="radio"
                                                :name="'super_attribute[' + attribute.id + ']'"
                                                :value="option.id"
                                                v-bind="field"
                                                :id="'attribute_' + attribute.id + '_' + option.id"
                                                :aria-label="attribute.label + ': ' + option.label"
                                                class="peer sr-only"
                                                @click="configure(attribute, $event.target.value)"
                                            />
                                        </v-field>

                                        <span
                                            class="h-8 w-8 rounded-full border border-soxnsox-border max-sm:h-[25px] max-sm:w-[25px] peer-focus-visible:ring-2 peer-focus-visible:ring-soxnsox-teal"
                                            :style="{ 'background-color': option.swatch_value }"
                                        ></span>
                                    </label>

                                    <!-- Image Swatch Options -->
                                    <label 
                                        class="group relative flex h-[50px] w-[50px] cursor-pointer items-center justify-center overflow-hidden rounded-xl border bg-white font-medium uppercase text-soxnsox-charcoal hover:bg-gray-50"
                                        :class="{'border-2 border-soxnsox-teal ring-1 ring-soxnsox-teal/20' : option.id == attribute.selectedValue, 'border-soxnsox-border' : option.id != attribute.selectedValue }"
                                        :title="option.label"
                                        v-if="attribute.swatch_type == 'image'"
                                    >
                                        <v-field
                                            type="radio"
                                            :name="'super_attribute[' + attribute.id + ']'"
                                            v-model="attribute.selectedValue"
                                            :value="option.id"
                                            v-slot="{ field }"
                                            rules="required"
                                            :label="attribute.label"
                                            :aria-label="attribute.label"
                                        >
                                            <input
                                                type="radio"
                                                :name="'super_attribute[' + attribute.id + ']'"
                                                :value="option.id"
                                                v-bind="field"
                                                :id="'attribute_' + attribute.id + '_' + option.id"
                                                :aria-label="attribute.label + ': ' + option.label"
                                                class="peer sr-only"
                                                @click="configure(attribute, $event.target.value)"
                                            />
                                        </v-field>

                                        <img
                                            :src="option.swatch_value"
                                            :title="option.label"
                                            :alt="option.label"
                                        />
                                    </label>

                                    <!-- Text Swatch Options -->
                                    <label 
                                        class="group relative flex h-fit min-w-fit cursor-pointer items-center justify-center rounded-xl border px-4 py-2 text-xs font-semibold uppercase tracking-wider transition-all duration-200"
                                        :class="{'border-soxnsox-teal bg-soxnsox-teal text-white shadow-sm' : option.id == attribute.selectedValue, 'border-soxnsox-border bg-white text-soxnsox-charcoal hover:border-soxnsox-teal/50': option.id != attribute.selectedValue }"
                                        :title="option.label"
                                        v-if="attribute.swatch_type == 'text'"
                                    >
                                        <v-field
                                            type="radio"
                                            :name="'super_attribute[' + attribute.id + ']'"
                                            :value="option.id"
                                            v-model="attribute.selectedValue"
                                            v-slot="{ field }"
                                            rules="required"
                                            :label="attribute.label"
                                            :aria-label="attribute.label"
                                        >
                                            <input
                                                type="radio"
                                                :name="'super_attribute[' + attribute.id + ']'"
                                                :value="option.id"
                                                v-bind="field"
                                                :id="'attribute_' + attribute.id + '_' + option.id"
                                                class="peer sr-only"
                                                :aria-label="attribute.label + ': ' + option.label"
                                                @click="configure(attribute, $event.target.value)"
                                            />
                                        </v-field>

                                        <span class="text-xs sm:text-sm font-bold tracking-tight">
                                            @{{ option.label }}
                                        </span>

                                        <span
                                            class="pointer-events-none absolute -inset-px rounded-xl"
                                            role="presentation"
                                        >
                                        </span>
                                    </label>
                                </template>
                            </template>

                            <span
                                class="text-sm text-gray-600 max-sm:text-xs"
                                v-if="! attribute.options.length"
                            >
                                @lang('shop::app.products.view.type.configurable.select-above-options')
                            </span>
                        </div>
                    </template>

                    <v-error-message
                        :name="'super_attribute[' + attribute.id + ']'"
                        v-slot="{ message }"
                    >
                        <p class="mt-1 text-xs italic text-red-500">
                            @{{ message }}
                        </p>
                    </v-error-message>
                </div>
            </div>
        </script>

        <script type="module">
            let galleryImages = @json(product_image()->getGalleryImages($product));

            app.component('v-product-configurable-options', {
                template: '#v-product-configurable-options-template',

                props: ['errors'],

                data() {
                    return {
                        config: @json(app('Webkul\Product\Helpers\ConfigurableOption')->getConfigurationConfig($product)),

                        childAttributes: [],

                        possibleOptionVariant: null,

                        selectedOptionVariant: '',

                        galleryImages: [],

                        initialGalleryImages: @json(product_image()->getGalleryImages($product)),
                    }
                },

                mounted() {
                    let attributes = JSON.parse(JSON.stringify(this.config)).attributes.slice();

                    let index = attributes.length;

                    while (index--) {
                        let attribute = attributes[index];

                        attribute.options = [];

                        if (index) {
                            attribute.disabled = true;
                        } else {
                            this.fillAttributeOptions(attribute);
                        }

                        attribute = Object.assign(attribute, {
                            childAttributes: this.childAttributes.slice(),
                            prevAttribute: attributes[index - 1],
                            nextAttribute: attributes[index + 1]
                        });

                        this.childAttributes.unshift(attribute);
                    }

                    // Pre-select the first available option chain so Pack Sizes & variant photos are immediately visible.
                    if (this.childAttributes.length) {
                        const firstAttr = this.childAttributes[0];
                        const firstOption = firstAttr.options?.find(opt => opt.id);

                        if (firstOption) {
                            this.configure(firstAttr, firstOption.id);
                        }
                    }
                },

                methods: {
                    configure(attribute, optionId) {
                        this.possibleOptionVariant = this.getPossibleOptionVariant(attribute, optionId);

                        if (optionId) {
                            attribute.selectedValue = optionId;

                            if (attribute.nextAttribute) {
                                const prevNextSelected = attribute.nextAttribute.selectedValue;

                                attribute.nextAttribute.disabled = false;

                                this.clearAttributeSelection(attribute.nextAttribute);

                                this.fillAttributeOptions(attribute.nextAttribute);

                                this.resetChildAttributes(attribute.nextAttribute);

                                const matchingOption = prevNextSelected
                                    ? attribute.nextAttribute.options?.find(opt => String(opt.id) === String(prevNextSelected))
                                    : attribute.nextAttribute.options?.find(opt => opt.id);

                                if (matchingOption && matchingOption.id) {
                                    this.configure(attribute.nextAttribute, matchingOption.id);

                                    return;
                                }
                            } else {
                                this.selectedOptionVariant = this.possibleOptionVariant;
                            }
                        } else {
                            this.clearAttributeSelection(attribute);

                            this.clearAttributeSelection(attribute.nextAttribute);

                            this.resetChildAttributes(attribute);
                        }

                        this.reloadPrice();
                        
                        this.reloadImages();
                    },

                    getPossibleOptionVariant(attribute, optionId) {
                        let matchedOptions = attribute.options.filter(option => option.id == optionId);

                        if (matchedOptions[0]?.allowedProducts) {
                            return matchedOptions[0].allowedProducts[0];
                        }

                        return undefined;
                    },

                    fillAttributeOptions(attribute) {
                        let options = this.config.attributes.find(tempAttribute => tempAttribute.id === attribute.id)?.options;

                        attribute.options = [{
                            'id': '',
                            'label': "@lang('shop::app.products.view.type.configurable.select-options')",
                            'products': []
                        }];

                        if (! options) {
                            return;
                        }

                        let prevAttributeSelectedOption = attribute.prevAttribute?.options.find(option => option.id == attribute.prevAttribute.selectedValue);

                        let index = 1;

                        for (let i = 0; i < options.length; i++) {
                            let allowedProducts = [];

                            if (prevAttributeSelectedOption) {
                                for (let j = 0; j < options[i].products.length; j++) {
                                    if (prevAttributeSelectedOption.allowedProducts && prevAttributeSelectedOption.allowedProducts.includes(options[i].products[j])) {
                                        allowedProducts.push(options[i].products[j]);
                                    }
                                }
                            } else {
                                allowedProducts = options[i].products.slice(0);
                            }

                            if (allowedProducts.length > 0) {
                                options[i].allowedProducts = allowedProducts;

                                attribute.options[index++] = options[i];
                            }
                        }
                    },

                    resetChildAttributes(attribute) {
                        if (! attribute.childAttributes) {
                            return;
                        }

                        attribute.childAttributes.forEach(function (set) {
                            set.selectedValue = null;

                            set.disabled = true;
                        });
                    },

                    clearAttributeSelection (attribute) {
                        if (! attribute) {
                            return;
                        }

                        attribute.selectedValue = null;

                        this.selectedOptionVariant = null;
                    },

                    reloadPrice () {
                        let selectedOptionCount = this.childAttributes.filter(attribute => attribute.selectedValue).length;

                        let finalPrice = document.querySelector('.final-price');

                        let regularPrice = document.querySelector('.regular-price');

                        let priceLabel = document.querySelector('.price-label');

                        let configVariant = this.possibleOptionVariant ? this.config.variant_prices[this.possibleOptionVariant] : null;

                        if (this.childAttributes.length == selectedOptionCount && configVariant) {
                            if (priceLabel) {
                                priceLabel.style.display = 'none';
                            }

                            if (finalPrice && regularPrice) {
                                if (parseFloat(configVariant.regular.price) > parseFloat(configVariant.final.price)) {
                                    regularPrice.style.display = 'block';

                                    finalPrice.innerHTML = configVariant.final.formatted_price;

                                    regularPrice.innerHTML = configVariant.regular.formatted_price;
                                } else {
                                    finalPrice.innerHTML = configVariant.regular.formatted_price;

                                    regularPrice.style.display = 'none';

                                    regularPrice.innerHTML = '';
                                }
                            }

                            this.$emitter.emit('configurable-variant-selected-event', this.possibleOptionVariant);
                        } else {
                            if (priceLabel) {
                                priceLabel.style.display = 'inline-block';
                            }

                            if (finalPrice && regularPrice) {
                                const baseRegular = parseFloat(this.config.regular?.price ?? 0);

                                const baseFinal = parseFloat(this.config.final?.price ?? baseRegular);

                                if (baseFinal < baseRegular) {
                                    regularPrice.style.display = 'block';

                                    regularPrice.innerHTML = this.config.regular.formatted_price;

                                    finalPrice.innerHTML = this.config.final.formatted_price;
                                } else {
                                    regularPrice.style.display = 'none';

                                    regularPrice.innerHTML = '';

                                    finalPrice.innerHTML = this.config.regular.formatted_price;
                                }
                            }

                            this.$emitter.emit('configurable-variant-selected-event', 0);
                        }
                    },

                    reloadImages () {
                        galleryImages.splice(0, galleryImages.length);

                        if (this.possibleOptionVariant && this.config.variant_images[this.possibleOptionVariant]?.length) {
                            this.config.variant_images[this.possibleOptionVariant].forEach(function(image) {
                                galleryImages.push(image);
                            });

                            this.config.variant_videos[this.possibleOptionVariant]?.forEach(function(video) {
                                galleryImages.push(video);
                            });

                            this.initialGalleryImages.forEach(function(image) {
                                if (! galleryImages.some(img => (img.large_image_url && img.large_image_url === image.large_image_url))) {
                                    galleryImages.push(image);
                                }
                            });
                        } else {
                            this.initialGalleryImages.forEach(function(image) {
                                galleryImages.push(image);
                            });
                        }

                        if (this.$parent?.$parent?.$refs?.gallery?.media) {
                            this.$parent.$parent.$refs.gallery.media.images = [...galleryImages];
                        }

                        this.$emitter.emit('configurable-variant-update-images-event', galleryImages);
                    },

                    getSelectedOptionLabel(attribute) {
                        if (! attribute.selectedValue) {
                            return '';
                        }

                        let option = attribute.options?.find(opt => opt.id == attribute.selectedValue);
                        return option && option.id ? option.label : '';
                    },
                }
            });

        </script>
    @endpush

@endif
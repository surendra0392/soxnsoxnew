<x-shop::layouts.account>
    <!-- Page Title -->
    <x-slot:title>
        @lang('shop::app.customers.account.orders.title')
    </x-slot>

    <!-- Breadcrumbs -->
    @if ((core()->getConfigData('general.general.breadcrumbs.shop')))
        @section('breadcrumbs')
            <x-shop::breadcrumbs name="orders" />
        @endSection
    @endif

    <div class="w-full">
        <x-shop::layouts.account.navigation />
    </div>

    <span class="mb-5 mt-2 w-full border-t border-zinc-300 md:hidden"></span>

    <!--Customers logout-->
    @auth('customer')
        <div class="w-full">
            <div class="mx-auto w-full max-w-sm rounded-full border border-[#133b63]/30 bg-white py-2.5 px-5 text-center shadow-sm">
                <x-shop::form
                    method="DELETE"
                    action="{{ route('shop.customer.session.destroy') }}"
                    id="customerLogoutPage"
                />

                <a
                    class="flex items-center justify-center gap-1.5 text-sm font-semibold text-[#133b63] hover:text-[#1d5b8f] transition-colors"
                    href="{{ route('shop.customer.session.destroy') }}"
                    onclick="event.preventDefault(); document.getElementById('customerLogoutPage').submit();"
                >
                    @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                </a>
            </div>
        </div>
    @endauth

</x-shop::layouts.account>

<x-storefront-layout :title="__('Order received')">
    <section class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-20">
        <p class="text-sm font-semibold uppercase tracking-wide text-leaf">{{ __('Order number') }} {{ $order->reference }}</p>
        <h1 class="mt-3 font-display text-4xl font-semibold text-soil sm:text-5xl">{{ __('Order received') }}</h1>
        <p class="mt-4 leading-7 text-soil-soft">
            @if ($order->payment_method === 'cash_on_delivery')
                {{ __('Pay the courier when the eggs arrive.') }}
            @else
                {{ __('We will call you to confirm this order.') }}
            @endif
            {{ __('Free delivery in Novi Sad and the surrounding area.') }}
        </p>

        <div class="mt-8 rounded-3xl border border-soil/10 bg-white p-6">
            <h2 class="font-display text-2xl font-semibold">{{ $order->customer_name }}</h2>
            <p class="mt-2 text-soil-soft">{{ $order->phone }}</p>
            <p class="mt-1 text-soil-soft">{{ $order->address }}</p>
            @if ($order->note)
                <p class="mt-4 leading-7">{{ $order->note }}</p>
            @endif
        </div>

        <ul class="mt-6 divide-y divide-soil/10 rounded-3xl border border-soil/10 bg-white">
            @foreach ($order->items as $item)
                <li class="flex items-center justify-between gap-4 p-6">
                    <div>
                        <p class="font-display text-xl font-semibold">{{ __($item->package_name) }}</p>
                        <p class="mt-1 text-soil-soft">{{ __(':count eggs', ['count' => $item->eggs]) }} · {{ __('Quantity') }} {{ $item->quantity }}</p>
                    </div>
                    <p class="font-display text-2xl font-semibold text-olive">{{ \App\Catalog\EggPackageCatalog::money($item->line_total) }}</p>
                </li>
            @endforeach
        </ul>

        <div class="mt-6 flex items-center justify-between rounded-3xl bg-leaf px-6 py-6 text-cream">
            <p class="font-display text-2xl font-semibold">{{ __('Total') }}</p>
            <p class="font-display text-3xl font-semibold">{{ \App\Catalog\EggPackageCatalog::money($order->total) }}</p>
        </div>
    </section>
</x-storefront-layout>

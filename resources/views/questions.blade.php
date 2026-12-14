<x-storefront-layout :title="__('Questions')">
    <section class="bg-white">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-20" x-data="{ open: null }">
            <div class="reveal-card">
                <h1 class="font-display text-4xl font-semibold text-soil sm:text-5xl">{{ __('Questions') }}</h1>
            </div>
            <div class="mt-8 divide-y divide-soil/10 border-y border-soil/10">
                @foreach ([
                    ['q' => __('Do I need an account?'), 'a' => __('Not for a first request. An account will later keep your address and subscription in one place.')],
                    ['q' => __('Where do you deliver?'), 'a' => __('Delivery is free in Novi Sad and the surrounding area. Farther out, we confirm the address before the eggs leave the farm.')],
                    ['q' => __('How does a subscription work?'), 'a' => __('You pick a box size and a rhythm. You can pause or stop. Checkout for subscriptions is the next part of the shop, not this page.')],
                    ['q' => __('How do I pay?'), 'a' => __('Payment is not live yet. The first orders will be confirmed with the farm, then paid on delivery.')],
                ] as $index => $item)
                    <div class="reveal-card" style="--reveal: {{ $index * 0.08 }}s">
                        <button
                            type="button"
                            class="flex w-full items-center justify-between gap-4 py-4 text-left text-base font-semibold"
                            @click="open = open === {{ $index }} ? null : {{ $index }}"
                            :aria-expanded="(open === {{ $index }}).toString()"
                        >
                            {{ $item['q'] }}
                            <span class="text-olive" aria-hidden="true" x-text="open === {{ $index }} ? '−' : '+'"></span>
                        </button>
                        <p x-show="open === {{ $index }}" x-cloak class="pb-4 leading-7 text-soil-soft">{{ $item['a'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-storefront-layout>

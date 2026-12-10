<x-storefront-layout>
    <section class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-10 sm:gap-10 sm:px-6 sm:py-14 lg:grid-cols-2 lg:px-8 lg:py-16">
        <div class="reveal-card">
            <p class="text-sm font-semibold uppercase tracking-wide text-leaf">{{ __('Free-range eggs') }}</p>
            <h1 class="mt-3 font-display text-4xl font-semibold leading-tight text-soil sm:text-5xl lg:text-6xl">
                {{ __('From our hens to your kitchen.') }}
            </h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-soil-soft sm:text-lg">
                {{ __('Hens on pasture, eggs collected on the farm, and a short trip to your door. Buy a box when you need it, or subscribe and skip the last-minute shop.') }}
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('packages.index') }}" class="btn-olive">{{ __('See packages') }}</a>
                <a href="#subscribe" class="btn-outline">{{ __('See subscriptions') }}</a>
            </div>
        </div>
        <figure class="relative min-h-[22rem] overflow-hidden rounded-3xl shadow-sm ring-1 ring-soil/10 sm:min-h-[28rem]">
            <img
                src="{{ asset('images/hero-eggs.jpg') }}"
                alt="{{ __('A basket of free-range eggs on the table.') }}"
                class="hero-photo absolute inset-0 h-full w-full object-cover object-[center_35%]"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-soil/90 via-soil/35 to-transparent" aria-hidden="true"></div>
            <figcaption class="relative flex min-h-[22rem] flex-col justify-end p-6 text-cream sm:min-h-[28rem] sm:p-8">
                <p class="hero-line hero-line-1 font-display text-2xl font-semibold leading-snug sm:text-3xl">{{ __('Pasture, daylight, and a yolk you can taste.') }}</p>
                <ul class="mt-4 space-y-2 text-sm leading-6 text-cream/90">
                    <li class="hero-line hero-line-2">{{ __('Hens outdoors, not in a cage') }}</li>
                    <li class="hero-line hero-line-3">{{ __('Boxes of 30, 60, or 90') }}</li>
                    <li class="hero-line hero-line-4">{{ __('One-off orders and steady subscriptions') }}</li>
                </ul>
            </figcaption>
        </figure>
    </section>

    <section id="eggs" class="border-y border-soil/10 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="reveal-card max-w-2xl">
            <h2 class="font-display text-3xl font-semibold sm:text-4xl">{{ __('Packages') }}</h2>
            <p class="mt-3 leading-7 text-soil-soft">{{ __('Free delivery in Novi Sad only.') }}</p>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach ($packages as $package)
                <article class="reveal-card flex flex-col rounded-3xl border border-soil/10 bg-cream p-6 shadow-sm" style="--reveal: {{ $loop->index * 0.12 }}s">
                    <p class="text-sm font-semibold text-leaf">{{ __($package['summary']) }}</p>
                    <h3 class="mt-2 font-display text-2xl font-semibold">{{ __($package['name']) }}</h3>
                    <p class="mt-1 text-soil-soft">{{ __(':count eggs', ['count' => $package['eggs']]) }}</p>
                    <p class="mt-6 font-display text-3xl font-semibold text-olive">{{ \App\Catalog\EggPackageCatalog::money($package['price']) }}</p>
                    <a href="{{ route('packages.index', ['package' => $package['id']]) }}" class="btn-olive mt-6">{{ __('Choose this package') }}</a>
                </article>
            @endforeach
        </div>
        </div>
    </section>

    <section id="subscribe" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <article class="rounded-3xl border border-olive/30 bg-cream p-6 sm:p-8 lg:flex lg:items-end lg:justify-between lg:gap-10">
            <div class="reveal-card max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-leaf">{{ __('Subscribe') }}</p>
                <h2 class="mt-2 font-display text-3xl font-semibold">{{ __('Eggs on a rhythm.') }}</h2>
                <p class="mt-4 leading-7 text-soil-soft">{{ __('The same box every week or every other week. Pause when you travel, cancel when you want. Subscription checkout comes in a later step.') }}</p>
            </div>
        </article>
    </section>

    <section id="farm" class="bg-cream-deep">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="reveal-card">
                <h2 class="font-display text-3xl font-semibold sm:text-4xl">{{ __('Why these eggs.') }}</h2>
            </div>
            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <article class="reveal-card rounded-3xl bg-white p-6">
                    <h3 class="font-display text-xl font-semibold">{{ __('Room to be hens') }}</h3>
                    <p class="mt-3 leading-7 text-soil-soft">{{ __('They walk, scratch, and dust-bathe outside. Welfare is the reason the yolks look the way they do.') }}</p>
                </article>
                <article class="reveal-card rounded-3xl bg-white p-6" style="--reveal: 0.12s">
                    <h3 class="font-display text-xl font-semibold">{{ __('Collected on the farm') }}</h3>
                    <p class="mt-3 leading-7 text-soil-soft">{{ __('The box leaves from here, not from a warehouse that mixes flocks you will never meet.') }}</p>
                </article>
                <article class="reveal-card rounded-3xl bg-white p-6" style="--reveal: 0.24s">
                    <h3 class="font-display text-xl font-semibold">{{ __('A person you can call') }}</h3>
                    <p class="mt-3 leading-7 text-soil-soft">{{ __('If a carton arrives short or cracked, you talk to the farm, not a ticket queue.') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="reveal-card">
            <h2 class="font-display text-3xl font-semibold sm:text-4xl">{{ __('How an order works.') }}</h2>
        </div>
        <ol class="mt-8 grid gap-5 md:grid-cols-3">
            <li class="reveal-card rounded-3xl border border-soil/10 bg-white p-6">
                <p class="font-display text-3xl font-semibold text-yolk">01</p>
                <h3 class="mt-3 font-display text-xl font-semibold">{{ __('Choose') }}</h3>
                <p class="mt-2 leading-7 text-soil-soft">{{ __('A one-off box or a subscription rhythm. You see the size before you send anything.') }}</p>
            </li>
            <li class="reveal-card rounded-3xl border border-soil/10 bg-white p-6" style="--reveal: 0.12s">
                <p class="font-display text-3xl font-semibold text-yolk">02</p>
                <h3 class="mt-3 font-display text-xl font-semibold">{{ __('We confirm') }}</h3>
                <p class="mt-2 leading-7 text-soil-soft">{{ __('Address, day, and price are agreed before the hens\' eggs leave the farm.') }}</p>
            </li>
            <li class="reveal-card rounded-3xl border border-soil/10 bg-white p-6" style="--reveal: 0.24s">
                <p class="font-display text-3xl font-semibold text-yolk">03</p>
                <h3 class="mt-3 font-display text-xl font-semibold">{{ __('Set the table') }}</h3>
                <p class="mt-2 leading-7 text-soil-soft">{{ __('The box arrives on the day we promised. Next time, repeat the same choice.') }}</p>
            </li>
        </ol>
    </section>

    <section id="questions" class="border-t border-soil/10 bg-white">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-20" x-data="{ open: null }">
            <div class="reveal-card">
                <h2 class="font-display text-3xl font-semibold sm:text-4xl">{{ __('Questions') }}</h2>
            </div>
            <div class="mt-8 divide-y divide-soil/10 border-y border-soil/10">
                @foreach ([
                    ['q' => __('Do I need an account?'), 'a' => __('Not for a first request. An account will later keep your address and subscription in one place.')],
                    ['q' => __('Where do you deliver?'), 'a' => __('Delivery is free in Novi Sad only. Outside Novi Sad we confirm the address before the eggs leave the farm.')],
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

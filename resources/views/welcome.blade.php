<x-storefront-layout>
    <section class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-10 sm:gap-10 sm:px-6 sm:py-14 lg:grid-cols-2 lg:px-8 lg:py-16">
        <div class="reveal-card">
            <p class="text-sm font-semibold uppercase tracking-wide text-leaf">{{ __('Free-range eggs') }}</p>
            <h1 class="mt-3 font-display text-4xl font-semibold leading-tight text-soil sm:text-5xl lg:text-6xl">
                {{ __('Free-range eggs from hens that live outdoors.') }}
            </h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-soil-soft sm:text-lg">
                {{ __('Our farm is in Gospođinci, where the hens range freely on pasture. Fresh eggs come straight from the farm to your door. Delivery is free in Novi Sad and the surrounding area. Order a box and enjoy the taste of the farm.') }}
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('packages.index') }}" class="btn-olive">{{ __('See packages') }}</a>
                <a href="{{ route('subscribe') }}" class="btn-outline">{{ __('See subscriptions') }}</a>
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

    <section class="border-y border-soil/10 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="reveal-card max-w-2xl">
            <h2 class="font-display text-3xl font-semibold sm:text-4xl">{{ __('Packages') }}</h2>
            <p class="mt-3 leading-7 text-soil-soft">{{ __('Free delivery in Novi Sad and the surrounding area.') }}</p>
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

    <section class="bg-olive-dark text-cream">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="reveal-card flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-xl">
                    <h2 class="font-display text-4xl font-semibold leading-tight sm:text-5xl">{{ __('Three steps to the doorstep.') }}</h2>
                    <p class="mt-4 max-w-md text-sm leading-6 text-cream/80">{{ __('The box leaves the farm once we agree on the address and the day.') }}</p>
                </div>
                <a href="{{ route('packages.index') }}" class="inline-flex w-fit items-center gap-2 border-b border-yolk pb-1 text-sm font-semibold text-cream transition hover:text-yolk">
                    {{ __('Order a box') }}
                    <span aria-hidden="true">→</span>
                </a>
            </div>
            <ol class="mt-12 grid gap-8 border-t border-cream/20 pt-8 md:grid-cols-3 md:gap-0 md:divide-x md:divide-cream/20">
                <li class="reveal-card md:px-8 md:first:pl-0">
                    <div class="flex items-baseline gap-4">
                        <p class="font-display text-3xl font-semibold text-yolk">01</p>
                        <h3 class="font-display text-2xl font-semibold">{{ __('Your box') }}</h3>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-cream/80">{{ __('You choose a box for your household: a smaller one for every day, or a larger one when there are more of you. You see what is coming before you send the order.') }}</p>
                </li>
                <li class="reveal-card md:px-8" style="--reveal: 0.12s">
                    <div class="flex items-baseline gap-4">
                        <p class="font-display text-3xl font-semibold text-yolk">02</p>
                        <h3 class="font-display text-2xl font-semibold">{{ __('Our call') }}</h3>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-cream/80">{{ __('We call before the eggs leave. We arrange the address and the day while the eggs are still on the farm in Gospođinci.') }}</p>
                </li>
                <li class="reveal-card md:px-8 md:pr-0" style="--reveal: 0.24s">
                    <div class="flex items-baseline gap-4">
                        <p class="font-display text-3xl font-semibold text-yolk">03</p>
                        <h3 class="font-display text-2xl font-semibold">{{ __('Your doorstep') }}</h3>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-cream/80">{{ __('The box arrives at the place we agreed. Next time, you can ask for the same package again.') }}</p>
                </li>
            </ol>
        </div>
    </section>

    <x-why-these-eggs />
</x-storefront-layout>

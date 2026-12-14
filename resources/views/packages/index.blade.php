<x-storefront-layout :title="__('Packages')">
    <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="reveal-card max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-wide text-leaf">{{ __('Order once') }}</p>
            <h1 class="mt-3 font-display text-4xl font-semibold text-soil sm:text-5xl">{{ __('Packages') }}</h1>
            <p class="mt-4 leading-7 text-soil-soft">{{ __('Choose a package') }}. {{ __('Free delivery in Novi Sad and the surrounding area.') }}</p>
            <p class="mt-2 leading-7 text-soil-soft">{{ __('Outside that area we confirm delivery before the eggs leave the farm.') }}</p>
        </div>

        <form method="POST" action="{{ route('cart.store') }}" class="mt-10">
            @csrf
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($packages as $package)
                    <label class="block cursor-pointer">
                        <input
                            type="radio"
                            name="package"
                            value="{{ $package['id'] }}"
                            class="peer sr-only"
                            @checked(old('package', $selected) === $package['id'])
                            required
                        >
                        <article class="reveal-card flex h-full flex-col rounded-3xl border border-soil/10 bg-white p-6 shadow-sm transition peer-checked:border-olive peer-checked:ring-2 peer-checked:ring-olive peer-focus-visible:ring-2 peer-focus-visible:ring-olive" style="--reveal: {{ $loop->index * 0.12 }}s">
                            <p class="text-sm font-semibold text-leaf">{{ __($package['summary']) }}</p>
                            <h2 class="mt-2 font-display text-2xl font-semibold">{{ __($package['name']) }}</h2>
                            <p class="mt-1 text-soil-soft">{{ __(':count eggs', ['count' => $package['eggs']]) }}</p>
                            <p class="mt-6 font-display text-3xl font-semibold text-olive">{{ \App\Catalog\EggPackageCatalog::money($package['price']) }}</p>
                            <p class="mt-4 text-sm font-semibold text-olive">{{ __('Free delivery in Novi Sad and the surrounding area.') }}</p>
                        </article>
                    </label>
                @endforeach
            </div>

            @error('package')
                <p class="mt-4 text-sm font-medium text-red-700">{{ $message }}</p>
            @enderror

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="btn-olive">{{ __('Continue to cart') }}</button>
                <a href="{{ route('cart.show') }}" class="btn-outline">{{ __('Cart') }}</a>
            </div>
        </form>
    </section>

    <section class="border-t border-soil/10 bg-cream-deep">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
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
        </div>
    </section>
</x-storefront-layout>

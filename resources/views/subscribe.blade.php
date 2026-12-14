<x-storefront-layout :title="__('Subscription')">
    <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <article class="rounded-3xl border border-olive/30 bg-cream p-6 sm:p-8 lg:flex lg:items-end lg:justify-between lg:gap-10">
            <div class="reveal-card max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-leaf">{{ __('Subscribe') }}</p>
                <h1 class="mt-2 font-display text-4xl font-semibold text-soil sm:text-5xl">{{ __('Eggs on a rhythm.') }}</h1>
                <p class="mt-4 leading-7 text-soil-soft">{{ __('The same box every week or every other week. Pause when you travel, cancel when you want. Subscription checkout comes in a later step.') }}</p>
            </div>
            <a href="{{ route('packages.index') }}" class="btn-olive mt-8 shrink-0 lg:mt-0">{{ __('See packages') }}</a>
        </article>
    </section>
</x-storefront-layout>

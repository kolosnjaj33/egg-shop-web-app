@props(['heading' => 'h2'])

@php
    $titleTag = $heading === 'h1' ? 'h1' : 'h2';
    $cardTag = $heading === 'h1' ? 'h2' : 'h3';
@endphp

<section class="bg-cream-deep">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="reveal-card max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-wide text-leaf">{{ __('The farm') }}</p>
            <{{ $titleTag }} class="mt-3 font-display text-4xl font-semibold text-soil sm:text-5xl">{{ __('Why these eggs.') }}</{{ $titleTag }}>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            <article class="reveal-card h-full rounded-3xl bg-white p-6">
                <{{ $cardTag }} class="font-display text-xl font-semibold">{{ __('Not from a cage') }}</{{ $cardTag }}>
                <p class="mt-3 leading-7 text-soil-soft">{{ __('Our hens have never lived in a cage. They spend the day on the pasture, walking and scratching through the grass, and the night finds them in the henhouse. The eggs in the box come from that flock, not from a battery house.') }}</p>
            </article>
            <article class="reveal-card h-full rounded-3xl bg-white p-6" style="--reveal: 0.12s">
                <{{ $cardTag }} class="font-display text-xl font-semibold">{{ __('Collected on the farm') }}</{{ $cardTag }}>
                <p class="mt-3 leading-7 text-soil-soft">{{ __('We collect the eggs on the farm in Gospođinci, and the box leaves from here the same day. Not from a warehouse that mixes flocks you will never meet.') }}</p>
            </article>
            <article class="reveal-card h-full rounded-3xl bg-white p-6" style="--reveal: 0.24s">
                <{{ $cardTag }} class="font-display text-xl font-semibold">{{ __('Arrives at your doorstep') }}</{{ $cardTag }}>
                <p class="mt-3 leading-7 text-soil-soft">{{ __('Delivery is free in Novi Sad and the surrounding area. The box arrives at your door, and the price on the package is the price you pay. There is no courier fee.') }}</p>
            </article>
        </div>
    </div>
</section>

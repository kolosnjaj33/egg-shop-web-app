<x-storefront-layout :title="$title ?? __('Account')">
    <section class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-20">
        {{ $slot }}
    </section>
</x-storefront-layout>

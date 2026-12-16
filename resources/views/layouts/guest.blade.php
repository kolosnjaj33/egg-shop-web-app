<x-storefront-layout :title="$title ?? __('Farm Eggs')">
    <section @class([
        'mx-auto px-4 py-14 sm:px-6 sm:py-20',
        'max-w-xl' => $wide,
        'max-w-md' => ! $wide,
    ])>
        <div class="rounded-3xl border border-soil/10 bg-white p-6 sm:p-8">
            {{ $slot }}
        </div>
    </section>
</x-storefront-layout>

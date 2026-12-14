<x-storefront-layout :title="__('Cart')">
    <section class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-20">
        <h1 class="font-display text-4xl font-semibold text-soil sm:text-5xl">{{ __('Cart') }}</h1>
        <p class="mt-4 leading-7 text-soil-soft">{{ __('Free delivery in Novi Sad and the surrounding area.') }} {{ __('Outside that area we confirm delivery before the eggs leave the farm.') }}</p>

        @if ($lines === [])
            <div class="mt-10 rounded-3xl border border-soil/10 bg-white p-8">
                <p class="font-display text-2xl font-semibold">{{ __('Your cart is empty.') }}</p>
                <a href="{{ route('packages.index') }}" class="btn-olive mt-6">{{ __('See packages') }}</a>
            </div>
        @else
            <div x-data='cartPage(@json($cartLines), @json(__("RSD")))'>
                <ul class="mt-10 divide-y divide-soil/10 rounded-3xl border border-soil/10 bg-white">
                    @foreach ($lines as $index => $line)
                        <li class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="font-display text-2xl font-semibold">{{ __($line['package']['name']) }}</h2>
                                <p class="mt-1 text-soil-soft">{{ __(':count eggs', ['count' => $line['package']['eggs']]) }}</p>
                                <p class="mt-2 font-display text-2xl font-semibold text-olive" x-text="money(lineTotal(lines[{{ $index }}]))">{{ \App\Catalog\EggPackageCatalog::money($line['line_total']) }}</p>
                            </div>
                            <div class="flex flex-wrap items-end gap-3">
                                <form method="POST" action="{{ route('cart.update', $line['package']['id']) }}" class="flex items-end gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <div>
                                        <label for="quantity-{{ $line['package']['id'] }}" class="block text-sm font-semibold">{{ __('Quantity') }}</label>
                                        <input
                                            id="quantity-{{ $line['package']['id'] }}"
                                            name="quantity"
                                            type="number"
                                            min="1"
                                            max="20"
                                            x-model.number="lines[{{ $index }}].quantity"
                                            @change="$el.form.requestSubmit()"
                                            class="mt-1 w-20 rounded-full border-soil/20 bg-cream px-3 py-2 text-soil focus:border-olive focus:ring-olive"
                                        >
                                    </div>
                                    <button type="submit" class="btn-outline">{{ __('Update') }}</button>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $line['package']['id']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-outline">{{ __('Remove') }}</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6 flex flex-col gap-4 rounded-3xl bg-leaf px-6 py-6 text-cream sm:flex-row sm:items-center sm:justify-between">
                    <p class="font-display text-2xl font-semibold">{{ __('Total') }}</p>
                    <p class="font-display text-3xl font-semibold" x-text="money(grandTotal())">{{ \App\Catalog\EggPackageCatalog::money($total) }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('orders.store') }}" class="mt-10 rounded-3xl border border-soil/10 bg-white p-6 sm:p-8">
                @csrf
                <h2 class="font-display text-3xl font-semibold">{{ __('Place the order') }}</h2>
                <p class="mt-3 leading-7 text-soil-soft">{{ __('No card payment.') }} {{ __('Free delivery in Novi Sad and the surrounding area.') }}</p>

                <div class="mt-6 space-y-5">
                    <div>
                        <label for="customer_name" class="block text-sm font-semibold">{{ __('Name') }}</label>
                        <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" required autocomplete="name" class="mt-1 w-full rounded-2xl border-soil/20 bg-cream px-4 py-3 text-soil focus:border-olive focus:ring-olive">
                        @error('customer_name')
                            <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-semibold">{{ __('Phone') }}</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" class="mt-1 w-full rounded-2xl border-soil/20 bg-cream px-4 py-3 text-soil focus:border-olive focus:ring-olive">
                        @error('phone')
                            <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-semibold">{{ __('Address') }}</label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}" required autocomplete="street-address" class="mt-1 w-full rounded-2xl border-soil/20 bg-cream px-4 py-3 text-soil focus:border-olive focus:ring-olive">
                        @error('address')
                            <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="note" class="block text-sm font-semibold">{{ __('Note') }}</label>
                        <textarea id="note" name="note" rows="3" class="mt-1 w-full rounded-2xl border-soil/20 bg-cream px-4 py-3 text-soil focus:border-olive focus:ring-olive">{{ old('note') }}</textarea>
                        @error('note')
                            <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <fieldset>
                        <legend class="text-sm font-semibold">{{ __('Payment') }}</legend>
                        <div class="mt-3 space-y-3">
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-soil/10 bg-cream p-4">
                                <input type="radio" name="payment_method" value="cash_on_delivery" class="mt-1 text-olive focus:ring-olive" @checked(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery') required>
                                <span>
                                    <span class="block font-semibold">{{ __('Pay on delivery') }}</span>
                                    <span class="mt-1 block text-sm leading-6 text-soil-soft">{{ __('Pay the courier when the eggs arrive.') }}</span>
                                </span>
                            </label>
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-soil/10 bg-cream p-4">
                                <input type="radio" name="payment_method" value="confirm_first" class="mt-1 text-olive focus:ring-olive" @checked(old('payment_method') === 'confirm_first')>
                                <span>
                                    <span class="block font-semibold">{{ __('We will confirm the order') }}</span>
                                    <span class="mt-1 block text-sm leading-6 text-soil-soft">{{ __('We will call you before the eggs leave the farm.') }}</span>
                                </span>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </fieldset>
                </div>

                <button type="submit" class="btn-olive mt-8">{{ __('Place the order') }}</button>
            </form>

            <a href="{{ route('packages.index') }}" class="mt-6 inline-flex text-sm font-semibold text-olive hover:text-olive-dark">{{ __('See packages') }}</a>
        @endif
    </section>
</x-storefront-layout>

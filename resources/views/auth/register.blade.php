<x-guest-layout :title="__('Register')" wide>
    <h1 class="font-display text-3xl font-semibold text-soil">{{ __('Register') }}</h1>
    <p class="mt-2 text-sm leading-6 text-soil-soft">{{ __('Your name, phone, and delivery address stay with the account.') }}</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6">
        @csrf

        <div>
            <x-input-label for="first_name" :value="__('First name')" />
            <x-text-input id="first_name" class="mt-1 block w-full" type="text" name="first_name" :value="old('first_name')" required autofocus autocomplete="given-name" />
            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="last_name" :value="__('Last name')" />
            <x-text-input id="last_name" class="mt-1 block w-full" type="text" name="last_name" :value="old('last_name')" required autocomplete="family-name" />
            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone')" />
            <x-text-input id="phone" class="mt-1 block w-full" type="tel" name="phone" :value="old('phone')" required autocomplete="tel" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="delivery_address" :value="__('Delivery address')" />
            <x-text-input id="delivery_address" class="mt-1 block w-full" type="text" name="delivery_address" :value="old('delivery_address')" required autocomplete="street-address" />
            <x-input-error :messages="$errors->get('delivery_address')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6 flex flex-col gap-3">
            <x-primary-button class="w-full">
                {{ __('Register') }}
            </x-primary-button>
            <a href="{{ route('login') }}" class="btn-outline w-full">{{ __('Already registered?') }}</a>
        </div>
    </form>
</x-guest-layout>

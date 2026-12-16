<x-guest-layout :title="__('Log in')">
    <h1 class="font-display text-3xl font-semibold text-soil">{{ __('Log in') }}</h1>
    <p class="mt-2 text-sm leading-6 text-soil-soft">{{ __('Use the email and password from your account.') }}</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-soil/20 text-olive focus:ring-olive" name="remember">
                <span class="ms-2 text-sm text-soil-soft">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-6 flex flex-col gap-3">
            <x-primary-button class="w-full">
                {{ __('Log in') }}
            </x-primary-button>
            <a href="{{ route('register') }}" class="btn-outline w-full">{{ __('Register') }}</a>
        </div>

        @if (Route::has('password.request'))
            <p class="mt-4 text-center">
                <a class="text-sm font-semibold text-olive hover:text-olive-dark" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>

<x-app-layout :title="__('Account')">
    <h1 class="font-display text-4xl font-semibold text-soil">{{ __('Account') }}</h1>
    <p class="mt-3 leading-7 text-soil-soft">{{ __('You are signed in as :name.', ['name' => Auth::user()->name]) }}</p>

    <div class="mt-8 rounded-3xl border border-soil/10 bg-white p-6 sm:p-8">
        <dl class="space-y-3 text-sm">
            <div>
                <dt class="font-semibold text-soil">{{ __('Email') }}</dt>
                <dd class="mt-1 text-soil-soft">{{ Auth::user()->email }}</dd>
            </div>
            <div>
                <dt class="font-semibold text-soil">{{ __('Phone') }}</dt>
                <dd class="mt-1 text-soil-soft">{{ Auth::user()->phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="font-semibold text-soil">{{ __('Delivery address') }}</dt>
                <dd class="mt-1 text-soil-soft">{{ Auth::user()->delivery_address ?: '—' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('profile.edit') }}" class="btn-olive">{{ __('Profile') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-outline w-full">{{ __('Log Out') }}</button>
            </form>
        </div>
    </div>
</x-app-layout>

<x-app-layout :title="__('Profile')">
    <h1 class="font-display text-4xl font-semibold text-soil">{{ __('Profile') }}</h1>

    <div class="mt-8 space-y-6">
        <div class="rounded-3xl border border-soil/10 bg-white p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-3xl border border-soil/10 bg-white p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-3xl border border-soil/10 bg-white p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>

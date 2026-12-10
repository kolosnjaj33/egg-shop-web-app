<nav {{ $attributes->merge(['class' => 'flex items-center text-xs font-semibold']) }} aria-label="{{ __('Language') }}">
    @foreach (['sr' => 'SR', 'en' => 'EN'] as $code => $label)
        @if (! $loop->first)
            <span class="mx-2 text-soil/30" aria-hidden="true">/</span>
        @endif
        <a
            href="{{ route('locale.switch', $code) }}"
            hreflang="{{ $code }}"
            lang="{{ $code }}"
            @class([
                'inline-block origin-center transition-transform duration-200 hover:scale-110',
                'underline decoration-2 underline-offset-4' => app()->getLocale() === $code,
                'text-olive' => app()->getLocale() === $code,
                'text-soil-soft hover:text-olive' => app()->getLocale() !== $code,
            ])
            @if (app()->getLocale() === $code) aria-current="true" @endif
        >{{ $label }}</a>
    @endforeach
</nav>

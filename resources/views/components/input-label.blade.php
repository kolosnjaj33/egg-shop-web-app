@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-soil']) }}>
    {{ $value ?? $slot }}
</label>

@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-2xl border-soil/15 bg-cream text-soil shadow-none placeholder:text-soil/40 focus:border-olive focus:ring-olive']) }}>

@props(['value', 'variant' => 'default'])

@php
    $darkText = $variant === 'storefront' ? 'dark:text-coal-300' : 'dark:text-slate-300';
@endphp

<label {{ $attributes->merge(['class' => "block font-semibold text-sm text-slate-700 $darkText"]) }}>
    {{ $value ?? $slot }}
</label>

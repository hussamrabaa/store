@props(['variant' => 'default'])

@php
    $palette = $variant === 'storefront'
        ? 'from-brand-800 to-brand-700 shadow-brand-700/20 hover:shadow-brand-700/40 focus:ring-brand-500 dark:focus:ring-offset-coal-950'
        : 'from-indigo-600 to-violet-600 shadow-indigo-600/20 hover:shadow-indigo-600/40 focus:ring-indigo-500';
@endphp

<button {{ $attributes->merge(['type' => 'submit', 'class' => "inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r border border-transparent rounded-xl font-semibold text-sm text-white shadow-lg hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-offset-2 active:brightness-95 transition ease-in-out duration-150 $palette"]) }}>
    {{ $slot }}
</button>

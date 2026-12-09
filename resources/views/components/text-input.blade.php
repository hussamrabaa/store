@props(['disabled' => false, 'variant' => 'default'])

@php
    $focus = $variant === 'storefront'
        ? 'focus:border-brand-500 focus:ring-brand-500 dark:focus:border-champagne-400 dark:focus:ring-champagne-400'
        : 'focus:border-indigo-500 focus:ring-indigo-500';
    $surface = $variant === 'storefront'
        ? 'dark:border-coal-700 dark:bg-coal-900 dark:text-coal-100 dark:placeholder-coal-500'
        : 'dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder-slate-500';
@endphp

<input @disabled($disabled) {{ $attributes->merge(['class' => "border-slate-300 $surface bg-white text-slate-900 placeholder-slate-400 $focus rounded-xl shadow-sm"]) }}>

@props(['variant' => 'default'])

@php
    $palette = $variant === 'storefront'
        ? 'dark:bg-coal-800 dark:border-coal-700 dark:text-coal-200 dark:hover:bg-coal-700 dark:focus:ring-offset-coal-950'
        : 'dark:bg-slate-800 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus:ring-offset-slate-900';
    $ring = $variant === 'storefront' ? 'focus:ring-brand-500' : 'focus:ring-indigo-500';
@endphp

<button {{ $attributes->merge(['type' => 'button', 'class' => "inline-flex items-center justify-center px-4 py-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 $palette $ring"]) }}>
    {{ $slot }}
</button>

@props(['variant' => 'default'])

@php
    $darkClasses = $variant === 'storefront'
        ? 'dark:text-coal-300 dark:hover:bg-coal-800 dark:focus:bg-coal-800'
        : 'dark:text-slate-300 dark:hover:bg-slate-800 dark:focus:bg-slate-800';
@endphp

<a {{ $attributes->merge(['class' => "flex min-h-[44px] w-full items-center px-4 py-2 text-start text-sm leading-5 text-slate-700 $darkClasses hover:bg-slate-50 focus:outline-none focus:bg-slate-50 transition duration-150 ease-in-out"]) }}>{{ $slot }}</a>

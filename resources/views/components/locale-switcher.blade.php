@props(['variant' => 'default'])

@php
    $next = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $label = $next === 'ar' ? 'العربية' : 'English';
    $darkClasses = $variant === 'storefront'
        ? 'dark:border-coal-700 dark:bg-coal-800 dark:text-coal-300 dark:hover:bg-coal-700 dark:hover:text-coal-50'
        : 'dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white';
@endphp

<a
    href="{{ route('locale.switch', $next) }}"
    title="{{ __('Switch language') }}"
    {{ $attributes->merge(['class' => "inline-flex h-11 min-h-[44px] items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 $darkClasses"]) }}
>
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
    </svg>
    <span>{{ $label }}</span>
</a>

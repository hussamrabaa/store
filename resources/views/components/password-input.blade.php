@props(['disabled' => false, 'variant' => 'default'])

@php
    $focus = $variant === 'storefront'
        ? 'focus:border-brand-500 focus:ring-brand-500 dark:focus:border-champagne-400 dark:focus:ring-champagne-400'
        : 'focus:border-indigo-500 focus:ring-indigo-500';
    $surface = $variant === 'storefront'
        ? 'dark:border-coal-700 dark:bg-coal-900 dark:text-coal-100 dark:placeholder-coal-500'
        : 'dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder-slate-500';
    $buttonFocus = $variant === 'storefront' ? 'focus-visible:ring-brand-500' : 'focus-visible:ring-indigo-500';
    $buttonHover = $variant === 'storefront' ? 'dark:hover:text-coal-300' : 'dark:hover:text-slate-300';
@endphp

<div
    class="relative min-w-0"
    x-data="{
        showPassword: false,
        showPasswordLabel: @js(__('Show password')),
        hidePasswordLabel: @js(__('Hide password')),
    }"
>
    <input
        x-bind:type="showPassword ? 'text' : 'password'"
        @disabled($disabled)
        {{ $attributes->except('type')->merge(['class' => "block w-full min-w-0 min-h-[44px] border-slate-300 $surface bg-white text-slate-900 placeholder-slate-400 $focus rounded-xl shadow-sm pe-14"]) }}
    >

    <button
        type="button"
        @click="showPassword = ! showPassword"
        :aria-pressed="showPassword"
        :aria-label="showPassword ? hidePasswordLabel : showPasswordLabel"
        style="touch-action: manipulation;"
        class="absolute inset-y-0 end-0 inline-flex min-h-[44px] min-w-[44px] items-center justify-center px-3 text-slate-400 transition hover:text-slate-600 focus-visible:outline-none focus-visible:ring-2 {{ $buttonFocus }} {{ $buttonHover }}"
    >
        {{-- Eye --}}
        <svg x-show="! showPassword" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>

        {{-- Eye slash --}}
        <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.88 9.88" />
        </svg>
    </button>
</div>

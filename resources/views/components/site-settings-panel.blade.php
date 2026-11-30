{{-- Body of the site-settings panel. Expects to live inside x-data="siteSettings". --}}
@php
    $currentLocale = app()->getLocale();
    $activeClass = 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/20';
    $inactiveClass = 'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700';
@endphp

<div class="w-full px-4 py-3">
    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Site settings') }}</p>

    {{-- Appearance --}}
    <div class="mb-4">
        <p class="mb-1.5 text-sm font-semibold text-slate-900 dark:text-white">{{ __('Appearance') }}</p>
        <div class="grid grid-cols-1 gap-1.5 sm:grid-cols-2">
            <button type="button"
                    @click="setTheme('light')"
                    :aria-pressed="theme === 'light'"
                    :class="theme === 'light' ? '{{ $activeClass }}' : '{{ $inactiveClass }}'"
                    class="inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                {{ __('Light') }}
            </button>
            <button type="button"
                    @click="setTheme('dark')"
                    :aria-pressed="theme === 'dark'"
                    :class="theme === 'dark' ? '{{ $activeClass }}' : '{{ $inactiveClass }}'"
                    class="inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                {{ __('Dark') }}
            </button>
        </div>
    </div>

    {{-- Language --}}
    <div class="mb-4">
        <p class="mb-1.5 text-sm font-semibold text-slate-900 dark:text-white">{{ __('Language') }}</p>
        <div class="grid grid-cols-1 gap-1.5 sm:grid-cols-2">
            <a href="{{ route('locale.switch', 'en') }}"
               :aria-pressed="{{ $currentLocale === 'en' ? 'true' : 'false' }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold transition {{ $currentLocale === 'en' ? $activeClass : $inactiveClass }}">English</a>
            <a href="{{ route('locale.switch', 'ar') }}"
               :aria-pressed="{{ $currentLocale === 'ar' ? 'true' : 'false' }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold transition {{ $currentLocale === 'ar' ? $activeClass : $inactiveClass }}">العربية</a>
        </div>
    </div>

    {{-- Effects: device tilt (always shown; works on phones) --}}
    <div class="mb-1 rounded-lg bg-slate-50 p-3 dark:bg-slate-800/50">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Tilt effect') }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Tilt your phone to move the background.') }}</p>
            </div>
            <button type="button"
                    role="switch"
                    :aria-checked="tilt"
                    @click="toggleTilt()"
                    :aria-label="@js(__('Tilt effect'))"
                    style="touch-action: manipulation;"
                    class="relative inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center">
                <span :class="tilt ? 'bg-indigo-600' : 'bg-slate-300 dark:bg-slate-600'"
                      class="relative h-6 w-11 rounded-full transition">
                    <span class="absolute top-0.5 start-0.5 h-5 w-5 rounded-full bg-white shadow transition"
                          :class="tilt ? 'translate-x-5 rtl:-translate-x-5' : 'translate-x-0'"></span>
                </span>
            </button>
        </div>
        <p x-show="tiltPermissionDenied" x-cloak class="mt-2 text-xs text-red-600 dark:text-red-400">{{ __('Permission needed to use tilt. Check your device settings.') }}</p>
    </div>
</div>

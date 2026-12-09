{{-- Logged-in profile dropdown for the main website header. --}}
@php
    $user = Auth::user();
    $role = $user->role ?? 'user';
    // Store management happens inside the admin area. Admins reach it via the
    // Admin Dashboard; editors go straight to products/orders (no admin dashboard).
    $isEditor = $role === 'editor';
    $isAdmin = $role === 'admin';
@endphp

<x-dropdown align="right" width="48" variant="storefront">
    <x-slot name="trigger">
        <button type="button" class="inline-flex min-h-[44px] items-center gap-2.5 rounded-xl px-2 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 focus:outline-none dark:text-coal-300 dark:hover:bg-coal-800">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-brand-600 text-xs font-bold uppercase text-white shadow-sm">
                {{ \Illuminate\Support\Str::of($user->name)->substr(0, 1) }}
            </span>
            <span class="hidden lg:inline">{{ $user->name }}</span>
            <svg class="h-4 w-4 text-slate-400 dark:text-coal-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
    </x-slot>

    <x-slot name="content">
        <div class="border-b border-slate-100 px-4 py-3 dark:border-coal-800">
            <p class="truncate text-sm font-semibold text-slate-900 dark:text-coal-50">{{ $user->name }}</p>
            <p class="truncate text-xs text-slate-500 dark:text-coal-400">{{ $user->email }}</p>
        </div>

        <x-dropdown-link variant="storefront" :href="route('dashboard')">
            {{ __('My account') }}
        </x-dropdown-link>
        <x-dropdown-link variant="storefront" :href="route('dashboard.orders.index')">
            {{ __('My orders') }}
        </x-dropdown-link>
        <x-dropdown-link variant="storefront" :href="route('profile.edit')">
            {{ __('Profile') }}
        </x-dropdown-link>
        <x-dropdown-link variant="storefront" :href="route('settings')">
            {{ __('Site settings') }}
        </x-dropdown-link>

        @if ($isEditor)
            <div class="border-t border-slate-100 dark:border-coal-800"></div>
            <x-dropdown-link variant="storefront" :href="route('admin.products.index')">
                {{ __('Manage products') }}
            </x-dropdown-link>
            <x-dropdown-link variant="storefront" :href="route('admin.orders.index')">
                {{ __('Manage orders') }}
            </x-dropdown-link>
        @endif

        @if ($isAdmin)
            <div class="border-t border-slate-100 dark:border-coal-800"></div>
            <x-dropdown-link variant="storefront" :href="route('admin.dashboard')">
                {{ __('Admin Dashboard') }}
            </x-dropdown-link>
        @endif

        <div class="border-t border-slate-100 dark:border-coal-800"></div>

        <!-- Authentication -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-dropdown-link variant="storefront" :href="route('logout')"
                    onclick="event.preventDefault();
                                this.closest('form').submit();">
                {{ __('Log Out') }}
            </x-dropdown-link>
        </form>
    </x-slot>
</x-dropdown>

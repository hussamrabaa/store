{{-- Logged-in account links for the mobile menu. --}}
@php
    $user = Auth::user();
    $role = $user->role ?? 'user';
    // Store management happens inside the admin area. Admins reach it via the
    // Admin Dashboard; editors go straight to products/orders (no admin dashboard).
    $isEditor = $role === 'editor';
    $isAdmin = $role === 'admin';
@endphp

<div class="flex items-center gap-3 px-3 py-2">
    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 text-sm font-bold uppercase text-white shadow-sm">
        {{ \Illuminate\Support\Str::of($user->name)->substr(0, 1) }}
    </span>
    <div class="min-w-0">
        <div class="truncate font-semibold text-base text-slate-900 dark:text-white">{{ $user->name }}</div>
        <div class="truncate text-sm text-slate-500 dark:text-slate-400">{{ $user->email }}</div>
    </div>
</div>

<a href="{{ route('dashboard') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('My account') }}</a>
<a href="{{ route('dashboard.orders.index') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('My orders') }}</a>
<a href="{{ route('profile.edit') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Profile') }}</a>
<a href="{{ route('settings') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Site settings') }}</a>

@if ($isEditor)
    <a href="{{ route('admin.products.index') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Manage products') }}</a>
    <a href="{{ route('admin.orders.index') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Manage orders') }}</a>
@endif

@if ($isAdmin)
    <a href="{{ route('admin.dashboard') }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Admin Dashboard') }}</a>
@endif

<!-- Authentication -->
<form method="POST" action="{{ route('logout') }}">
    @csrf

    <a href="{{ route('logout') }}"
            onclick="event.preventDefault();
                        this.closest('form').submit();"
            class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Log Out') }}</a>
</form>

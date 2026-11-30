<x-storefront-layout :title="__('My account')">
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    {{ __('My account') }}
                </h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    {{ __('Welcome back, :name', ['name' => $user->name]) }}
                </p>
            </div>

            <x-account-nav active="dashboard" />

            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 p-8 shadow-xl shadow-indigo-600/20 sm:p-10">
                <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
                <div class="relative">
                    <div class="flex flex-wrap items-center gap-3">
                        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-100">{{ __("You're all set") }}</p>
                        <span class="inline-flex items-center rounded-full bg-white/20 px-2.5 py-1 text-xs font-semibold text-white ring-1 ring-inset ring-white/30">
                            {{ __(ucfirst($user->role ?? 'user')) }}
                        </span>
                    </div>
                    <h3 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">{{ __("You're logged in!") }}</h3>
                    <p class="mt-2 max-w-xl text-indigo-100">{{ __('Manage your orders, profile and account from the list below.') }}</p>
                </div>
            </div>

            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Your account') }}</h3>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <a href="{{ route('dashboard.orders.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/40">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600 dark:bg-sky-500/15 dark:text-sky-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5.25H6.75A2.25 2.25 0 014.5 19V5.25A2.25 2.25 0 016.75 3h7.5l4.5 4.5v11.25A2.25 2.25 0 0116.5 21z" />
                        </svg>
                    </span>
                    <h4 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ __('Track orders') }}</h4>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('See order history and follow delivery status.') }}</p>
                    <p class="mt-3 text-sm font-semibold text-sky-600 dark:text-sky-400">
                        {{ __('Orders') }}: {{ $ordersCount }}
                    </p>
                    @if ($latestOrder)
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            {{ __('Latest:') }} {{ $latestOrder->number }} · {{ __($latestOrder->statusLabel()) }}
                        </p>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/40">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </span>
                    <h4 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ __('Your profile') }}</h4>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('View your name, email and account details.') }}</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/40">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487z" />
                        </svg>
                    </span>
                    <h4 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ __('Edit information') }}</h4>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Update your name, email and password.') }}</p>
                </a>

                <a href="{{ route('home') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/40">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3.75m0 0l-3.75-3.75M17.25 12.75l3.75-3.75M21 12.75H13.5m4.5-6v-3.375c0-.621-.504-1.125-1.125-1.125h-9.75C7.004 2.25 6.5 2.754 6.5 3.375v9.75M3.75 21h9.75" />
                        </svg>
                    </span>
                    <h4 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ __('View storefront') }}</h4>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('See how your store looks to customers.') }}</p>
                </a>
            </div>
        </div>
    </div>
</x-storefront-layout>

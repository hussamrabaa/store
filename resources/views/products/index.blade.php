<x-storefront-layout :title="__('All products')">
    @php
        $hasProducts = $products->isNotEmpty();
        $priceRange = $hasProducts
            ? '$'.number_format((float) $stats['minPrice'], 2).' – $'.number_format((float) $stats['maxPrice'], 2)
            : '—';
        $averagePrice = $hasProducts ? '$'.number_format((float) $stats['averagePrice'], 2) : '—';
        $newestArrival = $stats['newest'] ? $stats['newest']->format('M j, Y') : '—';
    @endphp

    <!-- Page hero -->
    <section class="mesh border-b border-slate-100 dark:border-coal-800">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <nav class="flex items-center gap-2 text-sm text-slate-500 dark:text-coal-400" aria-label="{{ __('Breadcrumb') }}">
                <a href="{{ route('home') }}" class="transition hover:text-brand-700 dark:hover:text-champagne-400">{{ __('Home') }}</a>
                <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="font-medium text-slate-700 dark:text-coal-200">{{ __('All products') }}</span>
            </nav>

            <div class="mt-6 flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
                <div class="max-w-2xl animate-fade-up">
                    <span class="text-sm font-semibold uppercase tracking-widest text-brand-700 dark:text-champagne-400">{{ __('Our collection') }}</span>
                    <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-coal-50 sm:text-5xl">
                        {{ __('All products') }}
                    </h1>
                    <p class="mt-4 text-lg text-slate-600 dark:text-coal-400">{{ __('Browse every piece in our collection. Timeless style, fair prices, and quality made to last.') }}</p>
                </div>
            </div>

            <!-- Catalog stats -->
            <dl class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm backdrop-blur dark:border-coal-800 dark:bg-coal-900/70">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-coal-400">
                        <svg class="h-4 w-4 shrink-0 text-brand-500 dark:text-champagne-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12A1.125 1.125 0 0119.5 21.75h-15a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.764 7.5h12.472a1.125 1.125 0 011.12 1.007z" />
                        </svg>
                        <span>{{ __('Products') }}</span>
                    </dt>
                    <dd class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-coal-50">{{ $stats['count'] }}</dd>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm backdrop-blur dark:border-coal-800 dark:bg-coal-900/70">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-coal-400">
                        <svg class="h-4 w-4 shrink-0 text-brand-500 dark:text-champagne-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                        <span>{{ __('Price range') }}</span>
                    </dt>
                    <dd class="mt-2 text-lg font-extrabold leading-tight text-slate-900 dark:text-coal-50">{{ $priceRange }}</dd>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm backdrop-blur dark:border-coal-800 dark:bg-coal-900/70">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-coal-400">
                        <svg class="h-4 w-4 shrink-0 text-brand-500 dark:text-champagne-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        <span>{{ __('Average price') }}</span>
                    </dt>
                    <dd class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-coal-50">{{ $averagePrice }}</dd>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm backdrop-blur dark:border-coal-800 dark:bg-coal-900/70">
                    <dt class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-coal-400">
                        <svg class="h-4 w-4 shrink-0 text-brand-500 dark:text-champagne-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ __('Newest arrival') }}</span>
                    </dt>
                    <dd class="mt-2 text-lg font-extrabold leading-tight text-slate-900 dark:text-coal-50">{{ $newestArrival }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="bg-slate-50/80 py-12 dark:bg-coal-900/80 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" x-data="{ q: '', names: @js($products->pluck('name')->map(fn ($name) => \Illuminate\Support\Str::lower($name))->values()) }">
            <!-- Toolbar -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <label class="relative block w-full max-w-md">
                    <span class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-4 text-slate-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.6-4.4a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </span>
                    <input x-model="q" type="search" placeholder="{{ __('Search products...') }}"
                           class="h-12 w-full rounded-xl border border-slate-200 bg-white ps-11 pe-4 text-sm text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-brand-500 focus:ring-brand-500 dark:focus:border-champagne-400 dark:focus:ring-champagne-400 dark:border-coal-700 dark:bg-coal-950 dark:text-coal-200">
                </label>

                <a href="{{ route('pages.why-us') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 dark:border-coal-700 dark:bg-coal-900 dark:text-coal-200 dark:hover:bg-coal-800">
                    {{ __('Why choose us') }}
                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            @if ($products->isEmpty())
                <div class="mt-12 flex flex-col items-center justify-center rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center dark:border-coal-700 dark:bg-coal-950">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-700 dark:bg-champagne-400/15 dark:text-champagne-400">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12A1.125 1.125 0 0119.5 21.75h-15a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.764 7.5h12.472a1.125 1.125 0 011.12 1.007z" />
                        </svg>
                    </span>
                    <h3 class="mt-5 text-xl font-bold text-slate-900 dark:text-coal-50">{{ __('No products yet') }}</h3>
                    <p class="mt-2 max-w-sm text-slate-600 dark:text-coal-400">{{ __('Our collection is being prepared. Please check back soon for new arrivals.') }}</p>
                </div>
            @else
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" filterable />
                    @endforeach
                </div>

                <div x-show="q !== '' && !names.some(n => n.includes(q.toLowerCase()))" x-cloak class="mt-12 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center dark:border-coal-700 dark:bg-coal-950">
                    <p class="text-slate-600 dark:text-coal-400">{{ __('No products match your search.') }}</p>
                </div>
            @endif
        </div>
    </section>
</x-storefront-layout>

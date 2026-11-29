<x-storefront-layout :title="__('Page not found')">
    <!-- Hero -->
    <section class="mesh relative overflow-hidden border-b border-slate-100 dark:border-slate-800">
        <div class="grid-pattern pointer-events-none absolute inset-0 opacity-50 dark:opacity-20" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-3xl px-4 py-20 text-center sm:px-6 sm:py-28 lg:px-8">
            <div class="animate-fade-up">
                <span class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-indigo-600 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-400">
                    {{ __('Page not found') }}
                </span>

                <p class="text-gradient mt-6 text-8xl font-extrabold leading-none tracking-tight sm:text-9xl" aria-hidden="true">404</p>

                <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                    {{ __("We can't find that page") }}
                </h1>

                <p class="mx-auto mt-4 max-w-xl text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                    {{ __("Sorry, we couldn't find the page you're looking for. It may have been moved, renamed, or removed.") }}
                </p>

                <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:shadow-indigo-600/40 hover:brightness-110">
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                        {{ __('Back to home') }}
                    </a>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12A1.125 1.125 0 0119.5 21.75h-15a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.764 7.5h12.472a1.125 1.125 0 011.12 1.007z" />
                        </svg>
                        {{ __('Browse products') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular pages -->
    <section class="py-14 sm:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-center text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Popular pages') }}</h2>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <a href="{{ route('products.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-500/40">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('All products') }}</p>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Browse every piece in our collection.') }}</p>
                    <span class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-indigo-600 transition group-hover:gap-2 dark:text-indigo-400">
                        {{ __('Shop') }}
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </span>
                </a>

                <a href="{{ route('pages.why-us') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-500/40">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Why us') }}</p>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Our promise, quality, and what makes us different.') }}</p>
                    <span class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-indigo-600 transition group-hover:gap-2 dark:text-indigo-400">
                        {{ __('Learn more') }}
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </span>
                </a>

                <a href="{{ route('pages.contact') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-500/40">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Contact us') }}</p>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Need help finding something? We are here for you.') }}</p>
                    <span class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-indigo-600 transition group-hover:gap-2 dark:text-indigo-400">
                        {{ __('Get in touch') }}
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </section>
</x-storefront-layout>

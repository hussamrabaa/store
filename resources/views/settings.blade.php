<x-storefront-layout :title="__('Site settings')">
    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Site settings') }}</h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Choose your appearance, language, and phone effects.') }}</p>
            </div>

            <div x-data="siteSettings" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <x-site-settings-panel />
            </div>
        </div>
    </div>
</x-storefront-layout>

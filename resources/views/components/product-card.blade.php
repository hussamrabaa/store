@props([
    'product',
    'href' => null,
    'filterable' => false,
])

@php
    $href = $href ?: route('products.show', $product);
@endphp

<article x-data="{ added: false }"
         @if ($filterable)
             x-show="q === '' || @js(\Illuminate\Support\Str::lower($product->name)).includes(q.toLowerCase())"
         @endif
         {{ $attributes->class([
             'group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-950 dark:hover:shadow-black/40',
         ]) }}>
    <x-product-media :product="$product" :href="$href">
        <span class="absolute start-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-emerald-700 shadow-sm backdrop-blur dark:bg-slate-900/90 dark:text-emerald-400">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            {{ __('In stock') }}
        </span>
    </x-product-media>

    <div class="flex flex-1 flex-col p-5">
        <a href="{{ $href }}" class="text-lg font-bold text-slate-900 transition hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">{{ $product->name }}</a>
        <p class="mt-1.5 line-clamp-2 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $product->description }}</p>

        @if ($product->hasSizes())
            <div class="mt-3 flex flex-wrap gap-1">
                @foreach ($product->availableSizes() as $size)
                    <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $size }}</span>
                @endforeach
            </div>
        @endif

        <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
            <span class="text-xl font-extrabold text-slate-900 dark:text-white">${{ number_format((float) $product->price, 2) }}</span>

            @if ($product->hasSizes())
                <a href="{{ $href }}"
                   class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-100 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:hover:bg-indigo-500/20">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    {{ __('Select size') }}
                </a>
            @else
                <button type="button"
                        data-cart-add
                        data-cart-image="{{ $product->image ? asset($product->image) : '' }}"
                        @click="$store.cart.add({ id: {{ $product->id }}, name: @js($product->name), price: {{ (float) $product->price }}, image: @js($product->image ? asset($product->image) : null) }); added = true; setTimeout(() => added = false, 1500)"
                        :class="added && 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300'"
                        :aria-label="added ? @js(__('Added to cart')) : @js(__('Add to cart'))"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-100 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:hover:bg-indigo-500/20">
                    <svg x-show="!added" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                    <svg x-show="added" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span x-text="added ? @js(__('Added')) : @js(__('Add'))"></span>
                </button>
            @endif
        </div>
    </div>
</article>

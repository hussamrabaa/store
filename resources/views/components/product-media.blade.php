@props([
    'product',
    'padding' => 'p-4',
    'imageClass' => 'transition duration-500 group-hover:scale-105',
    'href' => null,
])

@php
    $backgroundService = app(\App\Services\ProductBackground::class);
    $background = $backgroundService->resolve($product);
    $backgroundStyle = $backgroundService->styleFor($background);
    $hasCustomBackground = $background['type'] !== \App\Models\SiteSetting::BACKGROUND_NONE;

    $isCutout = (bool) $product->background_removed;
    $studio = $isCutout && ! $hasCustomBackground;
    $showBlur = ! $isCutout && ! $hasCustomBackground;
    $mediaPadding = $studio ? 'p-5' : $padding;
    $cutoutShadow = 'drop-shadow-[0_18px_22px_rgba(15,23,42,0.22)] dark:drop-shadow-[0_20px_28px_rgba(0,0,0,0.65)]';
@endphp

<div {{ $attributes->class([
        'relative aspect-square overflow-hidden',
        'product-stage' => $studio,
        'bg-slate-100 dark:bg-slate-800' => ! $studio,
    ]) }}
     @if ($backgroundStyle) style="{{ $backgroundStyle }}" @endif>
    @if ($product->image)
        @if ($showBlur)
            <img src="{{ asset($product->image) }}" alt="" aria-hidden="true"
                 class="absolute inset-0 h-full w-full scale-110 object-cover opacity-40 blur-2xl">
        @endif

        @if ($studio)
            <span aria-hidden="true"
                  class="pointer-events-none absolute inset-x-[20%] bottom-[9%] h-[9%] rounded-[50%] bg-slate-900/15 blur-xl transition duration-500 group-hover:scale-105 dark:bg-black/50"></span>
        @endif

        @if ($href)
            <a href="{{ $href }}" class="relative block h-full w-full">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                     class="h-full w-full object-contain {{ $mediaPadding }} {{ $imageClass }} @if ($studio) {{ $cutoutShadow }} @endif">
            </a>
        @else
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                 class="relative h-full w-full object-contain {{ $mediaPadding }} {{ $imageClass }} @if ($studio) {{ $cutoutShadow }} @endif">
        @endif
    @else
        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 dark:from-slate-800 dark:to-slate-700 dark:text-slate-500">
            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
        </div>
    @endif

    {{ $slot }}
</div>

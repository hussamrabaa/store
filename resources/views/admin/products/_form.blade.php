@php
    $product = $product ?? null;

    $backgroundService = app(\App\Services\ProductBackground::class);
    $defaultBackground = $backgroundService->default();
    $selectedBackgroundType = old('background_type', $product?->background_type ?? \App\Models\Product::BACKGROUND_DEFAULT);

    $imageEditorConfig = [
        'backgroundRemoved' => (bool) old('background_removed', $product?->background_removed ?? false),
        'existingImage' => $product?->image ? asset($product->image) : null,
        'existingOriginal' => $product?->image_original ? asset($product->image_original) : null,
        'defaultType' => $defaultBackground['type'],
        'defaultColor' => $defaultBackground['type'] === 'color' ? $defaultBackground['value'] : null,
        'defaultImage' => $defaultBackground['type'] === 'image' && filled($defaultBackground['value'])
            ? asset($defaultBackground['value'])
            : null,
        'bgType' => $selectedBackgroundType,
        'bgColor' => old('background_color', $product?->background_color ?: '#f1f5f9'),
        'bgImage' => $product?->background_image ? asset($product->background_image) : null,
        'messages' => [
            'tooLarge' => __('The processed image is too large. Try a smaller photo.'),
            'encode' => __('Could not process this image in the browser.'),
            'browser' => __('Your browser cannot apply the processed image automatically. The original will be uploaded.'),
            'color' => __('Could not read that color.'),
        ],
    ];
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5"
      x-data="productImage(@js($imageEditorConfig))">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 p-5 dark:border-slate-800">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                    {{ __('English') }}
                </span>
                <span class="text-xs text-slate-500 dark:text-slate-400">{{ __('Shown when the store is viewed in English.') }}</span>
            </div>

            <div class="space-y-4">
                <div>
                    <x-input-label for="name_en" :value="__('Name')" />
                    <x-text-input id="name_en" name="name_en" type="text" class="mt-1.5 block w-full"
                                  :value="old('name_en', $product->name_en ?? '')" />
                    <x-input-error :messages="$errors->get('name_en')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description_en" :value="__('Description')" />
                    <textarea id="description_en" name="description_en" rows="4"
                              class="mt-1.5 block w-full border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder-slate-500">{{ old('description_en', $product->description_en ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('description_en')" class="mt-2" />
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 p-5 dark:border-slate-800">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold tracking-wide text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                    العربية
                </span>
                <span class="text-xs text-slate-500 dark:text-slate-400">{{ __('Shown when the store is viewed in Arabic.') }}</span>
            </div>

            <div class="space-y-4">
                <div>
                    <x-input-label for="name_ar" :value="__('Name')" />
                    <x-text-input id="name_ar" name="name_ar" type="text" dir="rtl" class="mt-1.5 block w-full"
                                  :value="old('name_ar', $product->name_ar ?? '')" />
                    <x-input-error :messages="$errors->get('name_ar')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description_ar" :value="__('Description')" />
                    <textarea id="description_ar" name="description_ar" rows="4" dir="rtl"
                              class="mt-1.5 block w-full border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder-slate-500">{{ old('description_ar', $product->description_ar ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
            </div>
        </section>
    </div>

    <p class="rounded-xl bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
        {{ __('Leave one language empty and it will be translated automatically when you save.') }}
    </p>

    @isset($product)
        <fieldset class="rounded-xl border border-slate-200 p-5 dark:border-slate-800">
            <legend class="px-1 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ __('Translations') }}</legend>

            <div class="mt-3 space-y-2">
                <label class="flex items-start gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                    <input type="checkbox" name="retranslate_ar" value="1" @checked(old('retranslate_ar'))
                           class="mt-0.5 rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900">
                    <span>{{ __('Re-translate Arabic from English') }}</span>
                </label>

                <label class="flex items-start gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                    <input type="checkbox" name="retranslate_en" value="1" @checked(old('retranslate_en'))
                           class="mt-0.5 rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900">
                    <span>{{ __('Re-translate English from Arabic') }}</span>
                </label>
            </div>

            <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                {{ __('Leave both unchecked to keep your manual translations. Checked languages are overwritten when you save.') }}
            </p>

            <x-input-error :messages="$errors->get('retranslate_ar')" class="mt-2" />
            <x-input-error :messages="$errors->get('retranslate_en')" class="mt-2" />
        </fieldset>
    @endisset

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <x-input-label for="price" :value="__('Price')" />
            <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1.5 block w-full"
                          :value="old('price', $product->price ?? '')" required />
            <x-input-error :messages="$errors->get('price')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="status" :value="__('Visibility')" />
            <select id="status" name="status" required
                    class="mt-1.5 block w-full border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                @foreach (\App\Models\Product::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $product->status ?? \App\Models\Product::STATUS_PUBLIC) === $value)>{{ __($label) }}</option>
                @endforeach
            </select>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">{{ __('Public products are visible in the store. Private and draft products are hidden.') }}</p>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>

        <div class="space-y-3 rounded-xl border border-slate-200 p-5 dark:border-slate-800 sm:col-span-2">
            <div>
                <x-input-label :value="__('Sizes')" />
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Choose the sizes this product is available in. Leave every size unchecked if the product has no sizes.') }}</p>
            </div>

            @php
                $selectedSizes = (array) old('sizes', $product->sizes ?? []);
                $sizeErrors = collect($errors->getMessages())
                    ->filter(fn ($messages, $key): bool => $key === 'sizes' || str_starts_with((string) $key, 'sizes.'))
                    ->flatten()
                    ->all();
            @endphp

            <div class="flex flex-wrap gap-2">
                @foreach (\App\Models\Product::STANDARD_SIZES as $size)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="sizes[]" value="{{ $size }}" class="peer sr-only" @checked(in_array($size, $selectedSizes, true))>
                        <span class="inline-flex min-w-12 items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-500 dark:border-slate-700 dark:text-slate-300 dark:hover:border-slate-600 dark:peer-checked:bg-indigo-500/10 dark:peer-checked:text-indigo-300">{{ $size }}</span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$sizeErrors" class="mt-2" />
        </div>

        <div class="space-y-5 rounded-xl border border-slate-200 p-5 dark:border-slate-800 sm:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <x-input-label for="image" :value="__('Product image')" />
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('JPG, PNG or WEBP up to 4 MB. Photos on a plain background work best.') }}</p>
                </div>
                <span x-show="removed" x-cloak class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {{ __('Background removed') }}
                </span>
            </div>

            <input id="image" x-ref="imageInput" name="image" type="file" accept="image/*" @change="onFileSelected($event)"
                   class="block w-full text-sm text-slate-600 file:me-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:text-slate-300 dark:file:bg-indigo-500/15 dark:file:text-indigo-300 dark:hover:file:bg-indigo-500/25" @if (! isset($product)) required @endif>
            <input type="file" name="image_original" x-ref="originalInput" accept="image/*" class="hidden" aria-hidden="true" tabindex="-1">
            <input type="hidden" name="background_removed" :value="removed ? 1 : 0">
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
            <x-input-error :messages="$errors->get('image_original')" class="mt-2" />

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Original') }}</p>
                    <div class="relative aspect-square overflow-hidden rounded-xl border border-slate-200 bg-slate-100 dark:border-slate-700 dark:bg-slate-800">
                        <img x-show="originalPreviewUrl" :src="originalPreviewUrl" alt=""
                             @click="pickColorAt($event)"
                             :class="picking ? 'cursor-crosshair' : 'cursor-default'"
                             class="h-full w-full object-contain p-3">
                        <div x-show="!originalPreviewUrl" x-cloak class="flex h-full w-full items-center justify-center px-4 text-center text-xs text-slate-400 dark:text-slate-500">
                            {{ __('Select an image to start') }}
                        </div>
                    </div>
                </div>

                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Preview') }}</p>
                    <div class="relative aspect-square overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700" :style="backgroundStyle">
                        <img x-show="previewUrl" :src="previewUrl" alt="" class="relative h-full w-full object-contain p-3">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                    <input type="checkbox" x-model="autoRemove"
                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-950">
                    {{ __('Remove automatically') }}
                </label>

                <button type="button" @click="process()" :disabled="!originalPreviewUrl || busy"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-50">
                    {{ __('Remove background') }}
                </button>

                <button type="button" @click="picking = !picking" :disabled="!originalPreviewUrl"
                        class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-2 text-xs font-semibold transition disabled:cursor-not-allowed disabled:opacity-50"
                        :class="picking ? 'border-indigo-500 bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300' : 'border-slate-200 text-slate-700 hover:border-slate-300 dark:border-slate-700 dark:text-slate-300'">
                    {{ __('Pick background color') }}
                </button>

                <button type="button" @click="restoreOriginal()" x-show="removed" x-cloak
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-300 dark:border-slate-700 dark:text-slate-300">
                    {{ __('Reset') }}
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-3" x-show="originalPreviewUrl">
                <label for="tolerance" class="text-xs font-semibold text-slate-600 dark:text-slate-400">{{ __('Tolerance') }}</label>
                <input id="tolerance" type="range" min="5" max="90" step="1" x-model.number="tolerance" @input="queueProcess()"
                       class="h-1.5 w-40 cursor-pointer accent-indigo-600">
                <span class="text-xs tabular-nums text-slate-500 dark:text-slate-400" x-text="tolerance"></span>
                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-400">
                    <input type="checkbox" x-model="feather" @change="queueProcess()"
                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-950">
                    {{ __('Smooth edges') }}
                </label>
            </div>

            <p x-show="pickedHex" x-cloak class="text-xs text-slate-500 dark:text-slate-400">
                {{ __('Picked color') }}: <span class="font-mono font-semibold" x-text="pickedHex"></span>
            </p>
            <p x-show="busy" x-cloak class="text-xs font-medium text-indigo-600 dark:text-indigo-400">{{ __('Processing image...') }}</p>
            <p x-show="error" x-cloak class="text-xs font-medium text-red-600 dark:text-red-400" x-text="error"></p>
            <p x-show="warning" x-cloak class="text-xs font-medium text-amber-600 dark:text-amber-400" x-text="warning"></p>

            @if ($product?->image_original)
                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" @click="reEditOriginal()"
                            class="text-xs font-semibold text-indigo-600 transition hover:text-indigo-500 dark:text-indigo-400">
                        {{ __('Re-edit the original photo') }}
                    </button>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                        <input type="checkbox" name="restore_original" value="1" x-ref="restoreOriginalInput"
                               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-950">
                        {{ __('Use the original photo when saving') }}
                    </label>
                </div>
            @endif
        </div>

        <div class="space-y-4 rounded-xl border border-slate-200 p-5 dark:border-slate-800 sm:col-span-2">
            <div>
                <x-input-label :value="__('Background')" />
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Shown behind this product on cards and its page.') }}</p>
            </div>

            <div class="grid gap-2 sm:grid-cols-3">
                @foreach ([\App\Models\Product::BACKGROUND_DEFAULT => __('Use store default'), \App\Models\Product::BACKGROUND_COLOR => __('Solid color'), \App\Models\Product::BACKGROUND_IMAGE => __('Image')] as $value => $label)
                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-2.5 text-sm font-semibold transition"
                           :class="bgType === @js($value)
                               ? 'border-indigo-500 bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                               : 'border-slate-200 text-slate-700 hover:border-slate-300 dark:border-slate-700 dark:text-slate-300 dark:hover:border-slate-600'">
                        <input type="radio" name="background_type" value="{{ $value }}" x-model="bgType"
                               class="border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-950">
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('background_type')" class="mt-2" />

            <div x-show="bgType === 'color'" x-cloak class="flex items-center gap-3">
                <input type="color" name="background_color" x-model="bgColor"
                       class="h-10 w-14 cursor-pointer rounded-lg border border-slate-300 bg-white p-1 dark:border-slate-700 dark:bg-slate-950">
                <span class="text-sm font-medium text-slate-600 dark:text-slate-300" x-text="bgColor"></span>
            </div>
            <x-input-error :messages="$errors->get('background_color')" class="mt-2" />

            <div x-show="bgType === 'image'" x-cloak class="space-y-3">
                @if ($product?->background_image)
                    <div class="flex items-center gap-3">
                        <img src="{{ asset($product->background_image) }}" alt=""
                             class="h-16 w-16 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                            <input type="checkbox" name="remove_background_image" value="1"
                                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-950">
                            {{ __('Remove background image') }}
                        </label>
                    </div>
                @endif

                <input type="file" name="background_image" accept="image/*" @change="onBackgroundSelected($event)"
                       class="block w-full text-sm text-slate-600 file:me-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:text-slate-300 dark:file:bg-indigo-500/15 dark:file:text-indigo-300 dark:hover:file:bg-indigo-500/25">
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('JPG, PNG or WEBP up to 4 MB. Shown with cover, so the edges may be cropped.') }}</p>
                <x-input-error :messages="$errors->get('background_image')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 border-t border-slate-100 pt-5 dark:border-slate-800">
        <x-primary-button>{{ $submit }}</x-primary-button>
        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
            {{ __('Cancel') }}
        </a>
    </div>
</form>

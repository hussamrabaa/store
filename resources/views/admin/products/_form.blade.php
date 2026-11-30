<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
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

        <div>
            <x-input-label for="image" :value="__('Image')" />
            @isset($product)
                @if ($product->image)
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                         class="mt-2 h-20 w-20 rounded-xl bg-white object-contain p-1 ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-700">
                @endif
            @endisset
            <input id="image" name="image" type="file" accept="image/*"
                   class="mt-2 block w-full text-sm text-slate-600 file:me-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:text-slate-300 dark:file:bg-indigo-500/15 dark:file:text-indigo-300 dark:hover:file:bg-indigo-500/25" @if (! isset($product)) required @endif>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">{{ __('JPG, PNG or WEBP. Max 2 MB.') }}</p>
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>
    </div>

    <div class="flex items-center gap-3 border-t border-slate-100 pt-5 dark:border-slate-800">
        <x-primary-button>{{ $submit }}</x-primary-button>
        <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
            {{ __('Cancel') }}
        </a>
    </div>
</form>

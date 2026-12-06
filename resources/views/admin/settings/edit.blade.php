<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Store settings') }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Choose the default background used behind product images.') }}</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6"
                  x-data="{
                      type: @js(old('product_background_type', $settings->product_background_type)),
                      color: @js(old('product_background_color', $settings->product_background_color ?: '#f1f5f9')),
                      image: @js($settings->product_background_image ? asset($settings->product_background_image) : null),
                      previewStyle() {
                          if (this.type === 'color') {
                              return 'background-color: ' + this.color + ';';
                          }
                          if (this.type === 'image' && this.image) {
                              return 'background-image: url(\'' + this.image + '\'); background-size: cover; background-position: center;';
                          }
                          return 'background-color: #f1f5f9;';
                      },
                      updateImage(event) {
                          const file = event.target.files && event.target.files[0];
                          if (file) {
                              this.image = URL.createObjectURL(file);
                          }
                      }
                  }">
                @csrf
                @method('PATCH')

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Default product background') }}</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Applied behind products that use the default background.') }}</p>

                    <div class="mt-4 grid gap-2 sm:grid-cols-3">
                        @foreach ([\App\Models\SiteSetting::BACKGROUND_NONE => __('None'), \App\Models\SiteSetting::BACKGROUND_COLOR => __('Solid color'), \App\Models\SiteSetting::BACKGROUND_IMAGE => __('Image')] as $value => $label)
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-2.5 text-sm font-semibold transition"
                                   :class="type === @js($value)
                                       ? 'border-indigo-500 bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                                       : 'border-slate-200 text-slate-700 hover:border-slate-300 dark:border-slate-700 dark:text-slate-300 dark:hover:border-slate-600'">
                                <input type="radio" name="product_background_type" value="{{ $value }}" x-model="type"
                                       class="border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-950">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('product_background_type')" class="mt-2" />

                    <div x-show="type === 'color'" x-cloak class="mt-4 flex items-center gap-3">
                        <input type="color" name="product_background_color" x-model="color"
                               class="h-10 w-14 cursor-pointer rounded-lg border border-slate-300 bg-white p-1 dark:border-slate-700 dark:bg-slate-950">
                        <span class="text-sm font-medium text-slate-600 dark:text-slate-300" x-text="color"></span>
                    </div>
                    <x-input-error :messages="$errors->get('product_background_color')" class="mt-2" />

                    <div x-show="type === 'image'" x-cloak class="mt-4 space-y-3">
                        @if ($settings->product_background_image)
                            <div class="flex items-center gap-3">
                                <img src="{{ asset($settings->product_background_image) }}" alt=""
                                     class="h-16 w-16 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                                    <input type="checkbox" name="remove_product_background_image" value="1"
                                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-950">
                                    {{ __('Remove background image') }}
                                </label>
                            </div>
                        @endif

                        <input type="file" name="product_background_image" accept="image/*" @change="updateImage($event)"
                               class="block w-full text-sm text-slate-600 file:me-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:text-slate-300 dark:file:bg-indigo-500/15 dark:file:text-indigo-300 dark:hover:file:bg-indigo-500/25">
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('JPG, PNG or WEBP up to 4 MB. The image is shown with cover, so the edges may be cropped.') }}</p>
                        <x-input-error :messages="$errors->get('product_background_image')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Preview') }}</p>
                        <div class="mt-2 inline-flex aspect-square w-56 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700"
                             :style="previewStyle()">
                            <div class="h-2/3 w-2/3 rounded-xl bg-white/80 shadow-lg ring-1 ring-black/5 dark:bg-white/70"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <x-primary-button>{{ __('Save changes') }}</x-primary-button>
                    <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
                        {{ __('Cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

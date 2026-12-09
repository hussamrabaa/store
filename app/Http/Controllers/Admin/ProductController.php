<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\TranslationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('user')->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create');
    }

    public function store(Request $request, TranslationService $translator): RedirectResponse
    {
        $data = $this->normalizeTranslations(
            $request->validate($this->validationRules(imageRequired: true)),
        );

        $data = $translator->translateProduct($data);
        $data = $this->withImage($request, $data);
        $data = $this->withBackground($request, $data);
        $data = $this->withSizes($data);
        $data['user_id'] = $request->user()->id;

        Product::create($data);

        $redirect = redirect()
            ->route('admin.products.index')
            ->with('success', __('Product created successfully.'));

        return $this->withTranslationWarning($redirect, $translator);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product, TranslationService $translator): RedirectResponse
    {
        $data = $this->normalizeTranslations(
            $request->validate($this->validationRules(imageRequired: false) + [
                'retranslate_ar' => ['sometimes', 'boolean', 'prohibits:retranslate_en'],
                'retranslate_en' => ['sometimes', 'boolean', 'prohibits:retranslate_ar'],
            ]),
        );

        $overwriteArabic = (bool) ($data['retranslate_ar'] ?? false);
        $overwriteEnglish = (bool) ($data['retranslate_en'] ?? false);

        unset($data['retranslate_ar'], $data['retranslate_en']);

        $data = $translator->translateProduct($data, $overwriteArabic, $overwriteEnglish);
        $data = $this->withImage($request, $data, $product);
        $data = $this->withBackground($request, $data, $product);
        $data = $this->withSizes($data);

        $product->update($data);

        $message = $overwriteArabic || $overwriteEnglish
            ? __('Product updated and translations refreshed.')
            : __('Product updated successfully.');

        $redirect = redirect()
            ->route('admin.products.index')
            ->with('success', $message);

        return $this->withTranslationWarning($redirect, $translator);
    }

    public function retranslate(Request $request, Product $product, TranslationService $translator): RedirectResponse
    {
        $validated = $request->validate([
            'from' => ['nullable', 'in:en,ar'],
        ]);

        $from = $validated['from'] ?? (filled($product->name_en) ? 'en' : 'ar');

        $data = $translator->translateProduct([
            'name_en' => $product->name_en,
            'name_ar' => $product->name_ar,
            'description_en' => $product->description_en,
            'description_ar' => $product->description_ar,
        ], overwriteArabic: $from === 'en', overwriteEnglish: $from === 'ar');

        $product->update($data);

        if ($translator->failed) {
            return redirect()
                ->route('admin.products.index')
                ->with('warning', __('Translation failed. Please try again.'));
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', __('Translations refreshed.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteStoredFiles($product);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', __('Product deleted successfully.'));
    }

    /**
     * Store the uploaded image and its untouched original, deleting replaced files.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withImage(Request $request, array $data, ?Product $product = null): array
    {
        unset($data['image_original'], $data['background_removed'], $data['restore_original']);

        if ($request->hasFile('image')) {
            if ($product?->image) {
                Storage::disk('uploads')->delete($product->image);
            }

            if ($product?->image_original) {
                Storage::disk('uploads')->delete($product->image_original);
            }

            $data['image'] = $request->file('image')->store('products', 'uploads');
            $data['image_original'] = $request->hasFile('image_original')
                ? $request->file('image_original')->store('products', 'uploads')
                : null;
            $data['background_removed'] = $request->boolean('background_removed');
        } elseif ($product && $request->boolean('restore_original') && filled($product->image_original)) {
            if ($product->image && $product->image !== $product->image_original) {
                Storage::disk('uploads')->delete($product->image);
            }

            $data['image'] = $product->image_original;
            $data['image_original'] = null;
            $data['background_removed'] = false;
        }

        return $data;
    }

    /**
     * Store the product background selection and its optional image.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withBackground(Request $request, array $data, ?Product $product = null): array
    {
        unset(
            $data['background_type'],
            $data['background_color'],
            $data['background_image'],
            $data['remove_background_image'],
        );

        $type = $request->input('background_type', $product?->background_type ?? Product::BACKGROUND_DEFAULT);

        if (! in_array($type, array_keys(Product::BACKGROUND_TYPES), true)) {
            $type = Product::BACKGROUND_DEFAULT;
        }

        $data['background_type'] = $type;

        if ($request->filled('background_color')) {
            $data['background_color'] = $request->input('background_color');
        } elseif (! $product) {
            $data['background_color'] = null;
        }

        if ($request->hasFile('background_image')) {
            if ($product?->background_image) {
                Storage::disk('uploads')->delete($product->background_image);
            }

            $data['background_image'] = $request->file('background_image')
                ->store('backgrounds/products', 'uploads');
            $data['background_type'] = Product::BACKGROUND_IMAGE;
        } elseif ($request->boolean('remove_background_image')) {
            if ($product?->background_image) {
                Storage::disk('uploads')->delete($product->background_image);
            }

            $data['background_image'] = null;

            if ($data['background_type'] === Product::BACKGROUND_IMAGE) {
                $data['background_type'] = Product::BACKGROUND_DEFAULT;
            }
        }

        $hasImage = array_key_exists('background_image', $data)
            ? filled($data['background_image'])
            : filled($product?->background_image);

        if ($data['background_type'] === Product::BACKGROUND_IMAGE && ! $hasImage) {
            $data['background_type'] = Product::BACKGROUND_DEFAULT;
        }

        return $data;
    }

    /**
     * Normalize the selected sizes and clear the field when none are chosen.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withSizes(array $data): array
    {
        $sizes = Product::normalizeSizes($data['sizes'] ?? []);

        $data['sizes'] = $sizes ?: null;

        return $data;
    }

    private function deleteStoredFiles(Product $product): void
    {
        $paths = array_unique(array_filter([
            $product->image,
            $product->image_original,
            $product->background_image,
        ]));

        foreach ($paths as $path) {
            Storage::disk('uploads')->delete($path);
        }
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function validationRules(bool $imageRequired): array
    {
        return [
            'name_en' => ['nullable', 'string', 'max:255', 'required_without:name_ar'],
            'name_ar' => ['nullable', 'string', 'max:255', 'required_without:name_en'],
            'description_en' => ['nullable', 'string', 'required_without:description_ar'],
            'description_ar' => ['nullable', 'string', 'required_without:description_en'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Product::STATUSES))],
            'sizes' => ['nullable', 'array'],
            'sizes.*' => ['string', Rule::in(Product::STANDARD_SIZES)],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_original' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'background_removed' => ['sometimes', 'boolean'],
            'background_type' => ['nullable', Rule::in(array_keys(Product::BACKGROUND_TYPES))],
            'background_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/', 'required_if:background_type,color'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_background_image' => ['sometimes', 'boolean'],
            'restore_original' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Trim the translatable fields and convert empty strings to null.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeTranslations(array $data): array
    {
        foreach (['name_en', 'name_ar', 'description_en', 'description_ar'] as $field) {
            $value = $data[$field] ?? null;
            $data[$field] = filled($value) ? trim((string) $value) : null;
        }

        return $data;
    }

    private function withTranslationWarning(RedirectResponse $redirect, TranslationService $translator): RedirectResponse
    {
        if ($translator->failed) {
            $redirect->with(
                'warning',
                __('The product was saved, but automatic translation failed. Add the missing language manually or use Re-translate.'),
            );
        }

        return $redirect;
    }
}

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
        $data['image'] = $request->file('image')->store('products', 'uploads');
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

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('uploads')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'uploads');
        }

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
        if ($product->image) {
            Storage::disk('uploads')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', __('Product deleted successfully.'));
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
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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

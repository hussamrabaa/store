<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = SiteSetting::current();

        $validated = $request->validate([
            'product_background_type' => ['required', Rule::in(array_keys(SiteSetting::BACKGROUND_TYPES))],
            'product_background_color' => [
                'nullable',
                'regex:/^#[0-9a-fA-F]{6}$/',
                Rule::requiredIf($request->input('product_background_type') === SiteSetting::BACKGROUND_COLOR),
            ],
            'product_background_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
                Rule::requiredIf(
                    $request->input('product_background_type') === SiteSetting::BACKGROUND_IMAGE
                    && ! $settings->product_background_image
                ),
            ],
            'remove_product_background_image' => ['sometimes', 'boolean'],
        ]);

        $data = [
            'product_background_type' => $validated['product_background_type'],
            'product_background_color' => $validated['product_background_color'] ?? null,
        ];

        if ($request->hasFile('product_background_image')) {
            if ($settings->product_background_image) {
                Storage::disk('uploads')->delete($settings->product_background_image);
            }

            $data['product_background_image'] = $request->file('product_background_image')
                ->store('backgrounds/site', 'uploads');
        } elseif ($request->boolean('remove_product_background_image')) {
            if ($settings->product_background_image) {
                Storage::disk('uploads')->delete($settings->product_background_image);
            }

            $data['product_background_image'] = null;

            if ($data['product_background_type'] === SiteSetting::BACKGROUND_IMAGE) {
                $data['product_background_type'] = SiteSetting::BACKGROUND_NONE;
            }
        }

        $settings->update($data);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', __('Store settings updated successfully.'));
    }
}

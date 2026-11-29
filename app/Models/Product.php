<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name_en', 'name_ar', 'description_en', 'description_ar', 'price', 'image', 'user_id'])]
class Product extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    /**
     * Get the product name for the current locale.
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('name'));
    }

    /**
     * Get the product description for the current locale.
     */
    protected function description(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('description'));
    }

    /**
     * Resolve a translatable field for the current locale, falling back to the
     * application fallback locale and finally to whichever language is filled.
     */
    public function localized(string $field): ?string
    {
        $locales = array_unique([
            app()->getLocale(),
            config('app.fallback_locale', 'en'),
            'en',
            'ar',
        ]);

        foreach ($locales as $locale) {
            $value = $this->getAttribute("{$field}_{$locale}");

            if (filled($value)) {
                return $value;
            }
        }

        return null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

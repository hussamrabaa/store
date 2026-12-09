<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name_en',
    'name_ar',
    'description_en',
    'description_ar',
    'price',
    'image',
    'image_original',
    'background_removed',
    'background_type',
    'background_color',
    'background_image',
    'user_id',
    'status',
    'sizes',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public const BACKGROUND_DEFAULT = 'default';

    public const BACKGROUND_COLOR = 'color';

    public const BACKGROUND_IMAGE = 'image';

    public const BACKGROUND_TYPES = [
        self::BACKGROUND_DEFAULT => 'Use default',
        self::BACKGROUND_COLOR => 'Solid color',
        self::BACKGROUND_IMAGE => 'Image',
    ];

    public const STATUS_PUBLIC = 'public';

    public const STATUS_PRIVATE = 'private';

    public const STATUS_DRAFT = 'draft';

    public const STATUSES = [
        self::STATUS_PUBLIC => 'Public',
        self::STATUS_PRIVATE => 'Private',
        self::STATUS_DRAFT => 'Draft',
    ];

    /**
     * The standard sizes a product can be sold in.
     *
     * @var array<int, string>
     */
    public const STANDARD_SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'background_removed' => 'boolean',
            'sizes' => 'array',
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

    /**
     * Limit the query to products visible on the storefront.
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLIC);
    }

    public function isPublic(): bool
    {
        return $this->status === self::STATUS_PUBLIC;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLIC => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-400/20 dark:text-emerald-300 dark:ring-emerald-400/30',
            self::STATUS_PRIVATE => 'bg-slate-100 text-slate-800 ring-slate-600/20 dark:bg-slate-400/20 dark:text-slate-300 dark:ring-slate-400/30',
            self::STATUS_DRAFT => 'bg-amber-100 text-amber-800 ring-amber-600/20 dark:bg-amber-400/20 dark:text-amber-300 dark:ring-amber-400/30',
            default => 'bg-slate-100 text-slate-800 ring-slate-600/20 dark:bg-slate-400/20 dark:text-slate-300 dark:ring-slate-400/30',
        };
    }

    /**
     * Determine whether the product must be sold with a chosen size.
     */
    public function hasSizes(): bool
    {
        return filled($this->availableSizes());
    }

    /**
     * Get the product sizes in the standard display order.
     *
     * @return array<int, string>
     */
    public function availableSizes(): array
    {
        return self::normalizeSizes($this->sizes ?? []);
    }

    /**
     * Keep only known sizes, remove duplicates, and sort them in standard order.
     *
     * @param  array<int, string>  $sizes
     * @return array<int, string>
     */
    public static function normalizeSizes(array $sizes): array
    {
        $sizes = array_map(
            fn ($size): string => strtoupper(trim((string) $size)),
            $sizes,
        );

        return array_values(array_filter(
            self::STANDARD_SIZES,
            fn (string $size): bool => in_array($size, $sizes, true),
        ));
    }
}

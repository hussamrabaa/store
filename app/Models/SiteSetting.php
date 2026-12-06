<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['product_background_type', 'product_background_color', 'product_background_image'])]
class SiteSetting extends Model
{
    public const BACKGROUND_NONE = 'none';

    public const BACKGROUND_COLOR = 'color';

    public const BACKGROUND_IMAGE = 'image';

    public const BACKGROUND_TYPES = [
        self::BACKGROUND_NONE => 'None',
        self::BACKGROUND_COLOR => 'Solid color',
        self::BACKGROUND_IMAGE => 'Image',
    ];

    /**
     * Get the single settings row, creating it when missing.
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'product_background_type' => self::BACKGROUND_NONE,
        ]);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'product_background_type' => 'string',
        ];
    }
}

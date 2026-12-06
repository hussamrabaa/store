<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SiteSetting;

class ProductBackground
{
    /**
     * Resolve the store-wide default background.
     *
     * @return array{type: string, value: string|null}
     */
    public function default(): array
    {
        $settings = SiteSetting::current();

        return $this->normalize(
            $settings->product_background_type,
            $settings->product_background_color,
            $settings->product_background_image,
        );
    }

    /**
     * Resolve the background that should be shown behind a product.
     *
     * @return array{type: string, value: string|null}
     */
    public function resolve(Product $product): array
    {
        $type = $product->background_type ?: Product::BACKGROUND_DEFAULT;

        if ($type === Product::BACKGROUND_COLOR && filled($product->background_color)) {
            return ['type' => Product::BACKGROUND_COLOR, 'value' => $product->background_color];
        }

        if ($type === Product::BACKGROUND_IMAGE && filled($product->background_image)) {
            return ['type' => Product::BACKGROUND_IMAGE, 'value' => $product->background_image];
        }

        return $this->default();
    }

    /**
     * Build the inline CSS for the resolved background.
     */
    public function style(Product $product): string
    {
        return $this->styleFor($this->resolve($product));
    }

    /**
     * Build the inline CSS for an already resolved background.
     *
     * @param  array{type: string, value: string|null}  $background
     */
    public function styleFor(array $background): string
    {
        return match ($background['type']) {
            Product::BACKGROUND_COLOR => sprintf('background-color: %s;', $background['value']),
            Product::BACKGROUND_IMAGE => sprintf(
                "background-image: url('%s'); background-size: cover; background-position: center;",
                asset($background['value']),
            ),
            default => '',
        };
    }

    /**
     * Whether a product shows a custom background instead of the fallback layers.
     */
    public function hasCustom(Product $product): bool
    {
        return $this->resolve($product)['type'] !== SiteSetting::BACKGROUND_NONE;
    }

    /**
     * @return array{type: string, value: string|null}
     */
    private function normalize(string $type, ?string $color, ?string $image): array
    {
        return match ($type) {
            SiteSetting::BACKGROUND_COLOR => filled($color)
                ? ['type' => Product::BACKGROUND_COLOR, 'value' => $color]
                : ['type' => SiteSetting::BACKGROUND_NONE, 'value' => null],
            SiteSetting::BACKGROUND_IMAGE => filled($image)
                ? ['type' => Product::BACKGROUND_IMAGE, 'value' => $image]
                : ['type' => SiteSetting::BACKGROUND_NONE, 'value' => null],
            default => ['type' => SiteSetting::BACKGROUND_NONE, 'value' => null],
        };
    }
}

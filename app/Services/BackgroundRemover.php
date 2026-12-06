<?php

namespace App\Services;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class BackgroundRemover
{
    public const DEFAULT_TOLERANCE = 40;

    public const DEFAULT_MAX_DIMENSION = 1600;

    /**
     * Remove the background from a stored image and write a transparent cutout.
     *
     * The algorithm is a non-AI edge flood fill: it samples the median border
     * colour, then removes connected pixels within the tolerance. The original
     * file is never modified.
     *
     * @return array{path: string, width: int, height: int}
     */
    public function remove(
        string $source,
        int $tolerance = self::DEFAULT_TOLERANCE,
        int $maxDimension = self::DEFAULT_MAX_DIMENSION,
    ): array {
        $disk = Storage::disk('uploads');
        $absolute = $disk->path($source);

        if (! is_file($absolute)) {
            throw new RuntimeException("Image not found: {$source}");
        }

        $contents = file_get_contents($absolute);

        if ($contents === false) {
            throw new RuntimeException("Could not read image: {$source}");
        }

        $image = @imagecreatefromstring($contents);

        if (! $image instanceof GdImage) {
            throw new RuntimeException("Unsupported image format: {$source}");
        }

        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        $image = $this->resizeToFit($image, $maxDimension);

        imagealphablending($image, false);
        imagesavealpha($image, true);

        $background = $this->sampleBorder($image);
        $mask = $this->buildBackgroundMask($image, $background, $tolerance);
        $this->applyMask($image, $mask, $background, $tolerance);

        $extension = function_exists('imagewebp') ? 'webp' : 'png';
        $directory = trim(str_replace('\\', '/', dirname($source)), './');
        $directory = $directory === '' ? 'products' : $directory;
        $relative = $directory.'/'.pathinfo($source, PATHINFO_FILENAME)
            .'-cutout-'.Str::lower(Str::random(8)).'.'.$extension;

        $target = $disk->path($relative);
        $parent = dirname($target);

        if (! is_dir($parent)) {
            mkdir($parent, 0755, true);
        }

        $saved = $extension === 'webp'
            ? imagewebp($image, $target, 92)
            : imagepng($image, $target, 6);

        if (! $saved) {
            throw new RuntimeException("Could not write cutout for {$source}");
        }

        return [
            'path' => $relative,
            'width' => imagesx($image),
            'height' => imagesy($image),
        ];
    }

    /**
     * Scale the image down so its longest side fits within the limit.
     */
    private function resizeToFit(GdImage $image, int $maxDimension): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $longest = max($width, $height);

        if ($longest <= $maxDimension) {
            return $image;
        }

        $scale = $maxDimension / $longest;
        $scaled = imagescale(
            $image,
            max(1, (int) round($width * $scale)),
            max(1, (int) round($height * $scale)),
            IMG_BICUBIC,
        );

        return $scaled instanceof GdImage ? $scaled : $image;
    }

    /**
     * Sample the median colour along the image border.
     *
     * @return array{0: int, 1: int, 2: int}
     */
    private function sampleBorder(GdImage $image): array
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $step = max(1, intdiv(min($width, $height), 60));

        $reds = [];
        $greens = [];
        $blues = [];

        $collect = function (int $x, int $y) use ($image, &$reds, &$greens, &$blues): void {
            $color = imagecolorat($image, $x, $y);

            if ((($color >> 24) & 0x7F) === 127) {
                return;
            }

            $reds[] = ($color >> 16) & 0xFF;
            $greens[] = ($color >> 8) & 0xFF;
            $blues[] = $color & 0xFF;
        };

        for ($x = 0; $x < $width; $x += $step) {
            $collect($x, 0);
            $collect($x, $height - 1);
        }

        for ($y = 0; $y < $height; $y += $step) {
            $collect(0, $y);
            $collect($width - 1, $y);
        }

        if ($reds === []) {
            return [255, 255, 255];
        }

        sort($reds);
        sort($greens);
        sort($blues);

        $middle = intdiv(count($reds), 2);

        return [$reds[$middle], $greens[$middle], $blues[$middle]];
    }

    /**
     * Flood-fill near-matching pixels from the image edges into a byte mask.
     *
     * @param  array{0: int, 1: int, 2: int}  $background
     */
    private function buildBackgroundMask(GdImage $image, array $background, int $tolerance): string
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $total = $width * $height;
        $threshold = $tolerance * $tolerance;
        [$red, $green, $blue] = $background;

        $mask = str_repeat("\0", $total);
        $stack = new \SplFixedArray($total);
        $top = 0;

        $matches = function (int $index) use ($image, $width, $red, $green, $blue, $threshold): bool {
            $x = $index % $width;
            $y = intdiv($index, $width);
            $color = imagecolorat($image, $x, $y);

            if ((($color >> 24) & 0x7F) === 127) {
                return true;
            }

            $distanceRed = (($color >> 16) & 0xFF) - $red;
            $distanceGreen = (($color >> 8) & 0xFF) - $green;
            $distanceBlue = ($color & 0xFF) - $blue;

            return ($distanceRed ** 2) + ($distanceGreen ** 2) + ($distanceBlue ** 2) <= $threshold;
        };

        $push = function (int $index) use (&$mask, &$stack, &$top, $matches): void {
            if ($mask[$index] !== "\0") {
                return;
            }

            if (! $matches($index)) {
                return;
            }

            $mask[$index] = "\1";
            $stack[$top] = $index;
            $top++;
        };

        for ($x = 0; $x < $width; $x++) {
            $push($x);
            $push((($height - 1) * $width) + $x);
        }

        for ($y = 0; $y < $height; $y++) {
            $push($y * $width);
            $push(($y * $width) + $width - 1);
        }

        while ($top > 0) {
            $top--;
            $index = $stack[$top];
            $x = $index % $width;
            $y = intdiv($index, $width);

            if ($x > 0) {
                $push($index - 1);
            }

            if ($x < $width - 1) {
                $push($index + 1);
            }

            if ($y > 0) {
                $push($index - $width);
            }

            if ($y < $height - 1) {
                $push($index + $width);
            }
        }

        return $mask;
    }

    /**
     * Make masked pixels transparent and clean up the anti-aliased edge band.
     *
     * Pixels on the subject boundary that still contain some of the old
     * background colour get a partial alpha and their colour is un-premultiplied
     * so the light fringe disappears on any new background.
     *
     * @param  array{0: int, 1: int, 2: int}  $background
     */
    private function applyMask(GdImage $image, string $mask, array $background, int $tolerance): void
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $total = $width * $height;
        [$backgroundRed, $backgroundGreen, $backgroundBlue] = $background;
        $band = max(1, $tolerance);

        $write = function (int $index, int $red, int $green, int $blue, int $alpha) use ($image, $width): void {
            $x = $index % $width;
            $y = intdiv($index, $width);
            imagesetpixel($image, $x, $y, ($red << 16) | ($green << 8) | $blue | ($alpha << 24));
        };

        for ($index = 0; $index < $total; $index++) {
            $x = $index % $width;
            $y = intdiv($index, $width);

            if ($mask[$index] === "\1") {
                $color = imagecolorat($image, $x, $y);
                $write($index, ($color >> 16) & 0xFF, ($color >> 8) & 0xFF, $color & 0xFF, 127);

                continue;
            }

            $touchesBackground = ($x > 0 && $mask[$index - 1] === "\1")
                || ($x < $width - 1 && $mask[$index + 1] === "\1")
                || ($y > 0 && $mask[$index - $width] === "\1")
                || ($y < $height - 1 && $mask[$index + $width] === "\1");

            if (! $touchesBackground) {
                continue;
            }

            $color = imagecolorat($image, $x, $y);
            $red = ($color >> 16) & 0xFF;
            $green = ($color >> 8) & 0xFF;
            $blue = $color & 0xFF;

            $distanceRed = $red - $backgroundRed;
            $distanceGreen = $green - $backgroundGreen;
            $distanceBlue = $blue - $backgroundBlue;
            $distance = sqrt(($distanceRed ** 2) + ($distanceGreen ** 2) + ($distanceBlue ** 2));

            $coverage = max(0.0, min(1.0, ($distance - $tolerance) / ($band * 0.9)));

            if ($coverage >= 1.0) {
                continue;
            }

            $alpha = (int) round(127 * (1.0 - $coverage));
            $safe = max($coverage, 0.15);

            $foregroundRed = $this->clampChannel(($red - (1.0 - $safe) * $backgroundRed) / $safe);
            $foregroundGreen = $this->clampChannel(($green - (1.0 - $safe) * $backgroundGreen) / $safe);
            $foregroundBlue = $this->clampChannel(($blue - (1.0 - $safe) * $backgroundBlue) / $safe);

            $write($index, $foregroundRed, $foregroundGreen, $foregroundBlue, $alpha);
        }
    }

    private function clampChannel(float $value): int
    {
        return (int) round(max(0, min(255, $value)));
    }
}

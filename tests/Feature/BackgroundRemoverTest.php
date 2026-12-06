<?php

namespace Tests\Feature;

use App\Services\BackgroundRemover;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackgroundRemoverTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_writes_a_transparent_cutout_and_keeps_the_original(): void
    {
        Storage::fake('uploads');

        $contents = $this->sampleImage();
        Storage::disk('uploads')->put('products/sample.png', $contents);

        $result = app(BackgroundRemover::class)->remove('products/sample.png');

        $this->assertNotSame('products/sample.png', $result['path']);
        Storage::disk('uploads')->assertExists($result['path']);
        Storage::disk('uploads')->assertExists('products/sample.png');

        $cutout = imagecreatefromstring(
            file_get_contents(Storage::disk('uploads')->path($result['path'])),
        );

        $this->assertSame(127, $this->alphaAt($cutout, 2, 2));
        $this->assertSame(0, $this->alphaAt($cutout, 50, 50));

        $original = imagecreatefromstring($contents);
        $this->assertSame(0, $this->alphaAt($original, 2, 2));
    }

    public function test_it_reads_jpeg_bytes_even_when_the_file_is_named_png(): void
    {
        Storage::fake('uploads');

        $image = imagecreatetruecolor(100, 100);
        imagefilledrectangle($image, 0, 0, 99, 99, imagecolorallocate($image, 255, 255, 255));
        imagefilledrectangle($image, 30, 30, 70, 70, imagecolorallocate($image, 20, 20, 20));

        ob_start();
        imagejpeg($image, null, 90);
        $contents = (string) ob_get_clean();

        Storage::disk('uploads')->put('products/mislabeled.png', $contents);

        $result = app(BackgroundRemover::class)->remove('products/mislabeled.png');

        $cutout = imagecreatefromstring(
            file_get_contents(Storage::disk('uploads')->path($result['path'])),
        );

        $this->assertSame(127, $this->alphaAt($cutout, 2, 2));
        $this->assertSame(0, $this->alphaAt($cutout, 50, 50));
    }

    public function test_it_softens_and_decontaminates_the_edge_band(): void
    {
        Storage::fake('uploads');

        $image = imagecreatetruecolor(100, 100);
        imagefilledrectangle($image, 0, 0, 99, 99, imagecolorallocate($image, 255, 255, 255));
        // A 1px light fringe (distance ~52 from white) around a dark subject.
        imagefilledrectangle($image, 29, 29, 71, 71, imagecolorallocate($image, 225, 225, 225));
        imagefilledrectangle($image, 30, 30, 70, 70, imagecolorallocate($image, 15, 15, 15));

        ob_start();
        imagepng($image);
        Storage::disk('uploads')->put('products/fringe.png', (string) ob_get_clean());

        $result = app(BackgroundRemover::class)->remove('products/fringe.png');

        $cutout = imagecreatefromstring(
            file_get_contents(Storage::disk('uploads')->path($result['path'])),
        );

        $alpha = $this->alphaAt($cutout, 29, 50);
        $this->assertGreaterThan(0, $alpha);
        $this->assertLessThan(127, $alpha);

        $fringe = imagecolorat($cutout, 29, 50);
        $this->assertLessThan(225, ($fringe >> 16) & 0xFF);

        $this->assertSame(127, $this->alphaAt($cutout, 2, 2));
        $this->assertSame(0, $this->alphaAt($cutout, 50, 50));
    }

    public function test_it_throws_when_the_source_is_missing(): void
    {
        Storage::fake('uploads');

        $this->expectException(\RuntimeException::class);

        app(BackgroundRemover::class)->remove('products/missing.png');
    }

    private function sampleImage(): string
    {
        $image = imagecreatetruecolor(100, 100);
        imagefilledrectangle($image, 0, 0, 99, 99, imagecolorallocate($image, 255, 255, 255));
        imagefilledrectangle($image, 30, 30, 70, 70, imagecolorallocate($image, 200, 30, 30));

        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    private function alphaAt(\GdImage $image, int $x, int $y): int
    {
        return (imagecolorat($image, $x, $y) >> 24) & 0x7F;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Services\BackgroundRemover;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@store.local',
            'password' => 'Admin123!',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Editor',
            'email' => 'editor@store.local',
            'password' => 'Editor123!',
            'role' => 'editor',
        ]);

        User::factory()->create([
            'name' => 'Customer',
            'email' => 'user@store.local',
            'password' => 'User123!',
            'role' => 'user',
        ]);

        $samples = [
            [
                'name_en' => 'Classic Tee',
                'name_ar' => 'تي شيرت كلاسيكي',
                'description_en' => 'A comfortable everyday t-shirt.',
                'description_ar' => 'تي شيرت مريح لكل يوم.',
                'price' => 19.99,
                'file' => 'shirt2.png',
            ],
            [
                'name_en' => 'Summer Shirt',
                'name_ar' => 'قميص صيفي',
                'description_en' => 'Lightweight shirt for warm days.',
                'description_ar' => 'قميص خفيف للأيام الدافئة.',
                'price' => 24.50,
                'file' => 'shirt3.png',
            ],
            [
                'name_en' => 'Premium Tee',
                'name_ar' => 'تي شيرت فاخر',
                'description_en' => 'Soft premium cotton t-shirt.',
                'description_ar' => 'تي شيرت قطني فاخر وناعم.',
                'price' => 29.00,
                'file' => 'shirt4.png',
            ],
        ];

        foreach ($samples as $sample) {
            $source = public_path('images/'.$sample['file']);
            $path = 'products/'.$sample['file'];

            if (file_exists($source)) {
                Storage::disk('uploads')->put($path, file_get_contents($source));

                $product = Product::create([
                    'name_en' => $sample['name_en'],
                    'name_ar' => $sample['name_ar'],
                    'description_en' => $sample['description_en'],
                    'description_ar' => $sample['description_ar'],
                    'price' => $sample['price'],
                    'image' => $path,
                    'user_id' => $admin->id,
                ]);

                $this->removeBackground($product, $path);
            }
        }
    }

    /**
     * Replace a seeded product photo with a transparent cutout when possible.
     */
    private function removeBackground(Product $product, string $originalPath): void
    {
        try {
            $result = app(BackgroundRemover::class)->remove($originalPath);

            $product->forceFill([
                'image' => $result['path'],
                'image_original' => $originalPath,
                'background_removed' => true,
            ])->save();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}

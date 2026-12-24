<?php

namespace Tests\Feature;

use App\Services\ImageVariantStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ImageVariantStorageTest extends TestCase
{
    public function test_it_saves_only_square_thumbnail_and_wide_banner_variants(): void
    {
        Storage::fake('public');

        $bannerPath = app(ImageVariantStorage::class)->store(
            UploadedFile::fake()->image('original.jpg', 640, 480),
            'project',
        );
        $thumbnailPath = str_replace('banner.webp', 'thumbnail.webp', $bannerPath);
        $disk = Storage::disk('public');

        $this->assertSame(2, count($disk->allFiles()));
        $this->assertSame([100, 100], array_slice(getimagesize($disk->path($thumbnailPath)), 0, 2));
        $this->assertSame([1200, 400], array_slice(getimagesize($disk->path($bannerPath)), 0, 2));
    }

    public function test_it_uses_the_selected_crop_for_the_banner(): void
    {
        Storage::fake('public');

        $sourcePath = tempnam(sys_get_temp_dir(), 'image-crop-');
        $source = imagecreatetruecolor(600, 400);
        $red = imagecolorallocate($source, 255, 0, 0);
        $blue = imagecolorallocate($source, 0, 0, 255);
        imagefilledrectangle($source, 0, 0, 299, 399, $red);
        imagefilledrectangle($source, 300, 0, 599, 399, $blue);
        imagepng($source, $sourcePath);
        imagedestroy($source);

        try {
            $bannerPath = app(ImageVariantStorage::class)->store(
                new UploadedFile($sourcePath, 'split.png', 'image/png', null, true),
                'task',
                ['x' => 300, 'y' => 0, 'width' => 300, 'height' => 400],
            );
            $banner = imagecreatefromwebp(Storage::disk('public')->path($bannerPath));
            $pixel = imagecolorat($banner, 600, 200);

            $this->assertLessThan(30, ($pixel >> 16) & 0xFF);
            $this->assertGreaterThan(220, $pixel & 0xFF);

            imagedestroy($banner);
        } finally {
            if (is_file($sourcePath)) {
                unlink($sourcePath);
            }
        }
    }

    public function test_it_rejects_crop_coordinates_outside_the_uploaded_image(): void
    {
        Storage::fake('public');

        try {
            app(ImageVariantStorage::class)->store(
                UploadedFile::fake()->image('original.jpg', 640, 480),
                'project',
                ['x' => 640, 'y' => 0, 'width' => 1, 'height' => 1],
            );
            $this->fail('Invalid crop coordinates should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('image_crop', $exception->errors());
            $this->assertSame([], Storage::disk('public')->allFiles());
        }
    }
}

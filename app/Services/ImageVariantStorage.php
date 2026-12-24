<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Image;
use Throwable;

class ImageVariantStorage
{
    public function store(UploadedFile $image, string $directory, ?array $crop = null): string
    {
        $disk = Storage::disk('public');
        $directory = trim($directory, '/').'/'.Str::uuid();
        $thumbnailPath = $directory.'/thumbnail.webp';
        $bannerPath = $directory.'/banner.webp';
        $banner = Image::load($image->getRealPath())->orientation();

        if ($crop !== null) {
            $size = $banner->getSize();
            $x = (int) $crop['x'];
            $y = (int) $crop['y'];
            $width = (int) $crop['width'];
            $height = (int) $crop['height'];

            if ($width < 1 || $height < 1 || $x < 0 || $y < 0
                || $x + $width > $size->width || $y + $height > $size->height) {
                throw ValidationException::withMessages([
                    'image_crop' => 'The selected crop area is outside the uploaded image.',
                ]);
            }

            $banner->manualCrop($width, $height, $x, $y);
        }

        $disk->makeDirectory($directory);

        try {
            Image::load($image->getRealPath())
                ->orientation()
                ->fit(Fit::Crop, 100, 100)
                ->format('webp')
                ->save($disk->path($thumbnailPath));

            $banner
                ->fit(Fit::Crop, 1200, 400)
                ->format('webp')
                ->save($disk->path($bannerPath));
        } catch (Throwable $exception) {
            $disk->deleteDirectory($directory);

            throw $exception;
        }

        return $bannerPath;
    }

    public function delete(?string $imagePath): void
    {
        if ($imagePath && ! filter_var($imagePath, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->deleteDirectory(dirname($imagePath));
        }
    }
}

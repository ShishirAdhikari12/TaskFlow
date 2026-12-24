<?php

namespace App\Http\Resources\Concerns;

use Illuminate\Support\Facades\Storage;

trait ProvidesImageUrls
{
    private function imageUrls(?string $imagePath): array
    {
        if (! $imagePath) {
            return [
                'image_path' => '',
                'image_thumbnail_url' => '',
                'image_banner_url' => '',
            ];
        }

        $bannerUrl = filter_var($imagePath, FILTER_VALIDATE_URL)
            ? $imagePath
            : Storage::url($imagePath);
        $thumbnailPath = str_ends_with($imagePath, '/banner.webp')
            ? substr_replace($imagePath, 'thumbnail.webp', -\strlen('banner.webp'))
            : $imagePath;
        $thumbnailUrl = filter_var($thumbnailPath, FILTER_VALIDATE_URL)
            ? $thumbnailPath
            : Storage::url($thumbnailPath);

        return [
            'image_path' => $bannerUrl,
            'image_thumbnail_url' => $thumbnailUrl,
            'image_banner_url' => $bannerUrl,
        ];
    }
}

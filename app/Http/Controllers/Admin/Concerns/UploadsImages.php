<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

trait UploadsImages
{
    protected function storeUploadedImage(Request $request, string $field, string $folder, int $maxWidth = 1200): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $destination = public_path('uploads/' . $folder);
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $name = mt_rand(10000000, 99999999) . '.webp';

        Image::make($request->file($field))
            ->resize($maxWidth, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('webp', 75)
            ->save($destination . '/' . $name);

        return '/uploads/' . $folder . '/' . $name;
    }

    protected function replaceUploadedImage(Request $request, string $field, string $folder, ?string $oldImage, int $maxWidth = 1200): ?string
    {
        $new = $this->storeUploadedImage($request, $field, $folder, $maxWidth);

        if ($new && $oldImage && Str::startsWith($oldImage, '/uploads/') && file_exists(public_path($oldImage))) {
            @unlink(public_path($oldImage));
        }

        return $new;
    }

    protected function deleteLocalImage(?string $image): void
    {
        if ($image && Str::startsWith($image, '/uploads/') && file_exists(public_path($image))) {
            @unlink(public_path($image));
        }
    }
}

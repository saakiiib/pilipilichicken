<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        $image = $this->image ?? null;

        if (!$image) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://', '//'])) {
            return $image;
        }

        return asset(ltrim($image, '/'));
    }
}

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

    /**
     * Performance (PageSpeed): for Unsplash demo images, rewrite the
     * width parameter so the browser downloads a right-sized file
     * instead of the multi-MB original. Local uploads are untouched
     * (already resized on upload in the admin).
     */
    public function imageSized(?int $width): ?string
    {
        $url = $this->image_url;

        if (!$url || !$width || !Str::contains($url, 'images.unsplash.com')) {
            return $url;
        }

        if (Str::contains($url, 'w=')) {
            $url = preg_replace('/([?&])w=\d+/', '$1w=' . $width, $url);
        } else {
            $url .= (Str::contains($url, '?') ? '&' : '?') . 'w=' . $width;
        }

        return preg_replace('/([?&])q=\d+/', '$1q=80', $url);
    }

    public function imageSrcset(array $widths = [480, 640, 960]): ?string
    {
        if (!Str::contains($this->image_url ?? '', 'images.unsplash.com')) {
            return null;
        }

        return collect($widths)
            ->map(fn ($w) => $this->imageSized($w) . ' ' . $w . 'w')
            ->implode(', ');
    }
}

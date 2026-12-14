<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

trait HandlesImageUpload
{
    /**
     * Resolve an image value from an uploaded file, an image URL, or the existing value.
     * Returns the value to store (local /uploads/... path or external URL).
     */
    protected function resolveImage(Request $request, $model, string $folder, int $width = 1000): ?string
    {
        if ($request->hasFile('image')) {
            if ($model?->image && str_starts_with($model->image, '/uploads/') && file_exists(public_path($model->image))) {
                @unlink(public_path($model->image));
            }

            $randomName = mt_rand(10000000, 99999999) . '.webp';
            $destinationPath = public_path('uploads/' . $folder . '/');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            Image::make($request->file('image'))
                ->resize($width, null, fn ($c) => $c->aspectRatio())
                ->encode('webp', 60)
                ->save($destinationPath . $randomName);

            return '/uploads/' . $folder . '/' . $randomName;
        }

        $url = trim((string) $request->input('image_url', ''));

        if ($url !== '') {
            return $url;
        }

        return $model?->image;
    }

    protected function uniqueSlug(string $value, string $modelClass, $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $counter = 1;

        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function statusSwitch($row, string $url, string $table): string
    {
        $checked = $row->status ? 'checked' : '';

        return '<div class="form-check form-switch"><input class="form-check-input toggle-switch" type="checkbox" data-id="' . $row->id . '" data-url="' . $url . '" data-table="' . $table . '" ' . $checked . '></div>';
    }

    protected function actionDropdown($row, string $deleteUrl, string $table): string
    {
        return '<div class="dropdown"><button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ri-more-fill align-middle"></i></button>'
            . '<ul class="dropdown-menu dropdown-menu-end">'
            . '<li><button class="dropdown-item editBtn" rid="' . $row->id . '"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</button></li>'
            . '<li><button class="dropdown-item deleteBtn" data-delete-url="' . $deleteUrl . '" data-method="DELETE" data-table="' . $table . '"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete</button></li>'
            . '</ul></div>';
    }
}

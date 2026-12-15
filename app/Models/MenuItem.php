<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasImageUrl;

    protected $guarded = [];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected $casts = [
        'status' => 'boolean',
        'is_featured' => 'boolean',
        'spice_level' => 'integer',
        'sort_order' => 'integer',
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('sort_order')->orderBy('name');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', 1);
    }

    public function spiceLabel(): string
    {
        return match ((int) $this->spice_level) {
            0 => 'No heat',
            1 => 'Mild',
            2 => 'Medium',
            3 => 'Hot',
            4 => 'Extra hot',
            default => 'Inferno',
        };
    }
}

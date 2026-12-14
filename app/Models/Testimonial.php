<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasImageUrl;

    protected $guarded = [];

    protected $casts = ['status' => 'boolean', 'sort_order' => 'integer', 'rating' => 'integer'];

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('sort_order')->orderByDesc('id');
    }
}

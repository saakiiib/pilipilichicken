<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    use HasImageUrl;

    protected $guarded = [];

    protected $casts = ['status' => 'boolean', 'sort_order' => 'integer'];

    public static function byKey(string $key): ?self
    {
        return static::where('key', $key)->where('status', 1)->first();
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasImageUrl;

    protected $guarded = [];

    protected $casts = ['status' => 'boolean', 'is_flagship' => 'boolean', 'is_halal' => 'boolean', 'sort_order' => 'integer'];

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderByDesc('is_flagship')->orderBy('sort_order')->orderBy('name');
    }

    /** @return string[] opening-hours lines */
    public function hoursLines(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", (string) $this->opening_hours))));
    }

    /** @return string[] */
    public function featureList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->features))));
    }

    public function fullAddress(): string
    {
        return trim(implode(' ', array_filter([$this->address, $this->city, $this->postcode])));
    }
}

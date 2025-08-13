<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Handset extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'price',
        'release_date',
        'features'
    ];

    protected $casts = [
        'price' => 'float',
        'release_date' => 'date',
        'features' => 'array'
    ];

    /**
     * Scope a query to filter by brand
     */
    public function scopeByBrand(Builder $query, string $brand): void
    {
        $query->where('brand', 'like', "%{$brand}%");
    }

    /**
     * Scope a query to filter by minimum price
     */
    public function scopeMinPrice(Builder $query, float $price): void
    {
        $query->where('price', '>=', $price);
    }

    /**
     * Scope a query to filter by maximum price
     */
    public function scopeMaxPrice(Builder $query, float $price): void
    {
        $query->where('price', '<=', $price);
    }

    /**
     * Scope a query to filter by features
     */
    public function scopeWithFeatures(Builder $query, array $features): void
    {
        foreach ($features as $feature) {
            $query->whereJsonContains('features', $feature);
        }
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'slug',
        'name_en',
        'name_ar',
        'category_en',
        'category_ar',
        'passenger_capacity_en',
        'passenger_capacity_ar',
        'luggage_capacity_en',
        'luggage_capacity_ar',
        'transmission_en',
        'transmission_ar',
        'facilities_en',
        'facilities_ar',
        'price_idr',
        'price_unit_en',
        'price_unit_ar',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'facilities_en' => 'array',
            'facilities_ar' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function formattedPrice(): string
    {
        return \App\Support\SiteHelper::formatPrice((int) $this->price_idr);
    }

    public function formattedIdrPrice(): string
    {
        return \App\Support\SiteHelper::formatIdr((int) $this->price_idr);
    }

    public function imageUrl(): string
    {
        return asset($this->image);
    }
}

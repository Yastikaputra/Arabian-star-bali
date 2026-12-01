<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AirportTransferZone extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'area_en',
        'area_ar',
        'estimated_time_en',
        'estimated_time_ar',
        'price_idr',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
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
}

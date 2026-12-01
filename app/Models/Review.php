<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'author_name',
        'origin_country_en',
        'origin_country_ar',
        'rating',
        'content_en',
        'content_ar',
        'is_placeholder',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_placeholder' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}

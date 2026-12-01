<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'name',
        'role_en',
        'role_ar',
        'languages_en',
        'languages_ar',
        'photo',
        'is_lead',
        'is_placeholder',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_lead' => 'boolean',
            'is_placeholder' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? asset($this->photo) : null;
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    use HasLocalizedFields;

    public const CATEGORIES = [
        'bali_destinations' => [
            'en' => 'Bali Destinations',
            'ar' => 'وجهات بالي',
        ],
        'vehicles' => [
            'en' => 'Vehicles',
            'ar' => 'أسطول السيارات',
        ],
        'travel_experiences' => [
            'en' => 'Travel Experiences',
            'ar' => 'تجارب السفر',
        ],
    ];

    protected $fillable = [
        'category',
        'title_en',
        'title_ar',
        'caption_en',
        'caption_ar',
        'image',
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

    public function categoryLabel(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return self::CATEGORIES[$this->category][$locale]
            ?? self::CATEGORIES[$this->category]['en']
            ?? $this->category;
    }

    public function imageUrl(): string
    {
        return asset($this->image);
    }
}

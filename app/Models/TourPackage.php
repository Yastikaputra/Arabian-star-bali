<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    use HasLocalizedFields;

    public const CATEGORIES = [
        'bali_full_day' => [
            'en' => 'Bali Full Day Tour',
            'ar' => 'جولة يوم كامل في بالي',
        ],
        'nusa_penida' => [
            'en' => 'Nusa Penida Tour',
            'ar' => 'جولة نوسا بينيدا',
        ],
        'airport_transfer' => [
            'en' => 'Airport Transfer',
            'ar' => 'التوصيل من وإلى المطار',
        ],
        'daily_car_rental' => [
            'en' => 'Daily Car Rental',
            'ar' => 'تأجير سيارة يومي مع سائق',
        ],
        'multi_day' => [
            'en' => 'Multi-Day Tour',
            'ar' => 'جولات متعددة الأيام',
        ],
    ];

    protected $fillable = [
        'slug',
        'category',
        'title_en',
        'title_ar',
        'duration_en',
        'duration_ar',
        'duration_hours',
        'destinations_en',
        'destinations_ar',
        'short_description_en',
        'short_description_ar',
        'description_en',
        'description_ar',
        'itinerary_en',
        'itinerary_ar',
        'included_en',
        'included_ar',
        'excluded_en',
        'excluded_ar',
        'notes_en',
        'notes_ar',
        'faq_en',
        'faq_ar',
        'pricing_tiers_en',
        'pricing_tiers_ar',
        'price_idr',
        'main_image',
        'gallery_images',
        'is_popular',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'itinerary_en' => 'array',
            'itinerary_ar' => 'array',
            'included_en' => 'array',
            'included_ar' => 'array',
            'excluded_en' => 'array',
            'excluded_ar' => 'array',
            'notes_en' => 'array',
            'notes_ar' => 'array',
            'faq_en' => 'array',
            'faq_ar' => 'array',
            'pricing_tiers_en' => 'array',
            'pricing_tiers_ar' => 'array',
            'gallery_images' => 'array',
            'is_popular' => 'boolean',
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
        return asset($this->main_image);
    }
}

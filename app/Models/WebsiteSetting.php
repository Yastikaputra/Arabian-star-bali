<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'key',
        'group',
        'value_en',
        'value_ar',
        'type',
    ];

    public static function getAllMap(): array
    {
        return Cache::rememberForever('website_settings_map', function () {
            $map = [];
            foreach (self::query()->get() as $setting) {
                $map[$setting->key] = [
                    'en' => $setting->value_en,
                    'ar' => $setting->value_ar,
                    'group' => $setting->group,
                    'type' => $setting->type,
                ];
            }
            return $map;
        });
    }

    public static function val(string $key, ?string $locale = null, mixed $default = null): mixed
    {
        $map = self::getAllMap();
        if (! isset($map[$key])) {
            return $default;
        }
        $locale = $locale ?? app()->getLocale();
        $val = $locale === 'ar'
            ? ($map[$key]['ar'] ?: $map[$key]['en'])
            : $map[$key]['en'];

        return ($val !== null && $val !== '') ? $val : $default;
    }

    public static function clearCache(): void
    {
        Cache::forget('website_settings_map');
    }
}

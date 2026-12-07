<?php

namespace App\Support;

use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SiteHelper
{
    public const CURRENCIES = ['USD', 'SAR', 'AED', 'IDR'];

    public static function switchLocaleUrl(string $targetLocale, ?Request $request = null): string
    {
        $request = $request ?? request();
        $segments = $request->segments();

        if (isset($segments[0]) && in_array($segments[0], ['en', 'ar'], true)) {
            $segments[0] = $targetLocale;
        } else {
            array_unshift($segments, $targetLocale);
        }

        $path = '/' . implode('/', $segments);
        $query = $request->getQueryString();

        return $query ? $path . '?' . $query : $path;
    }

    public static function activeCurrency(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $request = request();

        $queryCurrency = strtoupper((string) $request->query('currency', ''));
        if ($queryCurrency && in_array($queryCurrency, self::CURRENCIES, true)) {
            return $queryCurrency;
        }

        $sessionCurrency = strtoupper((string) session('currency', ''));
        if ($sessionCurrency && in_array($sessionCurrency, self::CURRENCIES, true)) {
            return $sessionCurrency;
        }

        $cookieCurrency = strtoupper((string) $request->cookie('arabian_currency', ''));
        if ($cookieCurrency && in_array($cookieCurrency, self::CURRENCIES, true)) {
            return $cookieCurrency;
        }

        $default = strtoupper((string) WebsiteSetting::val('default_currency', $locale, 'USD'));

        return in_array($default, self::CURRENCIES, true) ? $default : 'USD';
    }

    public static function currencyRate(string $currency): float
    {
        return match ($currency) {
            'USD' => max(1.0, (float) WebsiteSetting::val('usd_rate_idr', 'en', 16000)),
            'SAR' => max(1.0, (float) WebsiteSetting::val('sar_rate_idr', 'en', 4260)),
            'AED' => max(1.0, (float) WebsiteSetting::val('aed_rate_idr', 'en', 4350)),
            default => 1.0,
        };
    }

    public static function formatFromVehicleRateNote(int $idrAmount = 560000, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $formatted = self::formatPrice($idrAmount, null, $locale);

        return $locale === 'ar'
            ? "الحجز حسب السيارة: ابتداءً من {$formatted} / 10 ساعات"
            : "Book by Vehicle: From {$formatted} / 10 Hours";
    }

    public static function formatIdr(int|string $amount): string
    {
        return 'IDR ' . number_format((int) $amount, 0, '.', ',');
    }

    public static function formatPrice(int|float|string $idrAmount, ?string $currency = null, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $currency = $currency ?? self::activeCurrency($locale);
        $idr = (float) $idrAmount;

        if ($currency === 'IDR') {
            $formatted = number_format((int) round($idr), 0, '.', ',');

            return $locale === 'ar' ? "{$formatted} روبية" : "IDR {$formatted}";
        }

        $rate = self::currencyRate($currency);
        $converted = (int) max(1, round($idr / $rate));
        $num = number_format($converted, 0, '.', ',');

        if ($locale === 'ar') {
            return match ($currency) {
                'USD' => "{$num} دولار",
                'SAR' => "{$num} ر.س",
                'AED' => "{$num} د.إ",
                default => "\${$num}",
            };
        }

        return match ($currency) {
            'USD' => "\${$num}",
            'SAR' => "SAR {$num}",
            'AED' => "AED {$num}",
            default => "\${$num}",
        };
    }
}

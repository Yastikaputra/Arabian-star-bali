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

    public static function normalizeGoogleMapsEmbedUrl(?string $raw, string $locale = 'en', bool $resolveShortUrl = false): string
    {
        $input = trim(html_entity_decode((string) $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($input === '') {
            return '';
        }

        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $input, $m)) {
            $input = trim($m[1]);
        }

        if ($resolveShortUrl && preg_match('#^https?://(maps\.app\.goo\.gl|goo\.gl/maps)/#i', $input)) {
            try {
                $response = \Illuminate\Support\Facades\Http::timeout(4)
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                    ->get($input);
                $effective = (string) $response->effectiveUri();
                if ($effective !== '' && str_contains($effective, 'google.com/maps')) {
                    $input = $effective;
                }
            } catch (\Throwable) {
                // Keep original if server blocks outbound HTTP or offline
            }
        }

        if (str_contains($input, '/maps/embed') || str_contains($input, 'output=embed')) {
            return $input;
        }

        $hl = $locale === 'ar' ? 'ar' : 'en';

        // Exact pin coordinates (!3dLAT!4dLNG) take priority over viewport center
        if (preg_match('/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/', $input, $m)) {
            return "https://maps.google.com/maps?q={$m[1]},{$m[2]}&hl={$hl}&z=15&output=embed";
        }

        if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $input, $m)) {
            return "https://maps.google.com/maps?q={$m[1]},{$m[2]}&hl={$hl}&z=15&output=embed";
        }

        $parts = parse_url($input);
        if (! empty($parts['query'])) {
            parse_str($parts['query'], $qs);
            $q = $qs['q'] ?? $qs['query'] ?? null;
            if (is_string($q) && trim($q) !== '') {
                return 'https://maps.google.com/maps?q=' . rawurlencode(trim($q)) . "&hl={$hl}&z=15&output=embed";
            }
        }

        if (preg_match('#/maps/place/([^/?@]+)#', $input, $m)) {
            $place = urldecode(str_replace('+', ' ', $m[1]));

            return 'https://maps.google.com/maps?q=' . rawurlencode($place) . "&hl={$hl}&z=15&output=embed";
        }

        // Unresolvable short link (e.g. maps.app.goo.gl saved offline): avoid broken X-Frame-Options error
        if (preg_match('#^https?://(maps\.app\.goo\.gl|goo\.gl/maps)/#i', $input)) {
            return '';
        }

        if (str_contains($input, 'google.com/maps') || str_contains($input, 'maps.google.com')) {
            $sep = str_contains($input, '?') ? '&' : '?';

            return $input . $sep . "hl={$hl}&output=embed";
        }

        return 'https://maps.google.com/maps?q=' . rawurlencode($input) . "&hl={$hl}&z=15&output=embed";
    }
}

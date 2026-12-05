<?php

namespace App\Services;

use App\Models\WebsiteSetting;

class WhatsAppService
{
    public static function cleanNumber(): string
    {
        $raw = (string) WebsiteSetting::val('whatsapp_number', 'en', '6281238836262');
        $digits = preg_replace('/[^0-9]/', '', $raw);

        return $digits !== '' ? $digits : '6281238836262';
    }

    public static function isPlaceholder(): bool
    {
        return self::cleanNumber() === '6280000000000'
            && (string) WebsiteSetting::val('whatsapp_is_placeholder', 'en', '0') === '1';
    }

    public static function displayNumber(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $display = WebsiteSetting::val('whatsapp_display', $locale);
        if ($display) {
            return $display;
        }

        return '+' . self::cleanNumber();
    }

    public static function url(string $message): string
    {
        return 'https://wa.me/' . self::cleanNumber() . '?text=' . rawurlencode($message);
    }

    public static function generalMessage(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'ar') {
            return "مرحباً أرابيان ستار بالي، أرغب في الاستفسار عن حجز جولة خاصة أو سيارة مع سائق في بالي.\n\nتاريخ السفر:\nعدد الضيوف:\nموقع الاستلام:\nطلبات خاصة:\n\nيرجى تزويدي بمزيد من المعلومات حول التوافر والأسعار.";
        }

        return "Hello Arabian Star Bali, I would like to inquire about booking a private tour or car with driver in Bali.\n\nTravel Date:\nNumber of Guests:\nPickup Location:\nSpecial Requests:\n\nPlease provide more information about availability and pricing.";
    }

    public static function packageMessage(string $packageTitle, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'ar') {
            return "مرحباً أرابيان ستار بالي، أنا مهتم بحجز باقة {$packageTitle}.\n\nتاريخ السفر:\nعدد الضيوف:\nموقع الاستلام:\nطلبات خاصة:\n\nيرجى تزويدي بمزيد من المعلومات حول التوافر والأسعار.";
        }

        return "Hello Arabian Star Bali, I am interested in booking the {$packageTitle}.\n\nTravel Date:\nNumber of Guests:\nPickup Location:\nSpecial Requests:\n\nPlease provide more information about availability and pricing.";
    }

    public static function vehicleMessage(string $vehicleName, string $category, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'ar') {
            return "مرحباً أرابيان ستار بالي، أنا مهتم بحجز سيارة {$vehicleName} ({$category}) مع سائق.\n\nتاريخ السفر:\nوقت الاستلام:\nعدد الضيوف:\nموقع الاستلام:\nطلبات خاصة:\n\nيرجى تزويدي بمزيد من المعلومات حول التوافر والأسعار.";
        }

        return "Hello Arabian Star Bali, I am interested in booking the {$vehicleName} ({$category}) with driver.\n\nTravel Date:\nPickup Time:\nNumber of Guests:\nPickup Location:\nSpecial Requests:\n\nPlease provide more information about availability and pricing.";
    }
}

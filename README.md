# Arabian Star Bali

Bilingual (**English / Arabic RTL**) full-stack Laravel web application for **Arabian Star Bali** (private tours, chauffeur-driven car rentals, and airport transfers in Bali).

## Features

- **Bilingual EN (`/en`) & AR (`/ar` RTL)**: Full route-preserving language switcher with country flags, `Cinzel` / `Marcellus` + `Instrument Sans` (EN) and `Amiri` + `Noto Sans Arabic` (AR) typography.
- **Dynamic Currency Conversion**: Automatic `USD` default (`$` / `دولار`) with live switcher for `USD`, `SAR`, `AED`, and `IDR`, configurable exchange rates in Admin Settings.
- **Public Pages**: Homepage, Tour Packages catalog (category filter, search, duration filter, price sorting), Package Detail pages, Vehicle Fleet (`Our Cars`), Gallery with keyboard-accessible lightbox, Airport Transfer rate estimator + WhatsApp message generator, How to Book, About Us, Contact Us form, and `/sitemap.xml`.
- **WhatsApp Integration**: Global configurable WhatsApp number, context-aware prefilled booking messages, floating WhatsApp chat button, and GA4/`dataLayer` conversion tracking.
- **Admin Dashboard (`/admin/login`)**: Manage Tour Packages, Vehicle Fleet, Airport Transfer Zones, Gallery photos, Reviews, Contact Messages, and Website Settings.

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Then open:
- English: `http://127.0.0.1:8000/en`
- Arabic (RTL): `http://127.0.0.1:8000/ar`
- Admin Login: `http://127.0.0.1:8000/admin/login`
  - Seeded Admin Email: `admin@arabianstarbali.example`
  - Seeded Admin Password: `ArabianStar2026!` *(change in production)*

## Testing

```bash
php artisan test
```

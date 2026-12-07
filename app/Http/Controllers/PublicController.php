<?php

namespace App\Http\Controllers;

use App\Models\AirportTransferZone;
use App\Models\ContactMessage;
use App\Models\Driver;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\TourPackage;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $vehicles = Vehicle::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $reviews = Review::active()
            ->orderBy('sort_order')
            ->get();

        $drivers = Driver::active()
            ->orderByDesc('is_lead')
            ->orderBy('sort_order')
            ->get();

        return view('public.home', compact('vehicles', 'reviews', 'drivers'));
    }

    public function packages(string $locale): RedirectResponse
    {
        return redirect()->route('cars.index', ['locale' => $locale], 301);
    }

    public function packageShow(string $locale): RedirectResponse
    {
        return redirect()->route('cars.index', ['locale' => $locale], 301);
    }

    public function cars(): View
    {
        $vehicles = Vehicle::active()
            ->orderBy('sort_order')
            ->get();

        return view('public.cars', compact('vehicles'));
    }

    public function gallery(Request $request): View
    {
        $category = $request->string('category')->toString();
        $query = GalleryItem::active()->orderBy('sort_order');

        if ($category !== '' && array_key_exists($category, GalleryItem::CATEGORIES)) {
            $query->where('category', $category);
        } else {
            $category = '';
        }

        $items = $query->get();

        return view('public.gallery', [
            'items' => $items,
            'activeCategory' => $category,
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function airportTransfer(): View
    {
        $zones = AirportTransferZone::active()
            ->orderBy('sort_order')
            ->get();

        return view('public.airport-transfer', compact('zones'));
    }

    public function howToBook(): View
    {
        return view('public.how-to-book');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function storeContact(Request $request, string $locale): RedirectResponse
    {
        // Basic honeypot check
        if ($request->filled('company_website')) {
            return back()->with('contact_success', __('site.contact.success_message'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::create([
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'phone' => $validated['phone'] ? strip_tags($validated['phone']) : null,
            'subject' => strip_tags($validated['subject']),
            'message' => strip_tags($validated['message']),
            'locale' => $locale,
            'is_read' => false,
        ]);

        return back()->with('contact_success', __('site.contact.success_message'));
    }

    public function sitemap(): Response
    {
        $staticRoutes = [
            'home',
            'cars.index',
            'airport-transfer.index',
            'gallery.index',
            'about',
            'how-to-book',
            'contact.index',
        ];

        $urls = [];
        foreach (['en', 'ar'] as $loc) {
            foreach ($staticRoutes as $routeName) {
                $urls[] = route($routeName, ['locale' => $loc]);
            }
        }

        return response()
            ->view('public.sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }

    public function switchCurrency(string $currency): RedirectResponse
    {
        if (in_array($currency, \App\Support\SiteHelper::CURRENCIES, true)) {
            session(['currency' => $currency]);
        }

        return back();
    }
}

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

    public function tourIdeas(Request $request): View
    {
        $query = TourPackage::active()
            ->where('category', '!=', 'airport_transfer')
            ->where('category', '!=', 'daily_car_rental');

        $category = $request->string('category')->toString();
        if ($category !== '' && in_array($category, ['bali_full_day', 'nusa_penida', 'multi_day'], true)) {
            $query->where('category', $category);
        } else {
            $category = '';
        }

        $search = trim($request->string('q')->toString());
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title_en', 'like', $like)
                    ->orWhere('title_ar', 'like', $like)
                    ->orWhere('destinations_en', 'like', $like)
                    ->orWhere('destinations_ar', 'like', $like)
                    ->orWhere('short_description_en', 'like', $like)
                    ->orWhere('short_description_ar', 'like', $like);
            });
        }

        $packages = $query->orderBy('sort_order', 'asc')->get();

        return view('public.packages', [
            'packages' => $packages,
            'activeCategory' => $category,
            'searchQuery' => $search,
        ]);
    }

    public function tourIdeaShow(string $locale, string $slug): View
    {
        $package = TourPackage::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPackages = TourPackage::active()
            ->where('id', '!=', $package->id)
            ->where('category', '!=', 'airport_transfer')
            ->where('category', '!=', 'daily_car_rental')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('public.package-detail', compact('package', 'relatedPackages'));
    }

    public function packages(string $locale): RedirectResponse
    {
        return redirect()->route('tour-ideas.index', ['locale' => $locale], 301);
    }

    public function packageShow(string $locale, string $slug): RedirectResponse
    {
        return redirect()->route('tour-ideas.show', ['locale' => $locale, 'slug' => $slug], 301);
    }

    public function thingsToDo(): View
    {
        return view('public.things-to-do');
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

    public function airportTransfer(string $locale): RedirectResponse
    {
        return redirect()->route('cars.index', ['locale' => $locale], 301);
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
        $tourIdeas = TourPackage::active()
            ->where('category', '!=', 'airport_transfer')
            ->where('category', '!=', 'daily_car_rental')
            ->orderBy('sort_order')
            ->get();

        $staticRoutes = [
            'home',
            'cars.index',
            'tour-ideas.index',
            'gallery.index',
            'things-to-do.index',
            'about',
            'how-to-book',
            'contact.index',
        ];

        $urls = [];
        foreach (['en', 'ar'] as $loc) {
            foreach ($staticRoutes as $routeName) {
                $urls[] = route($routeName, ['locale' => $loc]);
            }
            foreach ($tourIdeas as $idea) {
                $urls[] = route('tour-ideas.show', ['locale' => $loc, 'slug' => $idea->slug]);
            }
        }

        return response()
            ->view('public.sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }

    public function switchCurrency(Request $request, string $currency): RedirectResponse
    {
        $currency = strtoupper($currency);
        if (in_array($currency, \App\Support\SiteHelper::CURRENCIES, true)) {
            session(['currency' => $currency]);
            \Illuminate\Support\Facades\Cookie::queue(
                'arabian_currency',
                $currency,
                60 * 24 * 30,
                '/',
                null,
                $request->isSecure(),
                true
            );
        }

        $redirectTo = (string) $request->query('redirect', '');
        $response = ($redirectTo !== '' && str_starts_with($redirectTo, '/') && ! str_starts_with($redirectTo, '//'))
            ? redirect($redirectTo)
            : back();

        return $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}

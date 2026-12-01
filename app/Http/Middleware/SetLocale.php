<?php

namespace App\Http\Middleware;

use App\Models\WebsiteSetting;
use App\Support\SiteHelper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        if (! in_array($locale, ['en', 'ar'], true)) {
            $locale = 'en';
        }

        App::setLocale($locale);
        URL::defaults(['locale' => $locale]);

        View::share('currentLocale', $locale);
        View::share('isRtl', $locale === 'ar');
        View::share('siteSettings', WebsiteSetting::getAllMap());
        View::share('activeCurrency', SiteHelper::activeCurrency($locale));

        return $next($request);
    }
}

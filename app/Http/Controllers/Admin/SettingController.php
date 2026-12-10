<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $settings = WebsiteSetting::orderBy('group')->orderBy('id')->get()->keyBy('key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = [
            'company_name',
            'company_tagline',
            'legal_entity_name',
            'business_nib',
            'legal_ahu_number',
            'whatsapp_number',
            'whatsapp_display',
            'contact_email',
            'office_address',
            'operating_hours',
            'hours_monday',
            'hours_tuesday',
            'hours_wednesday',
            'hours_thursday',
            'hours_friday',
            'hours_saturday',
            'hours_sunday',
            'google_maps_embed_url',
            'instagram_url',
            'facebook_url',
            'x_url',
            'youtube_url',
            'tiktok_url',
            'google_analytics_id',
            'seo_title',
            'seo_description',
            'default_currency',
            'usd_rate_idr',
            'sar_rate_idr',
            'aed_rate_idr',
        ];

        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'site_logo_file' => ['nullable', 'image', 'max:2048'],
        ]);

        foreach ($keys as $key) {
            if (isset($validated['settings'][$key])) {
                $valEn = $validated['settings'][$key]['en'] ?? '';
                $valAr = $validated['settings'][$key]['ar'] ?? $valEn;

                if ($key === 'google_maps_embed_url' && trim((string) $valEn) !== '') {
                    $normalizedEn = \App\Support\SiteHelper::normalizeGoogleMapsEmbedUrl($valEn, 'en', true);
                    $normalizedAr = \App\Support\SiteHelper::normalizeGoogleMapsEmbedUrl($valAr, 'ar', true);
                    if ($normalizedEn !== '') {
                        $valEn = $normalizedEn;
                    }
                    if ($normalizedAr !== '') {
                        $valAr = $normalizedAr;
                    }
                }

                WebsiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    ['value_en' => $valEn, 'value_ar' => $valAr]
                );
            }
        }

        $isPlaceholder = $request->boolean('whatsapp_is_placeholder') ? '1' : '0';
        WebsiteSetting::query()->where('key', 'whatsapp_is_placeholder')->update([
            'value_en' => $isPlaceholder,
            'value_ar' => $isPlaceholder,
        ]);

        if ($request->boolean('remove_site_logo')) {
            WebsiteSetting::query()->where('key', 'site_logo')->update([
                'value_en' => '',
                'value_ar' => '',
            ]);
        } elseif ($request->hasFile('site_logo_file')) {
            $logoPath = $this->storePublicUpload($request->file('site_logo_file'), 'branding');
            WebsiteSetting::query()->where('key', 'site_logo')->update([
                'value_en' => $logoPath,
                'value_ar' => $logoPath,
            ]);
        }

        WebsiteSetting::clearCache();

        return back()->with('status', 'Website settings updated successfully.');
    }
}

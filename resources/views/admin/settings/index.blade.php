@extends('layouts.admin')

@section('title', 'Website Settings')

@section('content')
    <div class="mb-7">
        <h1 class="font-heading text-3xl text-[#EFE9DA]">Website &amp; Contact Settings</h1>
        <p class="text-sm text-[#A79F8B] mt-1">Update the global WhatsApp number, contact channels, Google Maps URL, Google Analytics ID, and SEO metadata.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-8 bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 sm:p-8">
        @csrf
        @method('PUT')

        {{-- WhatsApp Configuration --}}
        <section class="space-y-4">
            <h2 class="font-heading text-xl text-[#F3D88A] border-b border-[#E0B34E]/20 pb-2">Global WhatsApp Configuration</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="wa-num" class="block text-xs text-[#A79F8B] mb-1.5">WhatsApp Number (digits only with country code, e.g. 6281234567890)</label>
                    <input id="wa-num" type="text" name="settings[whatsapp_number][en]" value="{{ $settings['whatsapp_number']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="wa-disp-en" class="block text-xs text-[#A79F8B] mb-1.5">Display Number (EN)</label>
                    <input id="wa-disp-en" type="text" name="settings[whatsapp_display][en]" value="{{ $settings['whatsapp_display']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="wa-disp-ar" class="block text-xs text-[#A79F8B] mb-1.5">Display Number (AR)</label>
                    <input id="wa-disp-ar" type="text" name="settings[whatsapp_display][ar]" dir="rtl" value="{{ $settings['whatsapp_display']->value_ar ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 text-sm text-[#EFE9DA]">
                        <input type="checkbox" name="whatsapp_is_placeholder" value="1" @checked(($settings['whatsapp_is_placeholder']->value_en ?? '1') === '1')
                               class="rounded border-[#E0B34E]/40 bg-black text-[#E0B34E]">
                        <span>Show placeholder notice banner (uncheck once official number is saved)</span>
                    </label>
                </div>
            </div>
        </section>

        {{-- Contact & Map --}}
        <section class="space-y-4">
            <h2 class="font-heading text-xl text-[#F3D88A] border-b border-[#E0B34E]/20 pb-2">Contact Information &amp; Google Maps</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="contact-email" class="block text-xs text-[#A79F8B] mb-1.5">Contact Email</label>
                    <input id="contact-email" type="text" name="settings[contact_email][en]" value="{{ $settings['contact_email']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="maps-url" class="block text-xs text-[#A79F8B] mb-1.5">Google Maps URL or &lt;iframe&gt; Embed Code</label>
                    <input id="maps-url" type="text" name="settings[google_maps_embed_url][en]" value="{{ $settings['google_maps_embed_url']->value_en ?? '' }}"
                           placeholder="Paste Google Maps link, coordinates, or <iframe> code"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    <p class="text-[11px] text-[#A79F8B] mt-1">Supports Google Maps share URLs or Share &rarr; Embed a map &lt;iframe&gt; code (auto-converted to embed format).</p>
                </div>
                <div>
                    <label for="addr-en" class="block text-xs text-[#A79F8B] mb-1.5">Office Address (EN)</label>
                    <textarea id="addr-en" name="settings[office_address][en]" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ $settings['office_address']->value_en ?? '' }}</textarea>
                </div>
                <div>
                    <label for="addr-ar" class="block text-xs text-[#A79F8B] mb-1.5">Office Address (AR)</label>
                    <textarea id="addr-ar" name="settings[office_address][ar]" dir="rtl" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ $settings['office_address']->value_ar ?? '' }}</textarea>
                </div>
                <div>
                    <label for="hours-en" class="block text-xs text-[#A79F8B] mb-1.5">Operating Hours (EN)</label>
                    <input id="hours-en" type="text" name="settings[operating_hours][en]" value="{{ $settings['operating_hours']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="hours-ar" class="block text-xs text-[#A79F8B] mb-1.5">Operating Hours (AR)</label>
                    <input id="hours-ar" type="text" name="settings[operating_hours][ar]" dir="rtl" value="{{ $settings['operating_hours']->value_ar ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
            </div>
        </section>

        {{-- Footer Daily Working Hours --}}
        <section class="space-y-4">
            <h2 class="font-heading text-xl text-[#F3D88A] border-b border-[#E0B34E]/20 pb-2">Footer Working Hours (Per Day)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    'hours_monday' => 'Monday',
                    'hours_tuesday' => 'Tuesday',
                    'hours_wednesday' => 'Wednesday',
                    'hours_thursday' => 'Thursday',
                    'hours_friday' => 'Friday',
                    'hours_saturday' => 'Saturday',
                    'hours_sunday' => 'Sunday',
                ] as $hourKey => $dayLabel)
                    <div>
                        <label for="{{ $hourKey }}" class="block text-xs text-[#A79F8B] mb-1.5">{{ $dayLabel }}</label>
                        <input id="{{ $hourKey }}" type="text" name="settings[{{ $hourKey }}][en]" value="{{ $settings[$hourKey]->value_en ?? '09:00 - 21:00' }}"
                               placeholder="09:00 - 21:00"
                               class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Brand, Social & Analytics --}}
        <section class="space-y-4">
            <h2 class="font-heading text-xl text-[#F3D88A] border-b border-[#E0B34E]/20 pb-2">Branding, Social Links &amp; Analytics</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="cname-en" class="block text-xs text-[#A79F8B] mb-1.5">Company Name (EN)</label>
                    <input id="cname-en" type="text" name="settings[company_name][en]" value="{{ $settings['company_name']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="cname-ar" class="block text-xs text-[#A79F8B] mb-1.5">Company Name (AR)</label>
                    <input id="cname-ar" type="text" name="settings[company_name][ar]" dir="rtl" value="{{ $settings['company_name']->value_ar ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="legal-entity-name" class="block text-xs text-[#A79F8B] mb-1.5">Legal Entity / Company Name (PT)</label>
                    <input id="legal-entity-name" type="text" name="settings[legal_entity_name][en]" value="{{ $settings['legal_entity_name']->value_en ?? 'PT. Arizen Wisata Nusantara' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="business-nib" class="block text-xs text-[#A79F8B] mb-1.5">Business Registration / NIB Number</label>
                    <input id="business-nib" type="text" name="settings[business_nib][en]" value="{{ $settings['business_nib']->value_en ?? '2506260017445' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div class="md:col-span-2">
                    <label for="legal-ahu-number" class="block text-xs text-[#A79F8B] mb-1.5">SK Kemenkumham / AHU Registration Number</label>
                    <input id="legal-ahu-number" type="text" name="settings[legal_ahu_number][en]" value="{{ $settings['legal_ahu_number']->value_en ?? 'AHU-A000918.AH.01.31.Tahun 2026' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="tag-en" class="block text-xs text-[#A79F8B] mb-1.5">Footer Description (EN)</label>
                    <textarea id="tag-en" name="settings[company_tagline][en]" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ $settings['company_tagline']->value_en ?? '' }}</textarea>
                </div>
                <div>
                    <label for="tag-ar" class="block text-xs text-[#A79F8B] mb-1.5">Footer Description (AR)</label>
                    <textarea id="tag-ar" name="settings[company_tagline][ar]" dir="rtl" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ $settings['company_tagline']->value_ar ?? '' }}</textarea>
                </div>

                <div>
                    <label for="fb-url" class="block text-xs text-[#A79F8B] mb-1.5">Facebook URL</label>
                    <input id="fb-url" type="url" name="settings[facebook_url][en]" value="{{ $settings['facebook_url']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="ig-url" class="block text-xs text-[#A79F8B] mb-1.5">Instagram URL</label>
                    <input id="ig-url" type="url" name="settings[instagram_url][en]" value="{{ $settings['instagram_url']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="x-url" class="block text-xs text-[#A79F8B] mb-1.5">X (Twitter) URL</label>
                    <input id="x-url" type="url" name="settings[x_url][en]" value="{{ $settings['x_url']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="yt-url" class="block text-xs text-[#A79F8B] mb-1.5">YouTube URL</label>
                    <input id="yt-url" type="url" name="settings[youtube_url][en]" value="{{ $settings['youtube_url']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="tt-url" class="block text-xs text-[#A79F8B] mb-1.5">TikTok URL</label>
                    <input id="tt-url" type="url" name="settings[tiktok_url][en]" value="{{ $settings['tiktok_url']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="ga-id" class="block text-xs text-[#A79F8B] mb-1.5">Google Analytics 4 Measurement ID (e.g. G-XXXXXXXXXX)</label>
                    <input id="ga-id" type="text" name="settings[google_analytics_id][en]" value="{{ $settings['google_analytics_id']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div class="md:col-span-2">
                    <label for="site_logo_file" class="block text-xs text-[#A79F8B] mb-1.5">Upload Custom Logo (leave empty to keep default Gold Arabian Star emblem)</label>
                    <input id="site_logo_file" type="file" name="site_logo_file" accept="image/*" class="text-sm text-[#A79F8B] file:me-3 file:px-4 file:py-2 file:rounded-lg file:border-0 file:bg-[#E0B34E] file:text-black file:font-semibold">
                    @if(!empty($settings['site_logo']->value_en))
                        <label class="inline-flex items-center gap-2 ms-4 text-xs text-red-300">
                            <input type="checkbox" name="remove_site_logo" value="1"> Reset to default gold SVG logo
                        </label>
                    @endif
                </div>
            </div>
        </section>

        {{-- Currency & Exchange Rates --}}
        <section class="space-y-4">
            <h2 class="font-heading text-xl text-[#F3D88A] border-b border-[#E0B34E]/20 pb-2">Currency &amp; Exchange Rates (from Base IDR)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label for="def-curr-en" class="block text-xs text-[#A79F8B] mb-1.5">Default Currency (EN)</label>
                    <select id="def-curr-en" name="settings[default_currency][en]" class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                        @foreach(\App\Support\SiteHelper::CURRENCIES as $code)
                            <option value="{{ $code }}" @selected(($settings['default_currency']->value_en ?? 'USD') === $code)>{{ $code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="def-curr-ar" class="block text-xs text-[#A79F8B] mb-1.5">Default Currency (AR)</label>
                    <select id="def-curr-ar" name="settings[default_currency][ar]" class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                        @foreach(\App\Support\SiteHelper::CURRENCIES as $code)
                            <option value="{{ $code }}" @selected(($settings['default_currency']->value_ar ?? 'USD') === $code)>{{ $code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="rate-usd" class="block text-xs text-[#A79F8B] mb-1.5">1 USD = IDR</label>
                    <input id="rate-usd" type="number" step="1" min="1" name="settings[usd_rate_idr][en]" value="{{ $settings['usd_rate_idr']->value_en ?? '16000' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="rate-sar" class="block text-xs text-[#A79F8B] mb-1.5">1 SAR = IDR</label>
                    <input id="rate-sar" type="number" step="1" min="1" name="settings[sar_rate_idr][en]" value="{{ $settings['sar_rate_idr']->value_en ?? '4260' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="rate-aed" class="block text-xs text-[#A79F8B] mb-1.5">1 AED = IDR</label>
                    <input id="rate-aed" type="number" step="1" min="1" name="settings[aed_rate_idr][en]" value="{{ $settings['aed_rate_idr']->value_en ?? '4350' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
            </div>
        </section>

        {{-- SEO Metadata --}}
        <section class="space-y-4">
            <h2 class="font-heading text-xl text-[#F3D88A] border-b border-[#E0B34E]/20 pb-2">English &amp; Arabic SEO Metadata</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="seo-title-en" class="block text-xs text-[#A79F8B] mb-1.5">Default SEO Title (EN)</label>
                    <input id="seo-title-en" type="text" name="settings[seo_title][en]" value="{{ $settings['seo_title']->value_en ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="seo-title-ar" class="block text-xs text-[#A79F8B] mb-1.5">Default SEO Title (AR)</label>
                    <input id="seo-title-ar" type="text" name="settings[seo_title][ar]" dir="rtl" value="{{ $settings['seo_title']->value_ar ?? '' }}"
                           class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="seo-desc-en" class="block text-xs text-[#A79F8B] mb-1.5">Meta Description (EN)</label>
                    <textarea id="seo-desc-en" name="settings[seo_description][en]" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ $settings['seo_description']->value_en ?? '' }}</textarea>
                </div>
                <div>
                    <label for="seo-desc-ar" class="block text-xs text-[#A79F8B] mb-1.5">Meta Description (AR)</label>
                    <textarea id="seo-desc-ar" name="settings[seo_description][ar]" dir="rtl" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ $settings['seo_description']->value_ar ?? '' }}</textarea>
                </div>
            </div>
        </section>

        <div class="flex justify-end pt-4 border-t border-[#E0B34E]/20">
            <button type="submit" class="min-h-[46px] px-7 py-2.5 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                Save Website Settings
            </button>
        </div>
    </form>

    {{-- Admin Account & Password Update --}}
    <form method="POST" action="{{ route('admin.account.password') }}" class="mt-8 space-y-5 bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <h2 class="font-heading text-xl text-[#F3D88A] border-b border-[#E0B34E]/20 pb-2">Admin Account &amp; Change Password</h2>
            <p class="text-xs text-[#A79F8B] mt-2">Update your login email or password. Enter your current password to confirm changes.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="admin-email" class="block text-xs text-[#A79F8B] mb-1.5">Admin Login Email *</label>
                <input id="admin-email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="current-password" class="block text-xs text-[#A79F8B] mb-1.5">Current Password *</label>
                <input id="current-password" type="password" name="current_password" required autocomplete="current-password"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="new-password" class="block text-xs text-[#A79F8B] mb-1.5">New Password (min. 8 characters) *</label>
                <input id="new-password" type="password" name="password" required minlength="8" autocomplete="new-password"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="confirm-password" class="block text-xs text-[#A79F8B] mb-1.5">Confirm New Password *</label>
                <input id="confirm-password" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-[#E0B34E]/20">
            <button type="submit" class="min-h-[44px] px-6 py-2.5 rounded-lg bg-[#E0B34E]/20 border border-[#E0B34E]/60 text-[#F3D88A] text-sm font-semibold hover:bg-[#E0B34E] hover:text-black transition-colors">
                Update Password &amp; Email
            </button>
        </div>
    </form>
@endsection

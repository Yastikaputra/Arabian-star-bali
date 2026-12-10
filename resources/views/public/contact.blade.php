@extends('layouts.app')

@section('content')
    @php
        $email = \App\Models\WebsiteSetting::val('contact_email', $currentLocale);
        $address = \App\Models\WebsiteSetting::val('office_address', $currentLocale);
        $hours = \App\Models\WebsiteSetting::val('operating_hours', $currentLocale);
        $legalEntity = \App\Models\WebsiteSetting::val('legal_entity_name', $currentLocale, 'PT. Arizen Wisata Nusantara');
        $businessNib = \App\Models\WebsiteSetting::val('business_nib', $currentLocale, '2506260017445');
        $legalAhu = \App\Models\WebsiteSetting::val('legal_ahu_number', $currentLocale, 'AHU-A000918.AH.01.31.Tahun 2026');
        $rawMapsUrl = \App\Models\WebsiteSetting::val('google_maps_embed_url', 'en');
        $mapsUrl = \App\Support\SiteHelper::normalizeGoogleMapsEmbedUrl($rawMapsUrl, $currentLocale);
        if ($mapsUrl === '' && $address) {
            $mapsUrl = \App\Support\SiteHelper::normalizeGoogleMapsEmbedUrl($address, $currentLocale);
        }
        $waUrl = \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::generalMessage($currentLocale));
    @endphp

    <section class="bg-white border-b border-[#ECECEC] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#8A6008]">{{ __('site.contact.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#444444] max-w-2xl mx-auto mt-5 leading-relaxed">{{ __('site.contact.page_subtitle') }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 bg-white">
        @if(\App\Services\WhatsAppService::isPlaceholder())
            <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[4px] px-5 py-3.5 mb-10 text-xs sm:text-sm text-[#444444] text-center">
                {{ __('site.contact.placeholder_notice') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            {{-- Contact Info & Google Maps --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6 space-y-5">
                    <div>
                        <h2 class="text-xs uppercase tracking-[0.12em] font-semibold text-[#8A6008] mb-1">{{ __('site.contact.whatsapp_label') }}</h2>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track="contact_page"
                           class="text-base font-medium text-[#111111] hover:text-[#8A6008]" dir="ltr">
                            {{ \App\Services\WhatsAppService::displayNumber($currentLocale) }}
                        </a>
                    </div>

                    <div>
                        <h2 class="text-xs uppercase tracking-[0.12em] font-semibold text-[#8A6008] mb-1">{{ __('site.contact.email_label') }}</h2>
                        <a href="mailto:{{ $email }}" class="text-base text-[#111111] hover:text-[#8A6008] break-all" dir="ltr">
                            {{ $email }}
                        </a>
                    </div>

                    <div>
                        <h2 class="text-xs uppercase tracking-[0.12em] font-semibold text-[#8A6008] mb-1">{{ __('site.contact.address_label') }}</h2>
                        <p class="text-sm text-[#444444] leading-relaxed">{{ $address }}</p>
                    </div>

                    <div>
                        <h2 class="text-xs uppercase tracking-[0.12em] font-semibold text-[#8A6008] mb-1">{{ __('site.contact.hours_label') }}</h2>
                        <p class="text-sm text-[#444444]">{{ $hours }}</p>
                    </div>

                    @if($legalEntity || $legalAhu || $businessNib)
                        <div class="pt-4 border-t border-[#E5E5E5] space-y-1">
                            <h2 class="text-xs uppercase tracking-[0.12em] font-semibold text-[#8A6008] mb-1">{{ __('site.footer.legal_label') }}</h2>
                            @if($legalEntity)
                                <p class="text-sm font-medium text-[#2B2418]" dir="ltr">{{ $legalEntity }}</p>
                            @endif
                            @if($businessNib)
                                <p class="text-xs text-[#555555]" dir="ltr">{{ __('site.footer.nib_label') }} : {{ $businessNib }}</p>
                            @endif
                            @if($legalAhu)
                                <p class="text-xs text-[#555555]" dir="ltr">{{ __('site.footer.ahu_label') }} : {{ $legalAhu }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                @if($mapsUrl)
                    <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] overflow-hidden">
                        <div class="px-5 py-3 border-b border-[#E5E5E5]">
                            <h2 class="font-heading text-base text-[#111111]">{{ __('site.contact.map_title') }}</h2>
                        </div>
                        <div class="aspect-[16/10] bg-neutral-100">
                            <iframe
                                src="{{ $mapsUrl }}"
                                title="{{ __('site.contact.map_title') }}"
                                width="600"
                                height="375"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-full border-0">
                            </iframe>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-7 bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6 sm:p-8">
                <h2 class="font-heading text-2xl text-[#111111] mb-6">{{ __('site.contact.form_title') }}</h2>

                @if(session('contact_success'))
                    <div class="mb-6 rounded-[4px] border border-emerald-600/40 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                        {{ session('contact_success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store', ['locale' => $currentLocale]) }}" class="space-y-5">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <label for="company_website">Website</label>
                        <input id="company_website" type="text" name="company_website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-name" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.contact.name') }} *</label>
                            <input id="contact-name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   placeholder="{{ __('site.contact.name_placeholder') }}"
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">
                            @error('name')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="contact-email" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.contact.email') }} *</label>
                            <input id="contact-email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="{{ __('site.contact.email_placeholder') }}"
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">
                            @error('email')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-phone" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.contact.phone') }}</label>
                            <input id="contact-phone"
                                   type="text"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="{{ __('site.contact.phone_placeholder') }}"
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">
                            @error('phone')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="contact-subject" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.contact.subject') }} *</label>
                            <input id="contact-subject"
                                   type="text"
                                   name="subject"
                                   value="{{ old('subject') }}"
                                   required
                                   placeholder="{{ __('site.contact.subject_placeholder') }}"
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">
                            @error('subject')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.contact.message') }} *</label>
                        <textarea id="contact-message"
                                  name="message"
                                  rows="5"
                                  required
                                  placeholder="{{ __('site.contact.message_placeholder') }}"
                                  class="w-full px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-bronze">
                        {{ __('site.contact.send_button') }}
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

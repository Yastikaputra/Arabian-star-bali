@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-[#ECECEC] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#8A6008]">{{ __('site.about.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#444444] max-w-2xl mx-auto mt-5 leading-relaxed">{{ __('site.about.page_subtitle') }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16 space-y-14 bg-white">
        {{-- Company Introduction --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-4" data-reveal>
                <h2 class="font-heading text-2xl sm:text-3xl text-[#111111]">{{ __('site.about.intro_title') }}</h2>
                <p class="text-base text-[#333333] leading-relaxed">
                    {{ __('site.about.intro_body') }}
                </p>
                @php
                    $legalEntity = \App\Models\WebsiteSetting::val('legal_entity_name', $currentLocale, 'PT. Arizen Wisata Nusantara');
                    $businessNib = \App\Models\WebsiteSetting::val('business_nib', $currentLocale, '2506260017445');
                    $legalAhu = \App\Models\WebsiteSetting::val('legal_ahu_number', $currentLocale, 'AHU-A000918.AH.01.31.Tahun 2026');
                @endphp
                <div class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[6px] p-4 space-y-1 text-sm">
                    <span class="block text-xs uppercase tracking-[0.12em] font-semibold text-[#7A5406]">{{ __('site.footer.legal_label') }}</span>
                    <p class="font-semibold text-[#2B2418]" dir="ltr">{{ $legalEntity }}</p>
                    <p class="text-xs text-[#5A503E]" dir="ltr">{{ __('site.footer.nib_label') }} : {{ $businessNib }} &middot; {{ __('site.footer.ahu_label') }} : {{ $legalAhu }}</p>
                </div>
            </div>
            <div class="lg:col-span-6" data-reveal>
                <div class="aspect-[4/3] rounded-[8px] overflow-hidden border border-[#E5E5E5] bg-neutral-100">
                    <img src="{{ asset('images/packages/bali-multiday.jpg') }}"
                         alt="{{ __('site.brand') }}"
                         width="1000"
                         height="747"
                         loading="lazy"
                         class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <hr class="border-[#ECECEC]">

        {{-- Our Services + Our Commitment --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-6 bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-7 sm:p-8" data-reveal>
                <h2 class="font-heading text-2xl text-[#8A6008] mb-5">{{ __('site.about.services_title') }}</h2>
                <ul class="space-y-3.5 text-sm sm:text-base text-[#333333]">
                    @foreach(__('site.about.services_items') as $svc)
                        <li class="flex items-start gap-3">
                            <span class="mt-2 w-2 h-2 rounded-full bg-[#8A6008] shrink-0" aria-hidden="true"></span>
                            <span>{{ $svc }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-6 bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-7 sm:p-8 flex flex-col justify-between" data-reveal>
                <div>
                    <h2 class="font-heading text-2xl text-[#8A6008] mb-4">{{ __('site.about.commitment_title') }}</h2>
                    <p class="text-sm sm:text-base text-[#333333] leading-relaxed">
                        {{ __('site.about.commitment_body') }}
                    </p>
                </div>
                <div class="mt-6 pt-5 border-t border-[#E5E5E5]">
                    <a href="{{ route('how-to-book', ['locale' => $currentLocale]) }}" class="text-sm font-semibold text-[#8A6008] hover:underline">
                        {{ __('site.nav.how_to_book') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Professional Driver & Comfortable Journey --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <article class="border-t-2 border-[#E0B34E] pt-5" data-reveal>
                <h2 class="font-heading text-2xl text-[#111111] mb-3">{{ __('site.about.driver_title') }}</h2>
                <p class="text-sm sm:text-base text-[#444444] leading-relaxed">
                    {{ __('site.about.driver_body') }}
                </p>
            </article>
            <article class="border-t-2 border-[#E0B34E] pt-5" data-reveal>
                <h2 class="font-heading text-2xl text-[#111111] mb-3">{{ __('site.about.comfort_title') }}</h2>
                <p class="text-sm sm:text-base text-[#444444] leading-relaxed">
                    {{ __('site.about.comfort_body') }}
                </p>
            </article>
        </div>

        {{-- Bottom CTA --}}
        <div class="bg-[#7A5406] text-white rounded-[6px] p-8 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6" data-reveal>
            <div>
                <h2 class="font-heading text-2xl sm:text-3xl text-[#F3D88A] mb-2">{{ __('site.about.cta_title') }}</h2>
                <p class="text-sm sm:text-base text-white/90">{{ __('site.about.cta_body') }}</p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-[4px] border border-white/60 text-sm font-semibold text-white hover:bg-white hover:text-[#7A5406] transition-colors">
                    {{ __('site.hero.cta_packages') }}
                </a>
                <a href="{{ \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::generalMessage($currentLocale)) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-wa-track="about_cta"
                   class="btn-gold">
                    {{ __('site.nav.book_whatsapp') }}
                </a>
            </div>
        </div>
    </section>
@endsection

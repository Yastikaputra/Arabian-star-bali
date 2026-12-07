@extends('layouts.app')

@section('content')
    @php
        $waGeneralUrl = \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::generalMessage($currentLocale));
        $fromRate = \App\Support\SiteHelper::formatPrice(560000);
        $maxRate = \App\Support\SiteHelper::formatPrice(2400000);
    @endphp

    {{-- 1. Full-Bleed Scenic Hero Banner (with transparent header floating over top) --}}
    <section class="relative overflow-hidden bg-[#2B2418] min-h-screen min-h-[100svh] pt-20 flex items-center justify-center">
        <div class="absolute inset-0">
            <img
                src="{{ asset('images/hero/uluwatu-sunset.jpg') }}"
                alt="{{ __('site.hero.image_alt') }}"
                width="1376"
                height="768"
                fetchpriority="high"
                class="w-full h-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/55"></div>
        </div>

        <div class="relative w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 text-center">
            <h1 class="font-heading text-3xl sm:text-5xl text-white leading-tight mb-3 drop-shadow">
                {{ __('site.hero.headline') }}
            </h1>
            <p class="text-base sm:text-2xl text-[#F3D88A] font-medium leading-snug max-w-2xl mx-auto mb-5 drop-shadow">
                {{ strtr(__('site.hero.subheadline'), ['$35' => $fromRate, '35 دولار' => $fromRate]) }}
            </p>
            <p class="text-xs sm:text-sm text-white/95 tracking-wide">
                {{ implode('  *  ', __('site.hero.points')) }}
            </p>
        </div>
    </section>

    {{-- 2. Welcome & Direct Booking Section --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-reveal>
            <h2 class="font-heading text-2xl sm:text-4xl text-[#7A5406]">
                {{ __('site.welcome.heading') }}
            </h2>
            <p class="mt-4 text-sm sm:text-base text-[#2B2418] leading-relaxed max-w-2xl mx-auto">
                {{ __('site.welcome.body') }}
            </p>
            <p class="mt-5 text-sm font-semibold text-[#2B2418]">
                {{ __('site.welcome.prompt') }}
            </p>

            <div class="mt-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3.5">
                <a href="{{ $waGeneralUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-wa-track="welcome_whatsapp"
                   class="btn-bronze"
                   dir="ltr">
                    <svg class="w-4 h-4 text-[#F3D88A] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.77 14.02c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.27-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.17.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.12.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.39-.24.65-.14.27.1 1.69.8 1.98.94.29.14.48.22.55.34.07.12.07.69-.17 1.37z"/>
                    </svg>
                    <span>{{ __('site.hero.cta_whatsapp') }}</span>
                </a>
                <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="btn-gold">
                    {{ __('site.hero.cta_packages') }}
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Fleet Collage Showcase + Value & Booking Policy + BOOK A CAR NOW Band (matching balihiredriver.com) --}}
    <section class="bg-white pb-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
                @foreach([
                    ['src' => 'images/cars/toyota-avanza.jpg', 'name' => 'Avanza / Xenia Facelift'],
                    ['src' => 'images/cars/suzuki-xl7.jpg', 'name' => 'Suzuki XL7'],
                    ['src' => 'images/cars/toyota-innova-reborn.jpg', 'name' => 'Toyota Innova Reborn'],
                    ['src' => 'images/cars/toyota-innova-zenix.jpg', 'name' => 'Toyota Innova Zenix'],
                    ['src' => 'images/cars/toyota-hiace-premio.jpg', 'name' => 'Toyota Hiace Premio'],
                    ['src' => 'images/cars/toyota-alphard.jpg', 'name' => 'Toyota Alphard'],
                ] as $carImg)
                    <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}"
                       class="block bg-white p-2.5 border border-[#ECE4D3] rounded-[6px] shadow-[0_3px_14px_rgba(43,36,24,0.08)] transition-transform duration-300 hover:-translate-y-1">
                        <img src="{{ asset($carImg['src']) }}" alt="{{ $carImg['name'] }}" width="1000" height="750" loading="lazy" class="w-full aspect-[4/3] object-cover">
                    </a>
                @endforeach
            </div>

            <p class="text-center text-sm sm:text-base text-[#4A4235] leading-relaxed max-w-3xl mx-auto">
                {{ __('site.fleet_band.summary') }}
            </p>
        </div>
    </section>

    <div class="bg-[#7A5406] py-5">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="btn-gold uppercase">
                {{ __('site.fleet_band.cta') }}
            </a>
        </div>
    </div>

    {{-- 4. Full-Width Charter Inclusions Band (matching balihiredriver.com mid photo band) --}}
    <section class="relative overflow-hidden bg-[#4A3408] py-14 sm:py-16">
        <div class="absolute inset-0">
            <img src="{{ asset('images/packages/bali-multiday.jpg') }}" alt="{{ __('site.highlight_band.heading') }}" width="1000" height="747" loading="lazy" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-[#3B2905]/65"></div>
        </div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white" data-reveal>
            <h2 class="font-heading text-2xl sm:text-4xl text-[#F3D88A] mb-5">{{ __('site.highlight_band.heading') }}</h2>
            <ul class="space-y-2 text-sm sm:text-base text-white/95">
                @foreach(__('site.highlight_band.points') as $pt)
                    <li>* {{ $pt }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- 5. Tour Ideas Photo Collage + Summary + TOUR IDEAS View-More Band (matching balihiredriver.com) --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
                @foreach([
                    ['src' => 'images/packages/ubud-highlights.jpg', 'alt' => 'Ubud Rice Terraces'],
                    ['src' => 'images/packages/kintamani-volcano.jpg', 'alt' => 'Mount Batur Kintamani'],
                    ['src' => 'images/packages/nusa-penida-west.jpg', 'alt' => 'Kelingking Beach Nusa Penida'],
                    ['src' => 'images/gallery/tirta-empul.jpg', 'alt' => 'Tirta Empul Bali'],
                    ['src' => 'images/packages/uluwatu-southern.jpg', 'alt' => 'Uluwatu Cliffside Temple'],
                    ['src' => 'images/packages/bali-multiday.jpg', 'alt' => 'Bali Highland Resort View'],
                    ['src' => 'images/gallery/jimbaran-dining.jpg', 'alt' => 'Jimbaran Bay Sunset Dinner'],
                    ['src' => 'images/gallery/ubud-coffee.jpg', 'alt' => 'Bali Highland Coffee Plantation'],
                ] as $destImg)
                    <a href="{{ route('tour-ideas.index', ['locale' => $currentLocale]) }}"
                       class="block bg-white p-1.5 shadow-[0_3px_14px_rgba(43,36,24,0.12)] transition-transform duration-300 hover:-translate-y-1">
                        <img src="{{ asset($destImg['src']) }}" alt="{{ $destImg['alt'] }}" width="1000" height="747" loading="lazy" class="w-full aspect-[4/3] object-cover">
                    </a>
                @endforeach
            </div>

            <p class="text-center text-sm sm:text-base text-[#4A4235] leading-relaxed max-w-3xl mx-auto">
                {{ __('site.tour_band.summary') }}
            </p>
        </div>
    </section>

    <div class="bg-[#7A5406] py-5">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <a href="{{ route('tour-ideas.index', ['locale' => $currentLocale]) }}" class="btn-gold uppercase">
                {{ __('site.tour_band.cta') }}
            </a>
        </div>
    </div>

    {{-- 6. Charter & Booking Policies (No Deposit, Free Cancellation, 10h Charter & Coverage Policy) --}}
    <section class="bg-[#FAF6EC] border-t border-[#ECE4D3] py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10" data-reveal>
                <h2 class="font-heading text-2xl sm:text-4xl text-[#7A5406]">{{ __('site.policies_home.heading') }}</h2>
                <div class="section-divider"></div>
                <p class="text-sm sm:text-base text-[#5A503E] mt-4 leading-relaxed">
                    {{ __('site.policies_home.subheading') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(__('site.policies_home.items') as $policy)
                    <div data-reveal class="bg-white border border-[#E5DEC9] rounded-[6px] p-6 flex flex-col">
                        <h3 class="font-heading text-lg text-[#7A5406] mb-2">{{ $policy['title'] }}</h3>
                        <p class="text-sm text-[#4A4235] leading-relaxed">
                            {{ strtr($policy['detail'], ['$35' => $fromRate, '$150' => $maxRate, '35 إلى 150 دولار' => "{$fromRate} إلى {$maxRate}"]) }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Guest Reviews --}}
    <section class="bg-white border-t border-[#ECE4D3] py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10" data-reveal>
                <h2 class="font-heading text-2xl sm:text-4xl text-[#7A5406]">{{ __('site.reviews.heading') }}</h2>
                <div class="section-divider"></div>
                <p class="text-sm sm:text-base text-[#5A503E] mt-4 leading-relaxed">{{ __('site.reviews.subheading') }}</p>
            </div>

            @php
                $realReviews = $reviews->where('is_placeholder', false);
            @endphp

            @if($realReviews->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($realReviews as $review)
                        <blockquote data-reveal class="bg-[#FAF6EC] border border-[#E6DEC8] rounded-[6px] p-6 flex flex-col justify-between">
                            <div>
                                @if($review->rating)
                                    <div class="flex items-center gap-1 text-[#E0B34E] text-sm mb-3" aria-label="{{ $review->rating }} out of 5">
                                        @for($star = 1; $star <= 5; $star++)
                                            <span aria-hidden="true">{{ $star <= $review->rating ? '★' : '☆' }}</span>
                                        @endfor
                                        <span class="ms-1 text-xs font-semibold text-[#7A5406]">{{ $review->rating }}.0</span>
                                    </div>
                                @endif
                                <p class="text-sm sm:text-base text-[#2B2418] leading-relaxed mb-5">
                                    "{{ $review->localized('content', $currentLocale) }}"
                                </p>
                            </div>
                            <footer class="pt-4 border-t border-[#E6DEC8] text-sm">
                                <span class="font-semibold text-[#2B2418]">{{ $review->author_name }}</span>
                                @if($review->localized('origin_country', $currentLocale))
                                    <span class="text-[#7A705D]"> · {{ $review->localized('origin_country', $currentLocale) }}</span>
                                @endif
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            @else
                <div data-reveal class="bg-[#FAF6EC] border border-[#E6DEC8] rounded-[6px] p-8 sm:p-10 text-center max-w-3xl mx-auto">
                    <span class="inline-block text-xs uppercase tracking-[0.16em] text-[#7A5406] font-semibold mb-2">
                        {{ __('site.reviews.placeholder_label') }}
                    </span>
                    <p class="font-heading text-xl sm:text-2xl text-[#2B2418]">
                        {{ $reviews->first()?->localized('content', $currentLocale) ?? __('site.reviews.placeholder_text') }}
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- 8. Our Team Drivers (modeled on balihiredriver.com circular portrait grid) --}}
    @if($drivers->isNotEmpty())
        @php
            $leadDrivers = $drivers->where('is_lead', true);
            $teamDrivers = $drivers->where('is_lead', false);
        @endphp
        <section class="bg-[#FAF6EC] border-t border-[#ECE4D3] py-14 sm:py-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12" data-reveal>
                    <h2 class="font-heading text-2xl sm:text-4xl text-[#7A5406]">{{ __('site.drivers.heading') }}</h2>
                    <div class="section-divider"></div>
                    <p class="text-xs sm:text-sm text-[#6B6251] mt-4 leading-relaxed">{{ __('site.drivers.subheading') }}</p>
                </div>

                @if($leadDrivers->isNotEmpty())
                    <div class="flex flex-wrap justify-center gap-8 mb-10">
                        @foreach($leadDrivers as $driver)
                            <div data-reveal class="text-center max-w-[200px]">
                                @if($driver->photoUrl())
                                    <img src="{{ $driver->photoUrl() }}" alt="{{ $driver->name }}" width="144" height="144" loading="lazy"
                                         class="w-32 h-32 sm:w-36 sm:h-36 mx-auto rounded-full object-cover border-2 border-[#E0B34E] mb-3 shadow-sm">
                                @else
                                    <div class="w-32 h-32 sm:w-36 sm:h-36 mx-auto rounded-full bg-white border-2 border-[#E0B34E] flex items-center justify-center text-[#7A5406] mb-3">
                                        <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                @endif
                                <h3 class="font-heading text-base font-semibold text-[#2B2418] uppercase tracking-wide">{{ $driver->name }}</h3>
                                <p class="text-xs font-medium text-[#7A5406] mt-0.5">{{ $driver->localized('role', $currentLocale) }}</p>
                                <p class="text-[11px] text-[#6B6251] mt-0.5">{{ $driver->localized('languages', $currentLocale) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($teamDrivers->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6 sm:gap-8 justify-items-center">
                        @foreach($teamDrivers as $driver)
                            <div data-reveal class="text-center max-w-[160px]">
                                @if($driver->photoUrl())
                                    <img src="{{ $driver->photoUrl() }}" alt="{{ $driver->name }}" width="120" height="120" loading="lazy"
                                         class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-full object-cover border border-[#E0B34E] mb-3 shadow-sm">
                                @else
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-full bg-white border border-[#E0B34E] flex items-center justify-center text-[#7A5406] mb-3">
                                        <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                @endif
                                <h3 class="text-xs sm:text-sm font-semibold text-[#2B2418]">{{ $driver->name }}</h3>
                                <p class="text-[11px] text-[#7A5406] mt-0.5">{{ $driver->localized('role', $currentLocale) }}</p>
                                <p class="text-[11px] text-[#6B6251] mt-0.5">{{ $driver->localized('languages', $currentLocale) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @php
                    $ratedReviews = $realReviews->whereNotNull('rating');
                @endphp
                @if($ratedReviews->isNotEmpty())
                    <div class="mt-12 pt-6 border-t border-[#ECE4D3] text-center text-sm text-[#2B2418]">
                        <span class="font-semibold text-[#7A5406]">{{ number_format($ratedReviews->avg('rating'), 1) }} / 5</span>
                        <span class="text-[#6B6251]">({{ $ratedReviews->count() }} {{ $currentLocale === 'ar' ? 'تقييمات موثقة' : 'verified reviews' }})</span>
                    </div>
                @endif
            </div>
        </section>
    @endif
@endsection

@extends('layouts.app')

@section('content')
    @php
        $waGeneralUrl = \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::generalMessage($currentLocale));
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
                {{ __('site.hero.subheadline') }}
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
            <p class="mt-6 text-sm font-semibold text-[#2B2418]">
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
                <a href="{{ route('packages.index', ['locale' => $currentLocale]) }}" class="btn-gold">
                    {{ __('site.hero.cta_packages') }}
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Fleet Collage Showcase + Value Copy + Bronze CTA Band --}}
    <section class="bg-white pb-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                @foreach([
                    ['src' => 'images/cars/toyota-avanza.jpg', 'name' => 'Avanza / Xenia Facelift'],
                    ['src' => 'images/cars/toyota-innova-zenix.jpg', 'name' => 'Toyota Innova Zenix'],
                    ['src' => 'images/cars/toyota-hiace-premio.jpg', 'name' => 'Toyota Hiace Premio'],
                    ['src' => 'images/cars/toyota-alphard.jpg', 'name' => 'Toyota Alphard'],
                ] as $carImg)
                    <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}"
                       class="block bg-white p-1.5 shadow-[0_3px_14px_rgba(43,36,24,0.12)] transition-transform duration-300 hover:-translate-y-1">
                        <img src="{{ asset($carImg['src']) }}" alt="{{ $carImg['name'] }}" width="1000" height="747" loading="lazy" class="w-full aspect-[4/3] object-cover">
                    </a>
                @endforeach
            </div>

            <p class="text-center text-sm sm:text-base text-[#4A4235] leading-relaxed max-w-3xl mx-auto">
                {{ __('site.fleet_band.summary') }}
            </p>
        </div>
    </section>

    <div class="bg-[#7A5406] py-7">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="btn-gold uppercase">
                {{ __('site.fleet_band.cta') }}
            </a>
        </div>
    </div>

    {{-- 4. Full-Width Service Highlight Photo Band --}}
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

    {{-- 5. Our Services (4 Clean Cards on White Canvas) --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10" data-reveal>
                <h2 class="font-heading text-2xl sm:text-4xl text-[#7A5406]">{{ __('site.services.heading') }}</h2>
                <div class="section-divider"></div>
                <p class="text-sm sm:text-base text-[#5A503E] mt-4 leading-relaxed">
                    {{ __('site.services.subheading') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(__('site.services.items') as $service)
                    <article data-reveal class="group flex flex-col bg-white text-center">
                        <a href="{{ route($service['route'], array_merge(['locale' => $currentLocale], $service['params'])) }}"
                           class="block aspect-[4/3] rounded-[10px] overflow-hidden mb-4">
                            <img
                                src="{{ asset($service['image']) }}"
                                alt="{{ $service['title'] }}"
                                width="1000"
                                height="747"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                        </a>
                        <h3 class="font-heading text-lg text-[#2B2418] mb-1.5">{{ $service['title'] }}</h3>
                        <p class="text-sm text-[#5A503E] leading-relaxed mb-4 flex-1">
                            {{ $service['description'] }}
                        </p>
                        <div>
                            <a href="{{ route($service['route'], array_merge(['locale' => $currentLocale], $service['params'])) }}"
                               class="btn-gold">
                                {{ __('site.services.explore_more') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Popular Tour Packages + Bronze CTA Band --}}
    <section class="bg-[#FAF6EC] border-t border-[#ECE4D3] py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10" data-reveal>
                <h2 class="font-heading text-2xl sm:text-4xl text-[#7A5406]">{{ __('site.home_packages.heading') }}</h2>
                <div class="section-divider"></div>
                <p class="text-sm sm:text-base text-[#5A503E] mt-4 leading-relaxed">
                    {{ __('site.home_packages.subheading') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($popularPackages as $package)
                    <x-package-card :package="$package" :locale="$currentLocale" />
                @endforeach
            </div>

            {{-- Bali Destination Photo Collage (matching balihiredriver.com tour showcase strip) --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-12" data-reveal>
                @foreach([
                    ['src' => 'images/packages/ubud-highlights.jpg', 'alt' => 'Tegallalang Ubud'],
                    ['src' => 'images/packages/kintamani-volcano.jpg', 'alt' => 'Mount Batur Kintamani'],
                    ['src' => 'images/packages/nusa-penida-west.jpg', 'alt' => 'Kelingking Beach Nusa Penida'],
                    ['src' => 'images/gallery/tirta-empul.jpg', 'alt' => 'Tirta Empul Bali'],
                ] as $destImg)
                    <a href="{{ route('gallery.index', ['locale' => $currentLocale, 'category' => 'bali_destinations']) }}"
                       class="block bg-white p-1.5 shadow-[0_3px_14px_rgba(43,36,24,0.12)] transition-transform duration-300 hover:-translate-y-1">
                        <img src="{{ asset($destImg['src']) }}" alt="{{ $destImg['alt'] }}" width="1000" height="747" loading="lazy" class="w-full aspect-[4/3] object-cover">
                    </a>
                @endforeach
            </div>

            <p class="text-center text-sm sm:text-base text-[#4A4235] leading-relaxed max-w-3xl mx-auto mt-8">
                {{ __('site.tour_band.summary') }}
            </p>
        </div>
    </section>

    <div class="bg-[#7A5406] py-7">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <a href="{{ route('packages.index', ['locale' => $currentLocale]) }}" class="btn-gold uppercase">
                {{ __('site.tour_band.cta') }}
            </a>
        </div>
    </div>

    {{-- 7. Why Choose Us (3-Column Centered Antique Bronze Circle + Gold Icon) --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12" data-reveal>
                <h2 class="font-heading text-2xl sm:text-4xl text-[#7A5406]">{{ __('site.why.heading') }}</h2>
                <div class="section-divider"></div>
                <p class="text-sm sm:text-base text-[#5A503E] mt-4 leading-relaxed">
                    {{ __('site.why.subheading') }}
                </p>
            </div>

            @php
                $whyIcons = [
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14M6 17a2 2 0 11-4 0 2 2 0 014 0zm14 0a2 2 0 11-4 0 2 2 0 014 0zM3 13l1.5-5.5A2 2 0 016.4 6h11.2a2 2 0 011.9 1.5L21 13v4h-2m-14 0H3v-4z"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach(__('site.why.items') as $idx => $item)
                    <div data-reveal class="text-center px-2">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-[#7A5406] text-[#F3D88A] flex items-center justify-center">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                {!! $whyIcons[$idx] ?? '' !!}
                            </svg>
                        </div>
                        <h3 class="font-heading text-xl text-[#7A5406] mb-2">{{ $item['title'] }}</h3>
                        <p class="text-sm text-[#5A503E] leading-relaxed">{{ $item['detail'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Guest Reviews --}}
    <section class="bg-[#FAF6EC] border-t border-[#ECE4D3] py-14 sm:py-16">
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
                        <blockquote data-reveal class="bg-white border border-[#E6DEC8] rounded-[6px] p-6 flex flex-col justify-between">
                            <div>
                                @if($review->rating)
                                    <p class="text-xs font-semibold text-[#7A5406] mb-3" aria-label="{{ $review->rating }} out of 5">
                                        {{ $review->rating }} / 5
                                    </p>
                                @endif
                                <p class="text-sm sm:text-base text-[#2B2418] leading-relaxed mb-5">
                                    "{{ $review->localized('content', $currentLocale) }}"
                                </p>
                            </div>
                            <footer class="pt-4 border-t border-[#EFE8D8] text-sm">
                                <span class="font-semibold text-[#2B2418]">{{ $review->author_name }}</span>
                                @if($review->localized('origin_country', $currentLocale))
                                    <span class="text-[#7A705D]"> · {{ $review->localized('origin_country', $currentLocale) }}</span>
                                @endif
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            @else
                <div data-reveal class="bg-white border border-[#E6DEC8] rounded-[6px] p-8 sm:p-10 text-center max-w-3xl mx-auto">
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

    {{-- 9. Our Team Drivers (modeled on balihiredriver.com circular portrait grid) --}}
    @if($drivers->isNotEmpty())
        @php
            $leadDrivers = $drivers->where('is_lead', true);
            $teamDrivers = $drivers->where('is_lead', false);
        @endphp
        <section class="bg-white border-t border-[#ECE4D3] py-14 sm:py-20">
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
                                    <div class="w-32 h-32 sm:w-36 sm:h-36 mx-auto rounded-full bg-[#FAF6EC] border-2 border-[#E0B34E] flex items-center justify-center text-[#7A5406] mb-3">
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
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-full bg-[#FAF6EC] border border-[#E0B34E] flex items-center justify-center text-[#7A5406] mb-3">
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

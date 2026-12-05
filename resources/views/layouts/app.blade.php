<!DOCTYPE html>
<html lang="{{ $currentLocale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoTitle = $metaTitle ?? \App\Models\WebsiteSetting::val('seo_title', $currentLocale, 'Arabian Star Bali');
        $seoDesc = $metaDescription ?? \App\Models\WebsiteSetting::val('seo_description', $currentLocale, '');
        $gaId = \App\Models\WebsiteSetting::val('google_analytics_id', 'en', '');
        $waGeneralUrl = \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::generalMessage($currentLocale));
        $waDisplay = \App\Services\WhatsAppService::displayNumber($currentLocale);
        $contactEmail = \App\Models\WebsiteSetting::val('contact_email', $currentLocale);
        $enUrl = \App\Support\SiteHelper::switchLocaleUrl('en');
        $arUrl = \App\Support\SiteHelper::switchLocaleUrl('ar');
        $isHome = request()->routeIs('home');
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="en" href="{{ url($enUrl) }}">
    <link rel="alternate" hreflang="ar" href="{{ url($arUrl) }}">
    <link rel="alternate" hreflang="x-default" href="{{ url($arUrl) }}">

    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/hero/uluwatu-sunset.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cinzel:wght@400;500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=Marcellus&family=Noto+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if(!empty($gaId))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($gaId));
        </script>
    @endif
</head>
<body class="bg-white text-[#2B2418] antialiased selection:bg-[#E0B34E] selection:text-[#1D180F] min-h-screen flex flex-col">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-50 focus:px-4 focus:py-2.5 focus:rounded focus:bg-[#E0B34E] focus:text-[#1D180F] focus:font-semibold">
        {{ __('site.nav.skip_to_content') }}
    </a>

    {{-- Header: Transparent at scroll=0 on Homepage -> Solid White with shadow on scroll; Sticky White on inner pages --}}
    <header id="site-header"
            data-transparent-hero="{{ $isHome ? 'true' : 'false' }}"
            class="{{ $isHome ? 'fixed top-0 inset-x-0 z-40 bg-transparent text-white' : 'sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-[#E8DFCE] text-[#2B2418]' }} transition-all duration-300">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-2 sm:gap-4">
            <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="min-w-0 shrink">
                <x-brand-logo :tone="$isHome ? 'light' : 'dark'" />
            </a>

            {{-- Desktop Navigation --}}
            <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-1">
                @php
                    $navLinks = [
                        ['route' => 'home', 'label' => __('site.nav.home'), 'match' => 'home'],
                        ['route' => 'packages.index', 'label' => __('site.nav.packages'), 'match' => 'packages.*'],
                        ['route' => 'cars.index', 'label' => __('site.nav.cars'), 'match' => 'cars.*'],
                        ['route' => 'gallery.index', 'label' => __('site.nav.gallery'), 'match' => 'gallery.*'],
                        ['route' => 'about', 'label' => __('site.nav.about'), 'match' => 'about'],
                        ['route' => 'contact.index', 'label' => __('site.nav.contact'), 'match' => 'contact.*'],
                    ];
                @endphp

                @foreach($navLinks as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route'], ['locale' => $currentLocale]) }}"
                       data-nav-link
                       data-active="{{ $active ? 'true' : 'false' }}"
                       class="px-3 py-1.5 text-sm tracking-wide uppercase transition-colors border-b-2 {{ $active ? ($isHome ? 'text-[#F3D88A] border-[#E0B34E] font-semibold' : 'text-[#7A5406] border-[#7A5406] font-semibold') : ($isHome ? 'text-white border-transparent hover:text-[#F3D88A]' : 'text-[#2B2418] border-transparent hover:text-[#7A5406]') }}"
                       @if($active) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Clean Flat Controls: Currency, Language Flag, WhatsApp Link, Mobile Menu --}}
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <div class="relative hidden sm:block" id="currency-dropdown-wrapper">
                    <button id="currency-dropdown-btn"
                            type="button"
                            aria-expanded="false"
                            aria-haspopup="true"
                            aria-controls="currency-dropdown-menu"
                            aria-label="{{ $currentLocale === 'ar' ? 'تغيير العملة' : 'Change currency' }}"
                            data-header-tone
                            class="min-h-[40px] inline-flex items-center gap-1 px-1 py-1.5 text-xs sm:text-sm font-semibold tracking-wide transition-colors {{ $isHome ? 'text-white hover:text-[#F3D88A]' : 'text-[#2B2418] hover:text-[#7A5406]' }}">
                        <span>{{ $activeCurrency ?? 'USD' }}</span>
                        <svg data-header-chevron class="w-3.5 h-3.5 shrink-0 transition-colors {{ $isHome ? 'text-white/80' : 'text-[#7A5406]' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <div id="currency-dropdown-menu"
                         role="menu"
                         aria-labelledby="currency-dropdown-btn"
                         class="hidden absolute end-0 mt-1.5 w-36 bg-white border border-[#E5DEC9] rounded-[6px] shadow-lg py-1 z-50 text-[#2B2418]">
                        @foreach([
                            'USD' => ['en' => 'USD ($)', 'ar' => 'USD (دولار)'],
                            'SAR' => ['en' => 'SAR (ر.س)', 'ar' => 'SAR (ر.س)'],
                            'AED' => ['en' => 'AED (د.إ)', 'ar' => 'AED (د.إ)'],
                            'IDR' => ['en' => 'IDR (Rp)', 'ar' => 'IDR (روبية)'],
                        ] as $currCode => $currLabels)
                            <a href="{{ route('currency.switch', ['currency' => $currCode]) }}"
                               role="menuitem"
                               class="min-h-[38px] px-3 py-1.5 flex items-center justify-between gap-2 text-xs font-medium hover:bg-[#FAF6EC] {{ ($activeCurrency ?? 'USD') === $currCode ? 'bg-[#FAF6EC] text-[#7A5406] font-semibold' : '' }}">
                                <span>{{ $currLabels[$currentLocale] ?? $currLabels['en'] }}</span>
                                @if(($activeCurrency ?? 'USD') === $currCode)
                                    <span class="text-[#7A5406]" aria-hidden="true">&#10003;</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="relative" id="lang-dropdown-wrapper">
                    <button id="lang-dropdown-btn"
                            type="button"
                            aria-expanded="false"
                            aria-haspopup="true"
                            aria-controls="lang-dropdown-menu"
                            aria-label="{{ $currentLocale === 'ar' ? 'تغيير اللغة' : 'Change language' }}"
                            data-header-tone
                            class="min-h-[40px] inline-flex items-center gap-1.5 px-1 py-1.5 text-xs sm:text-sm font-semibold tracking-wide transition-colors {{ $isHome ? 'text-white hover:text-[#F3D88A]' : 'text-[#2B2418] hover:text-[#7A5406]' }}">
                        @if($currentLocale === 'ar')
                            <svg class="w-5 h-3.5 rounded-[2px] shrink-0 shadow-xs" viewBox="0 0 24 16" aria-hidden="true">
                                <rect width="24" height="16" fill="#006C35"/>
                                <path d="M5.5 7.5h13M6.6 4.9v2.6M8.5 4.4v3.1M10.5 5.1v2.4M12.4 4.6v2.9M14.3 5.3v2.2M16.1 4.6v2.9M17.8 5.1v2.4" stroke="#FFFFFF" stroke-width="1.15" stroke-linecap="round"/>
                                <path d="M5.4 11.4l1.5-.6h9.7v1.2H6.9l-1.5-.6zM16.5 10.1h1v2.6h-1zM17.5 11h1.3v.8h-1.3z" fill="#FFFFFF"/>
                            </svg>
                            <span>AR</span>
                        @else
                            <svg class="w-5 h-3.5 rounded-[2px] shrink-0 shadow-xs" viewBox="0 0 60 36" aria-hidden="true">
                                <clipPath id="uk-clip-btn"><rect width="60" height="36"/></clipPath>
                                <g clip-path="url(#uk-clip-btn)">
                                    <rect width="60" height="36" fill="#012169"/>
                                    <path d="M0,0 L60,36 M60,0 L0,36" stroke="#FFFFFF" stroke-width="7"/>
                                    <path d="M0,0 L60,36 M60,0 L0,36" stroke="#C8102E" stroke-width="4"/>
                                    <path d="M30,0 V36 M0,18 H60" stroke="#FFFFFF" stroke-width="11"/>
                                    <path d="M30,0 V36 M0,18 H60" stroke="#C8102E" stroke-width="6"/>
                                </g>
                            </svg>
                            <span>EN</span>
                        @endif
                        <svg data-header-chevron class="w-3.5 h-3.5 shrink-0 transition-colors {{ $isHome ? 'text-white/80' : 'text-[#7A5406]' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <div id="lang-dropdown-menu"
                         role="menu"
                         aria-labelledby="lang-dropdown-btn"
                         class="hidden absolute end-0 mt-1.5 w-40 bg-white border border-[#E5DEC9] rounded-[6px] shadow-lg py-1 z-50 text-[#2B2418]">
                        <a href="{{ $enUrl }}"
                           role="menuitem"
                           class="min-h-[40px] px-3 py-2 flex items-center justify-between gap-2 text-xs font-medium hover:bg-[#FAF6EC] {{ $currentLocale === 'en' ? 'bg-[#FAF6EC] text-[#7A5406] font-semibold' : '' }}">
                            <span class="inline-flex items-center gap-2">
                                <svg class="w-5 h-3.5 rounded-[2px] shrink-0 border border-black/10" viewBox="0 0 60 36" aria-hidden="true">
                                    <rect width="60" height="36" fill="#012169"/>
                                    <path d="M0,0 L60,36 M60,0 L0,36" stroke="#FFFFFF" stroke-width="7"/>
                                    <path d="M0,0 L60,36 M60,0 L0,36" stroke="#C8102E" stroke-width="4"/>
                                    <path d="M30,0 V36 M0,18 H60" stroke="#FFFFFF" stroke-width="11"/>
                                    <path d="M30,0 V36 M0,18 H60" stroke="#C8102E" stroke-width="6"/>
                                </svg>
                                <span>English</span>
                            </span>
                            @if($currentLocale === 'en')
                                <span class="text-[#7A5406]" aria-hidden="true">&#10003;</span>
                            @endif
                        </a>
                        <a href="{{ $arUrl }}"
                           role="menuitem"
                           class="min-h-[40px] px-3 py-2 flex items-center justify-between gap-2 text-xs font-medium hover:bg-[#FAF6EC] {{ $currentLocale === 'ar' ? 'bg-[#FAF6EC] text-[#7A5406] font-semibold' : '' }}">
                            <span class="inline-flex items-center gap-2">
                                <svg class="w-5 h-3.5 rounded-[2px] shrink-0 border border-black/10" viewBox="0 0 24 16" aria-hidden="true">
                                    <rect width="24" height="16" fill="#006C35"/>
                                    <path d="M5.5 7.5h13M6.6 4.9v2.6M8.5 4.4v3.1M10.5 5.1v2.4M12.4 4.6v2.9M14.3 5.3v2.2M16.1 4.6v2.9M17.8 5.1v2.4" stroke="#FFFFFF" stroke-width="1.15" stroke-linecap="round"/>
                                    <path d="M5.4 11.4l1.5-.6h9.7v1.2H6.9l-1.5-.6zM16.5 10.1h1v2.6h-1zM17.5 11h1.3v.8h-1.3z" fill="#FFFFFF"/>
                                </svg>
                                <span>العربية</span>
                            </span>
                            @if($currentLocale === 'ar')
                                <span class="text-[#7A5406]" aria-hidden="true">&#10003;</span>
                            @endif
                        </a>
                    </div>
                </div>

                <span data-header-divider class="hidden sm:inline-block h-4 w-px transition-colors {{ $isHome ? 'bg-white/25' : 'bg-[#E2D8C3]' }}" aria-hidden="true"></span>

                <a id="header-wa-link"
                   href="{{ $waGeneralUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-wa-track="navbar"
                   class="hidden sm:inline-flex items-center gap-1.5 min-h-[40px] px-1 py-1.5 text-sm font-semibold transition-colors border-b border-transparent hover:border-[#E0B34E] {{ $isHome ? 'text-[#F3D88A] hover:text-white' : 'text-[#7A5406] hover:text-[#2B2418]' }}">
                    <svg class="w-4 h-4 shrink-0 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12.031 2C6.506 2 2 6.477 2 12c0 1.773.465 3.504 1.349 5.025L2.04 21.86l4.96-1.298A9.978 9.978 0 0012.031 22C17.556 22 22 17.523 22 12S17.556 2 12.031 2zm5.826 14.212c-.244.688-1.425 1.318-1.976 1.396-.503.073-1.158.104-1.87-.124-.432-.137-.987-.32-1.703-.629-2.996-1.292-4.953-4.307-5.103-4.507-.15-.2-1.219-1.622-1.219-3.095 0-1.472.77-2.196 1.044-2.495.274-.299.597-.374.796-.374.199 0 .398.002.573.01.184.009.43-.07.672.512.244.588.834 2.033.908 2.182.075.15.125.324.025.524-.1.2-.15.324-.299.499-.149.175-.314.391-.448.524-.15.15-.306.312-.131.612.174.3.776 1.28 1.666 2.074 1.145 1.021 2.11 1.337 2.409 1.487.299.15.473.125.647-.075.174-.2.747-.873.946-1.172.199-.3.398-.25.672-.15.274.1 1.742.822 2.041.972.299.15.498.225.572.349.075.125.075.724-.169 1.412z"/>
                    </svg>
                    <span>{{ __('site.nav.book_whatsapp') }}</span>
                </a>

                <button id="mobile-menu-toggle"
                        type="button"
                        aria-expanded="false"
                        aria-controls="mobile-nav-drawer"
                        aria-label="{{ __('site.nav.menu') }}"
                        class="lg:hidden inline-flex items-center gap-1.5 min-h-[40px] px-1 py-1.5 text-sm font-medium shrink-0 transition-colors {{ $isHome ? 'text-white hover:text-[#F3D88A]' : 'text-[#2B2418] hover:text-[#7A5406]' }}">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <span>{{ __('site.nav.menu') }}</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile Navigation Drawer (Warm Light Ivory) --}}
    <div id="mobile-nav-drawer" class="fixed inset-0 z-50 hidden lg:hidden" role="dialog" aria-modal="true" aria-label="{{ __('site.nav.menu') }}">
        <div id="mobile-menu-backdrop" class="fixed inset-0 bg-[#2B2418]/50"></div>
        <div class="fixed inset-y-0 end-0 w-full max-w-xs bg-white text-[#2B2418] p-6 flex flex-col overflow-y-auto shadow-xl">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#E8DFCE]">
                <x-brand-logo tone="dark" />
                <button id="mobile-menu-close"
                        type="button"
                        aria-label="{{ __('site.nav.close_menu') }}"
                        class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-[4px] bg-[#FAF6EC] text-[#2B2418] hover:text-[#7A5406]">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>

            <nav aria-label="Mobile navigation" class="flex flex-col gap-1.5 mb-6">
                @foreach($navLinks as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route'], ['locale' => $currentLocale]) }}"
                       class="min-h-[44px] px-4 py-2.5 rounded-[4px] text-base font-medium flex items-center {{ $active ? 'bg-[#E0B34E] text-[#1D180F] font-semibold' : 'text-[#2B2418] hover:bg-[#FAF6EC]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="my-2 border-t border-[#E8DFCE]"></div>
                <a href="{{ route('airport-transfer.index', ['locale' => $currentLocale]) }}"
                   class="min-h-[44px] px-4 py-2.5 rounded-[4px] text-sm font-medium flex items-center text-[#5A503E] hover:text-[#7A5406] hover:bg-[#FAF6EC]">
                    {{ __('site.nav.airport_transfer') }}
                </a>
                <a href="{{ route('how-to-book', ['locale' => $currentLocale]) }}"
                   class="min-h-[44px] px-4 py-2.5 rounded-[4px] text-sm font-medium flex items-center text-[#5A503E] hover:text-[#7A5406] hover:bg-[#FAF6EC]">
                    {{ __('site.nav.how_to_book') }}
                </a>
            </nav>

            <div class="mt-auto pt-4 border-t border-[#E8DFCE] space-y-3">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-[#7A705D] mb-2">
                        {{ $currentLocale === 'ar' ? 'العملة' : 'Currency' }}
                    </p>
                    <div class="grid grid-cols-4 gap-1.5">
                        @foreach(\App\Support\SiteHelper::CURRENCIES as $currCode)
                            <a href="{{ route('currency.switch', ['currency' => $currCode]) }}"
                               class="min-h-[38px] inline-flex items-center justify-center rounded-[4px] border text-xs font-semibold {{ ($activeCurrency ?? 'USD') === $currCode ? 'bg-[#E0B34E] text-[#1D180F] border-[#E0B34E]' : 'bg-[#FAF6EC] text-[#2B2418] border-[#E5DEC9]' }}">
                                {{ $currCode }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ $waGeneralUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-wa-track="mobile_drawer"
                   class="btn-gold w-full">
                    {{ __('site.nav.book_whatsapp') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <main id="main-content" class="flex-1 bg-white">
        @yield('content')
    </main>

    {{-- Pre-Footer Gold Contact Band --}}
    <section class="bg-[#E0B34E] text-[#1D180F]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-start">
            <p class="text-base sm:text-xl font-medium">
                {{ __('site.call_whatsapp_label') }}:
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track="prefooter" class="font-bold underline-offset-4 hover:underline" dir="ltr">
                    {{ $waDisplay }}
                </a>
            </p>
            <a href="{{ route('contact.index', ['locale' => $currentLocale]) }}"
               class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-[4px] border-2 border-[#1D180F] text-sm font-semibold text-[#1D180F] hover:bg-[#1D180F] hover:text-white transition-colors">
                {{ __('site.send_email_cta') }}
            </a>
        </div>
    </section>

    {{-- Warm Champagne Ivory 4-Column Footer --}}
    <footer class="bg-[#F6F0E4] text-[#2B2418] border-t border-[#E8DFCE]">
        @php
            $companyName = \App\Models\WebsiteSetting::val('company_name', $currentLocale, 'Arabian Star Bali');
            $businessNib = \App\Models\WebsiteSetting::val('business_nib', $currentLocale, '2506260017445');
            $officeAddress = \App\Models\WebsiteSetting::val('office_address', $currentLocale);
            $socialChannels = [
                [
                    'label' => 'Facebook',
                    'url' => \App\Models\WebsiteSetting::val('facebook_url', 'en'),
                    'svg' => '<path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>',
                ],
                [
                    'label' => 'Instagram',
                    'url' => \App\Models\WebsiteSetting::val('instagram_url', 'en'),
                    'svg' => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M7.5 3h9A4.5 4.5 0 0121 7.5v9a4.5 4.5 0 01-4.5 4.5h-9A4.5 4.5 0 013 16.5v-9A4.5 4.5 0 017.5 3z"/><circle cx="12" cy="12" r="3.4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="16.8" cy="7.2" r="1"/>',
                ],
                [
                    'label' => 'X',
                    'url' => \App\Models\WebsiteSetting::val('x_url', 'en'),
                    'svg' => '<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>',
                ],
                [
                    'label' => 'YouTube',
                    'url' => \App\Models\WebsiteSetting::val('youtube_url', 'en'),
                    'svg' => '<path d="M21.58 7.19a2.75 2.75 0 00-1.94-1.95C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.44a2.75 2.75 0 00-1.94 1.95A28.7 28.7 0 002 12a28.7 28.7 0 00.42 4.81 2.75 2.75 0 001.94 1.95c1.71.44 7.64.44 7.64.44s5.93 0 7.64-.44a2.75 2.75 0 001.94-1.95A28.7 28.7 0 0022 12a28.7 28.7 0 00-.42-4.81zM10 15.1V8.9l5.2 3.1-5.2 3.1z"/>',
                ],
                [
                    'label' => 'TikTok',
                    'url' => \App\Models\WebsiteSetting::val('tiktok_url', 'en'),
                    'svg' => '<path d="M16.6 5.82s.51.5 0 0A4.28 4.28 0 0115.54 3h-3.09v12.4a2.59 2.59 0 01-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 004.3 1.38V7.3s-1.88.09-3.24-1.48z"/>',
                ],
                [
                    'label' => 'Email',
                    'url' => $contactEmail ? 'mailto:' . $contactEmail : '',
                    'svg' => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M4 6h16a1.5 1.5 0 011.5 1.5v9A1.5 1.5 0 0120 18H4a1.5 1.5 0 01-1.5-1.5v-9A1.5 1.5 0 014 6zm0 .5l8 5.5 8-5.5"/>',
                ],
            ];
            $workingDays = [
                'hours_monday' => __('site.footer.days.monday'),
                'hours_tuesday' => __('site.footer.days.tuesday'),
                'hours_wednesday' => __('site.footer.days.wednesday'),
                'hours_thursday' => __('site.footer.days.thursday'),
                'hours_friday' => __('site.footer.days.friday'),
                'hours_saturday' => __('site.footer.days.saturday'),
                'hours_sunday' => __('site.footer.days.sunday'),
            ];
        @endphp

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-9">
                {{-- Column 1: Company Name, NIB, Address & Social Icons --}}
                <div class="space-y-3">
                    <x-brand-logo size="full" />
                    <div class="pt-1 space-y-1 text-sm">
                        <p class="font-semibold text-[#2B2418]">{{ $companyName }}</p>
                        @if($businessNib)
                            <p class="text-[#5A503E]">{{ __('site.footer.nib_label') }} : {{ $businessNib }}</p>
                        @endif
                    </div>
                    @if($officeAddress)
                        <p class="text-sm text-[#5A503E] leading-relaxed">{{ $officeAddress }}</p>
                    @endif

                    <div class="pt-2 flex flex-wrap items-center gap-2" aria-label="{{ __('site.footer.social_label') }}">
                        @foreach($socialChannels as $social)
                            @if(!empty($social['url']))
                                <a href="{{ $social['url'] }}"
                                   @if(!str_starts_with($social['url'], 'mailto:')) target="_blank" rel="noopener noreferrer" @endif
                                   aria-label="{{ $social['label'] }}"
                                   title="{{ $social['label'] }}"
                                   class="w-9 h-9 rounded-full bg-white border border-[#E5DEC9] text-[#2B2418] hover:border-[#7A5406] hover:text-[#7A5406] inline-flex items-center justify-center transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        {!! $social['svg'] !!}
                                    </svg>
                                </a>
                            @else
                                <span role="img"
                                      aria-label="{{ $social['label'] }}"
                                      title="{{ $social['label'] }}"
                                      class="w-9 h-9 rounded-full bg-white/85 border border-[#E5DEC9] text-[#5A503E] inline-flex items-center justify-center">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        {!! $social['svg'] !!}
                                    </svg>
                                </span>
                            @endif
                        @endforeach
                    </div>

                    @if(\App\Services\WhatsAppService::isPlaceholder())
                        <p class="text-xs text-[#7A5406] bg-white border border-[#E5DEC9] rounded-[4px] px-3 py-2 max-w-sm">
                            {{ __('site.whatsapp_placeholder_banner') }}
                        </p>
                    @endif
                </div>

                {{-- Column 2: Quick Links --}}
                <div class="text-sm">
                    <h2 class="font-heading text-xl text-[#7A5406] mb-4 tracking-wide">{{ __('site.footer.quick_links') }}</h2>
                    <ul class="space-y-2.5 text-[#5A503E]">
                        <li><a href="{{ route('home', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.nav.home') }}</a></li>
                        <li><a href="{{ route('packages.index', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.nav.packages') }}</a></li>
                        <li><a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.nav.cars') }}</a></li>
                        <li><a href="{{ route('gallery.index', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.nav.gallery') }}</a></li>
                        <li><a href="{{ route('how-to-book', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.nav.how_to_book') }}</a></li>
                        <li><a href="{{ route('about', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.nav.about') }}</a></li>
                        <li><a href="{{ route('contact.index', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.nav.contact') }}</a></li>
                    </ul>
                </div>

                {{-- Column 3: Services & Direct Contact --}}
                <div class="text-sm space-y-5">
                    <div>
                        <h2 class="font-heading text-xl text-[#7A5406] mb-4 tracking-wide">{{ __('site.footer.our_services') }}</h2>
                        <ul class="space-y-2.5 text-[#5A503E]">
                            <li><a href="{{ route('packages.index', ['locale' => $currentLocale, 'category' => 'bali_full_day']) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.services.items.0.title') }}</a></li>
                            <li><a href="{{ route('airport-transfer.index', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.services.items.1.title') }}</a></li>
                            <li><a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.services.items.2.title') }}</a></li>
                            <li><a href="{{ route('packages.index', ['locale' => $currentLocale, 'category' => 'multi_day']) }}" class="hover:text-[#7A5406] transition-colors">{{ __('site.services.items.3.title') }}</a></li>
                        </ul>
                    </div>
                    <div class="pt-2 border-t border-[#E8DFCE] space-y-2">
                        <div>
                            <span class="block text-xs text-[#7A705D]">{{ __('site.footer.whatsapp_label') }}</span>
                            <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track="footer" class="text-[#2B2418] font-medium hover:text-[#7A5406] transition-colors break-all" dir="ltr">
                                {{ $waDisplay }}
                            </a>
                        </div>
                        <div>
                            <span class="block text-xs text-[#7A705D]">{{ __('site.footer.email_label') }}</span>
                            <a href="mailto:{{ $contactEmail }}" class="text-[#2B2418] font-medium hover:text-[#7A5406] transition-colors break-all" dir="ltr">
                                {{ $contactEmail }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Column 4: Working Hours Schedule (Editable in Admin Settings) --}}
                <div class="text-sm">
                    <h2 class="font-heading text-xl text-[#7A5406] mb-4 tracking-wide">{{ __('site.footer.working_hours') }}</h2>
                    <dl class="space-y-2">
                        @foreach($workingDays as $hourKey => $dayLabel)
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-[#7A5406] font-medium">{{ $dayLabel }}</dt>
                                <dd class="text-[#2B2418] font-medium" dir="ltr">{{ \App\Models\WebsiteSetting::val($hourKey, $currentLocale, '08:00 - 16:00') }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>

        {{-- Gold Accent Strip --}}
        <div class="bg-[#E0B34E] text-[#1D180F] py-2.5 px-4 text-center text-xs sm:text-sm font-medium">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
                <a href="{{ route('packages.index', ['locale' => $currentLocale]) }}" class="hover:underline">{{ __('site.nav.packages') }}</a>
                <span aria-hidden="true">-</span>
                <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="hover:underline">{{ __('site.nav.cars') }}</a>
                <span aria-hidden="true">-</span>
                <a href="{{ route('airport-transfer.index', ['locale' => $currentLocale]) }}" class="hover:underline">{{ __('site.nav.airport_transfer') }}</a>
                <span aria-hidden="true">-</span>
                <a href="{{ route('how-to-book', ['locale' => $currentLocale]) }}" class="hover:underline">{{ __('site.nav.how_to_book') }}</a>
                <span aria-hidden="true">-</span>
                <a href="{{ route('gallery.index', ['locale' => $currentLocale]) }}" class="hover:underline">{{ __('site.nav.gallery') }}</a>
            </div>
        </div>

        {{-- Bottom Antique Bronze Copyright Bar --}}
        <div class="bg-[#7A5406] text-white py-4 px-4">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
                <p>&copy; {{ date('Y') }} {{ \App\Models\WebsiteSetting::val('company_name', $currentLocale, 'Arabian Star Bali') }}. {{ __('site.footer.rights') }}</p>
                <a href="{{ route('admin.login') }}" class="text-[#F3D88A] hover:underline">{{ __('site.footer.admin_link') }}</a>
            </div>
        </div>
    </footer>

    {{-- Scroll-to-Top Floating Button (matching balihiredriver.com bottom-start) --}}
    <button id="scroll-to-top"
            type="button"
            aria-label="{{ __('site.drivers.scroll_top') }}"
            class="hidden fixed bottom-5 start-5 z-40 w-11 h-11 rounded-full bg-[#7A5406]/90 text-white shadow-[0_3px_10px_rgba(0,0,0,0.28)] hover:bg-[#7A5406] items-center justify-center transition-opacity">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    {{-- Floating Official WhatsApp Button --}}
    <a href="{{ $waGeneralUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       data-wa-track="floating_button"
       aria-label="{{ __('site.nav.book_whatsapp') }}"
       class="fixed bottom-5 end-5 z-40 inline-flex items-center gap-2.5 group">
        <span class="hidden sm:inline-block px-3.5 py-2 rounded-[6px] bg-white text-[#2B2418] text-xs font-medium shadow-[0_2px_10px_rgba(0,0,0,0.18)] border border-[#E8DFCE]">
            {{ __('site.need_help_chat') }}
        </span>
        <span class="w-13 h-13 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-[0_4px_14px_rgba(0,0,0,0.28)] group-hover:bg-[#20BD5A] transition-colors">
            <svg class="w-7 h-7" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                <path d="M16.01 3.2c-7.07 0-12.8 5.73-12.8 12.8 0 2.25.59 4.45 1.71 6.39L3.1 28.8l6.58-1.73a12.74 12.74 0 006.33 1.67h.01c7.06 0 12.79-5.73 12.79-12.8 0-3.42-1.33-6.64-3.75-9.05A12.72 12.72 0 0016.01 3.2zm0 23.38h-.01a10.6 10.6 0 01-5.41-1.48l-.39-.23-3.9 1.02 1.04-3.8-.25-.4a10.6 10.6 0 01-1.63-5.69c0-5.86 4.77-10.63 10.64-10.63 2.84 0 5.51 1.11 7.51 3.12a10.56 10.56 0 013.11 7.52c0 5.86-4.77 10.63-10.71 10.63zm5.83-7.96c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.09 1.31 3.3c.16.21 2.26 3.45 5.48 4.84.77.33 1.37.53 1.83.68.77.24 1.47.21 2.02.13.62-.09 1.89-.77 2.16-1.52.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37z"/>
            </svg>
        </span>
    </a>

    @stack('scripts')
</body>
</html>

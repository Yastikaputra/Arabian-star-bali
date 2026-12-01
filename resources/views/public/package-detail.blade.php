@extends('layouts.app', [
    'metaTitle' => $package->localized('title', $currentLocale) . ' | ' . __('site.brand'),
    'metaDescription' => $package->localized('short_description', $currentLocale) ?: $package->localized('destinations', $currentLocale),
])

@section('content')
    @php
        $title = $package->localized('title', $currentLocale);
        $duration = $package->localized('duration', $currentLocale);
        $destinations = $package->localized('destinations', $currentLocale);
        $description = $package->localized('description', $currentLocale);
        $itinerary = $package->localized('itinerary', $currentLocale) ?? [];
        $included = $package->localized('included', $currentLocale) ?? [];
        $excluded = $package->localized('excluded', $currentLocale) ?? [];
        $notes = $package->localized('notes', $currentLocale) ?? [];
        $faq = $package->localized('faq', $currentLocale) ?? [];
        $tiers = $package->localized('pricing_tiers', $currentLocale) ?? [];
        $gallery = collect($package->gallery_images ?? [])->prepend($package->main_image)->unique()->values();
        $waUrl = \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::packageMessage($title, $currentLocale));
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 bg-white">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-[#666666] mb-6 flex flex-wrap items-center gap-2">
            <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="hover:text-[#111111]">{{ __('site.nav.home') }}</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('packages.index', ['locale' => $currentLocale]) }}" class="hover:text-[#111111]">{{ __('site.package_detail.breadcrumb_packages') }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#111111] font-medium">{{ $title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            {{-- Left Column --}}
            <div class="lg:col-span-8 space-y-10">
                <div>
                    <div class="flex flex-wrap items-center gap-3 mb-3">
                        <span class="px-3 py-1 rounded-[4px] bg-[#7A5406] text-xs font-medium text-[#F3D88A]">
                            {{ $package->categoryLabel($currentLocale) }}
                        </span>
                        <span class="text-sm text-[#555555]">{{ __('site.packages.duration') }}: <strong class="text-[#111111]">{{ $duration }}</strong></span>
                    </div>
                    <h1 class="font-heading text-3xl sm:text-4xl text-[#111111] leading-tight mb-2">{{ $title }}</h1>
                    <p class="text-sm sm:text-base font-medium text-[#8A6008]">{{ $destinations }}</p>
                </div>

                {{-- Interactive Image Gallery --}}
                <div class="space-y-3">
                    <div class="aspect-[16/10] rounded-[8px] overflow-hidden border border-[#E5E5E5] bg-neutral-100">
                        <img id="pkg-main-photo"
                             src="{{ asset($gallery->first()) }}"
                             alt="{{ $title }}"
                             width="1000"
                             height="747"
                             class="w-full h-full object-cover">
                    </div>
                    @if($gallery->count() > 1)
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            @foreach($gallery as $imgPath)
                                <button type="button"
                                        data-pkg-thumb="{{ asset($imgPath) }}"
                                        class="aspect-[4/3] rounded-[6px] overflow-hidden border-2 transition-colors {{ $loop->first ? 'border-[#111111]' : 'border-[#E5E5E5] hover:border-[#8A6008]' }}">
                                    <img src="{{ asset($imgPath) }}" alt="{{ $title }}" width="400" height="300" loading="lazy" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Overview --}}
                <div>
                    <h2 class="font-heading text-2xl text-[#8A6008] mb-3">{{ __('site.package_detail.overview') }}</h2>
                    <p class="text-base text-[#333333] leading-relaxed whitespace-pre-line">{{ $description }}</p>
                </div>

                {{-- Destination Itinerary --}}
                @if(!empty($itinerary))
                    <div>
                        <h2 class="font-heading text-2xl text-[#8A6008] mb-5">{{ __('site.package_detail.itinerary') }}</h2>
                        <ol class="space-y-4">
                            @foreach($itinerary as $stop)
                                <li class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-5 flex flex-col sm:flex-row gap-3 sm:gap-5">
                                    <span class="shrink-0 font-heading text-sm font-semibold text-[#8A6008] sm:w-20">{{ $stop['time'] ?? '' }}</span>
                                    <div>
                                        <h3 class="font-heading text-lg text-[#111111] mb-1">{{ $stop['title'] ?? '' }}</h3>
                                        <p class="text-sm text-[#444444] leading-relaxed">{{ $stop['detail'] ?? '' }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                {{-- Included / Excluded --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6">
                        <h2 class="font-heading text-xl text-[#8A6008] mb-4">{{ __('site.package_detail.included') }}</h2>
                        <ul class="space-y-2.5 text-sm text-[#222222]">
                            @foreach($included as $inc)
                                <li class="flex items-start gap-2.5">
                                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#8A6008]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ $inc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6">
                        <h2 class="font-heading text-xl text-[#111111] mb-4">{{ __('site.package_detail.excluded') }}</h2>
                        <ul class="space-y-2.5 text-sm text-[#555555]">
                            @foreach($excluded as $exc)
                                <li class="flex items-start gap-2.5">
                                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#777777]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/>
                                    </svg>
                                    <span>{{ $exc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Pricing Tiers by Group Size --}}
                @if(!empty($tiers))
                    <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6">
                        <h2 class="font-heading text-xl text-[#111111] mb-4">{{ __('site.package_detail.pricing_tiers') }}</h2>
                        <div class="divide-y divide-[#E5E5E5]">
                            @foreach($tiers as $tier)
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                                    <span class="text-[#222222]">{{ $tier['label'] ?? '' }}</span>
                                    <span class="font-heading text-lg font-semibold text-[#8A6008]">{{ \App\Support\SiteHelper::formatPrice($tier['price_idr'] ?? 0) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Important Notes --}}
                @if(!empty($notes))
                    <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6">
                        <h2 class="font-heading text-xl text-[#111111] mb-3">{{ __('site.package_detail.important_notes') }}</h2>
                        <ul class="space-y-2 text-sm text-[#444444] list-disc ps-5">
                            @foreach($notes as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Package FAQ --}}
                @if(!empty($faq))
                    <div>
                        <h2 class="font-heading text-2xl text-[#8A6008] mb-4">{{ __('site.package_detail.faq') }}</h2>
                        <div class="space-y-3">
                            @foreach($faq as $item)
                                <details class="group bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-5 open:border-[#111111]">
                                    <summary class="font-medium text-base text-[#111111] flex items-center justify-between gap-4 list-none">
                                        <span>{{ $item['q'] ?? '' }}</span>
                                        <span class="text-[#8A6008] text-xl leading-none group-open:rotate-45 transition-transform">+</span>
                                    </summary>
                                    <p class="mt-3 pt-3 border-t border-[#E5E5E5] text-sm text-[#444444] leading-relaxed">
                                        {{ $item['a'] ?? '' }}
                                    </p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right Sticky Booking Card --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-28">
                <div class="bg-[#FAFAFA] border border-[#DCDCDC] rounded-[6px] p-6 sm:p-7 space-y-5">
                    <div>
                        <span class="block text-xs uppercase tracking-[0.14em] text-[#666666] mb-1">{{ __('site.package_detail.starting_from') }}</span>
                        <p class="font-heading text-3xl font-semibold text-[#8A6008]">{{ $package->formattedPrice() }}</p>
                        <p class="text-xs text-[#555555] mt-1">{{ $duration }}</p>
                    </div>

                    <div class="border-t border-[#E5E5E5] pt-4">
                        <h2 class="font-heading text-lg text-[#111111] mb-2">{{ __('site.package_detail.booking_card_title') }}</h2>
                        <p class="text-sm text-[#444444] leading-relaxed mb-5">
                            {{ __('site.package_detail.booking_card_note') }}
                        </p>

                        <a href="{{ $waUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           data-wa-track="package_detail"
                           data-wa-item="{{ $title }}"
                           class="btn-gold w-full">
                            {{ __('site.package_detail.book_now') }}
                        </a>
                    </div>

                    <p class="text-xs text-[#555555] leading-relaxed">
                        {{ __('site.package_detail.need_custom') }}
                    </p>

                    <div class="pt-3 border-t border-[#E5E5E5] flex items-center justify-between text-xs">
                        <a href="{{ route('how-to-book', ['locale' => $currentLocale]) }}" class="text-[#8A6008] font-medium hover:underline">
                            {{ __('site.nav.how_to_book') }}
                        </a>
                        <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="text-[#555555] hover:text-[#111111]">
                            {{ __('site.nav.cars') }}
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        @if($relatedPackages->isNotEmpty())
            <div class="mt-16 pt-12 border-t border-[#ECECEC]">
                <h2 class="font-heading text-2xl sm:text-3xl text-[#8A6008] text-center mb-8">{{ __('site.home_packages.heading') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedPackages as $rel)
                        <x-package-card :package="$rel" :locale="$currentLocale" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-pkg-thumb]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const main = document.getElementById('pkg-main-photo');
            if (!main) return;
            main.src = btn.getAttribute('data-pkg-thumb');
            document.querySelectorAll('[data-pkg-thumb]').forEach((b) => {
                b.classList.remove('border-[#111111]');
                b.classList.add('border-[#E5E5E5]');
            });
            btn.classList.add('border-[#111111]');
            btn.classList.remove('border-[#E5E5E5]');
        });
    });
</script>
@endpush

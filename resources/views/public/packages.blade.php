@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-[#ECE4D3] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#7A5406]">{{ __('site.packages.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#4A4235] max-w-2xl mx-auto mt-5 leading-relaxed">
                {{ strtr(__('site.packages.page_subtitle'), ['$35' => \App\Support\SiteHelper::formatPrice(560000), '35 دولار' => \App\Support\SiteHelper::formatPrice(560000)]) }}
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 bg-white">
        {{-- Category Filter Tabs --}}
        <div class="flex flex-wrap justify-center gap-2 mb-6" role="navigation" aria-label="Tour idea categories">
            <a href="{{ route('tour-ideas.index', array_filter(['locale' => $currentLocale, 'q' => $searchQuery])) }}"
               class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-[4px] text-sm font-medium border transition-colors {{ $activeCategory === '' ? 'bg-[#E0B34E] text-[#1D180F] border-[#E0B34E] font-semibold' : 'bg-white text-[#2B2418] border-[#DFD5C0] hover:border-[#7A5406]' }}">
                {{ __('site.packages.all_categories') }}
            </a>
            @foreach(['bali_full_day', 'nusa_penida', 'multi_day'] as $slug)
                @php $labels = \App\Models\TourPackage::CATEGORIES[$slug] ?? null; @endphp
                @if($labels)
                    <a href="{{ route('tour-ideas.index', array_filter(['locale' => $currentLocale, 'category' => $slug, 'q' => $searchQuery])) }}"
                       class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-[4px] text-sm font-medium border transition-colors {{ $activeCategory === $slug ? 'bg-[#E0B34E] text-[#1D180F] border-[#E0B34E] font-semibold' : 'bg-white text-[#2B2418] border-[#DFD5C0] hover:border-[#7A5406]' }}">
                        {{ $labels[$currentLocale] ?? $labels['en'] }}
                    </a>
                @endif
            @endforeach
        </div>

        {{-- Search Form --}}
        <form method="GET" action="{{ route('tour-ideas.index', ['locale' => $currentLocale]) }}" class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[6px] p-4 sm:p-5 mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                <div class="sm:col-span-6">
                    <label for="package-search" class="block text-xs font-medium text-[#4A4235] mb-1.5">{{ __('site.packages.search_label') }}</label>
                    <input id="package-search"
                           type="search"
                           name="q"
                           value="{{ $searchQuery }}"
                           placeholder="{{ __('site.packages.search_placeholder') }}"
                           class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D8CEB8] text-sm text-[#2B2418] placeholder-[#7A705D] focus:border-[#7A5406]">
                </div>

                <div class="sm:col-span-3">
                    <label for="package-category" class="block text-xs font-medium text-[#4A4235] mb-1.5">{{ __('site.cars.category') }}</label>
                    <select id="package-category" name="category" class="w-full min-h-[44px] px-3 py-2.5 rounded-[4px] bg-white border border-[#D8CEB8] text-sm text-[#2B2418] focus:border-[#7A5406]">
                        <option value="">{{ __('site.packages.all_categories') }}</option>
                        @foreach(['bali_full_day', 'nusa_penida', 'multi_day'] as $slug)
                            @php $labels = \App\Models\TourPackage::CATEGORIES[$slug] ?? null; @endphp
                            @if($labels)
                                <option value="{{ $slug }}" @selected($activeCategory === $slug)>{{ $labels[$currentLocale] ?? $labels['en'] }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3 flex gap-2">
                    <button type="submit" class="btn-bronze flex-1 px-4">
                        {{ __('site.packages.apply_filters') }}
                    </button>
                    @if($activeCategory !== '' || $searchQuery !== '')
                        <a href="{{ route('tour-ideas.index', ['locale' => $currentLocale]) }}"
                           class="min-h-[44px] inline-flex items-center justify-center px-3 py-2.5 rounded-[4px] border border-[#D8CEB8] text-xs font-medium text-[#5A503E] hover:border-[#7A5406] hover:text-[#7A5406]">
                            {{ __('site.packages.reset_filters') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="text-xs sm:text-sm text-[#5A503E] border border-[#E8DFCE] bg-[#FAF6EC] rounded-[4px] px-4 py-3 mb-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <span>{{ strtr(__('site.packages.demo_notice'), ['$35' => \App\Support\SiteHelper::formatPrice(560000), '$150' => \App\Support\SiteHelper::formatPrice(2400000), '35 إلى 150 دولار' => \App\Support\SiteHelper::formatPrice(560000) . ' إلى ' . \App\Support\SiteHelper::formatPrice(2400000)]) }}</span>
            <a href="{{ route('cars.index', ['locale' => $currentLocale]) }}" class="font-semibold text-[#7A5406] hover:underline shrink-0">
                {{ __('site.hero.cta_packages') }} &rarr;
            </a>
        </div>

        @if($packages->isEmpty())
            <div class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[6px] p-10 text-center">
                <h2 class="font-heading text-2xl text-[#2B2418] mb-2">{{ __('site.packages.empty_title') }}</h2>
                <p class="text-sm text-[#5A503E] mb-6 max-w-md mx-auto">{{ __('site.packages.empty_body') }}</p>
                <a href="{{ route('tour-ideas.index', ['locale' => $currentLocale]) }}" class="btn-bronze">
                    {{ __('site.packages.reset_filters') }}
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($packages as $package)
                    <x-package-card :package="$package" :locale="$currentLocale" />
                @endforeach
            </div>
        @endif
    </section>
@endsection

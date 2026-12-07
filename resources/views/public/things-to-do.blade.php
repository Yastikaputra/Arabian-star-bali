@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-[#ECE4D3] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#7A5406]">{{ __('site.things_to_do.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#4A4235] max-w-2xl mx-auto mt-5 leading-relaxed">
                {{ __('site.things_to_do.page_subtitle') }}
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 bg-white">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach(__('site.things_to_do.articles') as $article)
                <article data-reveal class="bg-white border border-[#E5DEC9] rounded-[6px] overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] bg-[#FAF6EC] overflow-hidden border-b border-[#EFE8D8]">
                        <img src="{{ asset($article['image']) }}"
                             alt="{{ $article['title'] }}"
                             width="1000"
                             height="625"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <span class="text-xs uppercase tracking-[0.14em] text-[#7A5406] font-semibold mb-2">
                            {{ $article['tag'] }}
                        </span>
                        <h2 class="font-heading text-2xl text-[#2B2418] mb-3 leading-snug">
                            {{ $article['title'] }}
                        </h2>
                        <p class="text-sm sm:text-base text-[#4A4235] leading-relaxed mb-6 flex-1">
                            {{ strtr($article['summary'], [
                                '$35' => \App\Support\SiteHelper::formatPrice(560000),
                                '$50' => \App\Support\SiteHelper::formatPrice(800000),
                                '$60' => \App\Support\SiteHelper::formatPrice(960000),
                                '$75-$90' => \App\Support\SiteHelper::formatPrice(1200000) . '-' . \App\Support\SiteHelper::formatPrice(1440000),
                                '$150' => \App\Support\SiteHelper::formatPrice(2400000),
                                '35 دولار' => \App\Support\SiteHelper::formatPrice(560000),
                                '50 دولار' => \App\Support\SiteHelper::formatPrice(800000),
                                '60 دولار' => \App\Support\SiteHelper::formatPrice(960000),
                                '75-90 دولار' => \App\Support\SiteHelper::formatPrice(1200000) . '-' . \App\Support\SiteHelper::formatPrice(1440000),
                                '150 دولار' => \App\Support\SiteHelper::formatPrice(2400000),
                            ]) }}
                        </p>
                        <div class="pt-4 border-t border-[#EFE8D8] flex flex-wrap items-center justify-between gap-3">
                            <a href="{{ route($article['route'], ['locale' => $currentLocale]) }}" class="btn-gold">
                                {{ $article['cta'] }}
                            </a>
                            <a href="{{ \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::generalMessage($currentLocale)) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               data-wa-track="things_to_do"
                               data-wa-item="{{ $article['title'] }}"
                               class="text-sm font-semibold text-[#7A5406] hover:underline">
                                {{ __('site.nav.book_whatsapp') }}
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection

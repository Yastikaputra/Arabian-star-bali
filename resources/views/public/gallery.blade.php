@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-[#ECECEC] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#8A6008]">{{ __('site.gallery.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#444444] max-w-2xl mx-auto mt-5 leading-relaxed">{{ __('site.gallery.page_subtitle') }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 bg-white">
        {{-- Category Filters --}}
        <div class="flex flex-wrap justify-center gap-2 mb-10" role="navigation" aria-label="Gallery categories">
            <a href="{{ route('gallery.index', ['locale' => $currentLocale]) }}"
               class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-[4px] text-sm font-medium border transition-colors {{ $activeCategory === '' ? 'bg-[#E0B34E] text-black border-[#E0B34E] font-semibold' : 'bg-white text-[#222222] border-[#DCDCDC] hover:border-[#111111]' }}">
                {{ __('site.gallery.all') }}
            </a>
            @foreach(\App\Models\GalleryItem::CATEGORIES as $slug => $labels)
                <a href="{{ route('gallery.index', ['locale' => $currentLocale, 'category' => $slug]) }}"
                   class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-[4px] text-sm font-medium border transition-colors {{ $activeCategory === $slug ? 'bg-[#E0B34E] text-black border-[#E0B34E] font-semibold' : 'bg-white text-[#222222] border-[#DCDCDC] hover:border-[#111111]' }}">
                    {{ $labels[$currentLocale] ?? $labels['en'] }}
                </a>
            @endforeach
        </div>

        @if($items->isEmpty())
            <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-10 text-center">
                <h2 class="font-heading text-2xl text-[#111111] mb-2">{{ __('site.gallery.empty_title') }}</h2>
                <p class="text-sm text-[#555555]">{{ __('site.gallery.empty_body') }}</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $item)
                    @php
                        $title = $item->localized('title', $currentLocale);
                        $caption = $item->localized('caption', $currentLocale);
                    @endphp
                    <figure data-reveal class="h-full bg-white border border-[#E2E2E2] rounded-[6px] overflow-hidden hover:shadow-md transition-shadow">
                        <button type="button"
                                data-lightbox-trigger
                                data-src="{{ $item->imageUrl() }}"
                                data-title="{{ $title }}"
                                data-caption="{{ $caption }}"
                                class="flex flex-col w-full h-full text-start group">
                            <div class="aspect-[4/3] w-full overflow-hidden bg-neutral-100 shrink-0">
                                <img src="{{ $item->imageUrl() }}"
                                     alt="{{ $title }}"
                                     width="1000"
                                     height="750"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <figcaption class="p-5 flex-1 flex flex-col">
                                <span class="block text-[11px] uppercase tracking-[0.12em] font-semibold text-[#8A6008] mb-1">
                                    {{ $item->categoryLabel($currentLocale) }}
                                </span>
                                <span class="block font-heading text-lg text-[#111111]">{{ $title }}</span>
                                @if($caption)
                                    <span class="block text-xs text-[#555555] mt-1.5 leading-relaxed line-clamp-2">{{ $caption }}</span>
                                @endif
                            </figcaption>
                        </button>
                    </figure>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Accessible Lightbox Modal --}}
    <div id="gallery-lightbox"
         class="fixed inset-0 z-50 hidden bg-black/90 p-4 sm:p-8 flex items-center justify-center"
         role="dialog"
         aria-modal="true"
         aria-label="Image preview">
        <div class="relative w-full max-w-4xl bg-white text-[#111111] rounded-[6px] overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-4 py-3 border-b border-[#E5E5E5]">
                <h2 id="lightbox-title" class="font-heading text-lg text-[#111111]"></h2>
                <button id="lightbox-close"
                        type="button"
                        aria-label="{{ __('site.gallery.close_lightbox') }}"
                        class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-[4px] border border-[#D4D4D4] text-[#111111] hover:bg-neutral-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
            <div class="bg-black flex items-center justify-center max-h-[70vh] overflow-hidden">
                <img id="lightbox-image" src="" alt="" width="1000" height="747" class="max-h-[70vh] w-auto object-contain">
            </div>
            <div class="px-4 py-3 border-t border-[#E5E5E5] flex items-center justify-between gap-4">
                <p id="lightbox-caption" class="text-sm text-[#444444]"></p>
                <div class="flex items-center gap-2 shrink-0">
                    <button id="lightbox-prev"
                            type="button"
                            aria-label="{{ __('site.gallery.prev_image') }}"
                            class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-[4px] border border-[#D4D4D4] text-[#111111] hover:bg-neutral-100">
                        &lsaquo;
                    </button>
                    <button id="lightbox-next"
                            type="button"
                            aria-label="{{ __('site.gallery.next_image') }}"
                            class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-[4px] border border-[#D4D4D4] text-[#111111] hover:bg-neutral-100">
                        &rsaquo;
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

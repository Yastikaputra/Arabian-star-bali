@props(['package', 'locale'])

@php
    $title = $package->localized('title', $locale);
    $duration = $package->localized('duration', $locale);
    $destinations = $package->localized('destinations', $locale);
    $shortDesc = $package->localized('short_description', $locale);
    $waMessage = \App\Services\WhatsAppService::packageMessage($title, $locale);
    $waUrl = \App\Services\WhatsAppService::url($waMessage);
@endphp

<article data-reveal class="group flex flex-col bg-white border border-[#E8E1D3] rounded-[8px] overflow-hidden transition-shadow duration-300 hover:shadow-[0_6px_22px_rgba(122,84,6,0.10)]">
    <a href="{{ route('tour-ideas.show', ['locale' => $locale, 'slug' => $package->slug]) }}" class="block relative aspect-[4/3] overflow-hidden bg-[#FAF6EC]">
        <img
            src="{{ $package->imageUrl() }}"
            alt="{{ $title }}"
            width="1000"
            height="747"
            loading="lazy"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
        <span class="absolute top-3 start-3 px-3 py-1 rounded-[4px] bg-[#7A5406]/95 text-xs font-medium text-[#F3D88A]">
            {{ $package->categoryLabel($locale) }}
        </span>
    </a>

    <div class="flex-1 flex flex-col p-6 text-center">
        <div class="text-xs text-[#6B6251] mb-1.5">
            {{ __('site.packages.duration') }}: <strong class="text-[#2B2418] font-semibold">{{ $duration }}</strong>
        </div>

        <h3 class="font-heading text-xl text-[#2B2418] mb-2 leading-snug">
            <a href="{{ route('tour-ideas.show', ['locale' => $locale, 'slug' => $package->slug]) }}" class="hover:text-[#7A5406] transition-colors">
                {{ $title }}
            </a>
        </h3>

        <p class="text-xs sm:text-sm text-[#5A503E] mb-3 line-clamp-2">
            {{ $destinations }}
        </p>

        @if($shortDesc)
            <p class="text-sm text-[#4A4235] mb-5 line-clamp-2 leading-relaxed">
                {{ $shortDesc }}
            </p>
        @endif

        <div class="mt-auto pt-4 border-t border-[#EFE8D8] mb-3.5">
            <a href="{{ route('cars.index', ['locale' => $locale]) }}" class="block text-xs text-[#7A5406] font-semibold hover:underline">
                {{ \App\Support\SiteHelper::formatFromVehicleRateNote(560000, $locale) }}
            </a>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('tour-ideas.show', ['locale' => $locale, 'slug' => $package->slug]) }}"
               class="btn-gold w-full !px-3 !py-2 !min-h-[36px] !text-xs">
                {{ __('site.packages.view_details') }}
            </a>
            <a href="{{ $waUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               data-wa-track="tour_idea_card"
               data-wa-item="{{ $title }}"
               class="btn-bronze w-full !px-3 !py-2 !min-h-[36px] !text-xs">
                {{ __('site.packages.book_whatsapp') }}
            </a>
        </div>
    </div>
</article>

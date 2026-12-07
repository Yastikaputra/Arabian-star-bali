@props(['vehicle', 'locale'])

@php
    $name = $vehicle->localized('name', $locale);
    $category = $vehicle->localized('category', $locale);
    $passengers = $vehicle->localized('passenger_capacity', $locale);
    $luggage = $vehicle->localized('luggage_capacity', $locale);
    $transmission = $vehicle->localized('transmission', $locale);
    $facilities = $vehicle->localized('facilities', $locale) ?? [];
    $priceUnit = $vehicle->localized('price_unit', $locale);
    $waUrl = \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::vehicleMessage($name, $category, $locale));
@endphp

<article data-reveal class="group flex flex-col bg-white border border-[#E5DEC9] rounded-[6px] overflow-hidden transition-shadow duration-300 hover:shadow-[0_6px_22px_rgba(122,84,6,0.10)]">
    <div class="relative aspect-[4/3] overflow-hidden bg-white border-b border-[#EFE8D8]">
        <img
            src="{{ $vehicle->imageUrl() }}"
            alt="{{ $name }} - {{ $category }}"
            width="1000"
            height="750"
            loading="lazy"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
        <span class="absolute top-3 start-3 px-3 py-1 rounded-[4px] bg-[#7A5406]/95 text-xs font-medium text-[#F3D88A]">
            {{ $category }}
        </span>
    </div>

    <div class="flex-1 flex flex-col p-6 text-center">
        <h3 class="font-heading text-2xl text-[#2B2418] mb-1.5">{{ $name }}</h3>

        <p class="font-heading text-xl font-semibold text-[#7A5406]">
            {{ $vehicle->formattedPrice() }} <span class="text-xs font-sans font-normal text-[#5A503E]">/ {{ $priceUnit }}</span>
        </p>

        <div class="w-24 h-[2px] bg-[#E0B34E] mx-auto my-4" aria-hidden="true"></div>

        <div class="space-y-1.5 text-sm text-[#3A3122] mb-6">
            <p class="font-medium text-[#2B2418]">
                {{ __('site.cars.overtime_label') }} : {{ __('site.cars.overtime_value') }}
            </p>
            @if(!empty($facilities))
                <p class="text-[#4A4235]">{{ implode(' · ', $facilities) }}</p>
            @endif
            <p>
                <span class="text-[#6B6251]">{{ __('site.cars.passengers') }}:</span>
                <strong>{{ $passengers }}</strong>
            </p>
            <p>
                <span class="text-[#6B6251]">{{ __('site.cars.luggage') }}:</span>
                <strong>{{ $luggage }}</strong>
                <span class="text-[#6B6251]"> · {{ $transmission }}</span>
            </p>
            <p class="font-medium text-[#7A5406] pt-1">{{ __('site.cars.included_note') }}</p>
        </div>

        <div class="mt-auto pt-2">
            <a href="{{ $waUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               data-wa-track="vehicle_card"
               data-wa-item="{{ $name }}"
               class="btn-bronze w-full uppercase">
                {{ __('site.cars.book_car') }}
            </a>
        </div>
    </div>
</article>

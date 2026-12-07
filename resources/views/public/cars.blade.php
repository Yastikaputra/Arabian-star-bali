@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-[#ECE4D3] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#7A5406]">{{ __('site.cars.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#4A4235] max-w-2xl mx-auto mt-5 leading-relaxed">{{ __('site.cars.page_subtitle') }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 bg-white">
        <div class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[4px] px-5 py-3.5 mb-10 text-xs sm:text-sm text-[#4A4235] text-center">
            {{ __('site.cars.dummy_disclaimer') }}
        </div>

        @if($vehicles->isEmpty())
            <div class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[6px] p-10 text-center">
                <h2 class="font-heading text-2xl text-[#2B2418] mb-2">{{ __('site.cars.empty_title') }}</h2>
                <p class="text-sm text-[#5A503E]">{{ __('site.cars.empty_body') }}</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($vehicles as $vehicle)
                    @php
                        $name = $vehicle->localized('name', $currentLocale);
                        $category = $vehicle->localized('category', $currentLocale);
                        $passengers = $vehicle->localized('passenger_capacity', $currentLocale);
                        $luggage = $vehicle->localized('luggage_capacity', $currentLocale);
                        $transmission = $vehicle->localized('transmission', $currentLocale);
                        $facilities = $vehicle->localized('facilities', $currentLocale) ?? [];
                        $priceUnit = $vehicle->localized('price_unit', $currentLocale);
                        $waUrl = \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::vehicleMessage($name, $category, $currentLocale));
                    @endphp
                    <article data-reveal class="group flex flex-col bg-white border border-[#E5DEC9] rounded-[6px] overflow-hidden">
                        <div class="relative aspect-[4/3] overflow-hidden bg-white border-b border-[#EFE8D8]">
                            <img
                                src="{{ $vehicle->imageUrl() }}"
                                alt="{{ $name }} - {{ $category }}"
                                width="1000"
                                height="747"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                            <span class="absolute top-3 start-3 px-3 py-1 rounded-[4px] bg-[#7A5406]/95 text-xs font-medium text-[#F3D88A]">
                                {{ $category }}
                            </span>
                        </div>

                        <div class="flex-1 flex flex-col p-6 text-center">
                            <h2 class="font-heading text-2xl text-[#2B2418] mb-1.5">{{ $name }}</h2>

                            <p class="font-heading text-xl font-semibold text-[#7A5406]">
                                {{ $vehicle->formattedPrice() }} <span class="text-xs font-sans font-normal text-[#5A503E]">/ {{ $priceUnit }}</span>
                            </p>

                            <div class="w-20 h-[2px] bg-[#E0B34E] mx-auto my-4" aria-hidden="true"></div>

                            <div class="space-y-1.5 text-sm text-[#3A3122] mb-6">
                                <p><span class="text-[#6B6251]">{{ __('site.cars.half_day_label') }}:</span> {{ __('site.cars.half_day_value') }}</p>
                                <p><span class="text-[#6B6251]">{{ __('site.cars.overtime_label') }}:</span> {{ __('site.cars.overtime_value') }}</p>
                                <p><span class="text-[#6B6251]">{{ __('site.cars.passengers') }}:</span> <strong>{{ $passengers }}</strong></p>
                                <p><span class="text-[#6B6251]">{{ __('site.cars.luggage') }}:</span> <strong>{{ $luggage }}</strong></p>
                                <p><span class="text-[#6B6251]">{{ __('site.cars.transmission') }}:</span> {{ $transmission }}</p>
                                <p class="font-medium text-[#7A5406]">{{ __('site.cars.included_note') }}</p>
                                @if(!empty($facilities))
                                    <p class="text-xs text-[#5A503E] pt-1">
                                        {{ implode(' · ', $facilities) }}
                                    </p>
                                @endif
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
                @endforeach
            </div>

            {{-- Charter & Coverage Area Policy Section (modeled on balihiredriver.com cars page) --}}
            <div class="mt-14 pt-12 border-t border-[#ECE4D3]">
                <h2 class="font-heading text-2xl sm:text-3xl text-[#7A5406] text-center mb-8">{{ __('site.cars.policy_title') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[6px] p-6">
                        <h3 class="font-heading text-lg text-[#2B2418] mb-2">{{ __('site.cars.policy_coverage_title') }}</h3>
                        <p class="text-sm text-[#4A4235] leading-relaxed">{{ __('site.cars.policy_coverage_body') }}</p>
                    </div>
                    <div class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[6px] p-6">
                        <h3 class="font-heading text-lg text-[#2B2418] mb-2">{{ __('site.cars.policy_hours_title') }}</h3>
                        <p class="text-sm text-[#4A4235] leading-relaxed">{{ __('site.cars.policy_hours_body') }}</p>
                    </div>
                    <div class="bg-[#FAF6EC] border border-[#E8DFCE] rounded-[6px] p-6">
                        <h3 class="font-heading text-lg text-[#2B2418] mb-2">{{ __('site.cars.policy_remote_title') }}</h3>
                        <p class="text-sm text-[#4A4235] leading-relaxed">{{ __('site.cars.policy_remote_body') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection

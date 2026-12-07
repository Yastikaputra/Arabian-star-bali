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
                    <x-vehicle-card :vehicle="$vehicle" :locale="$currentLocale" />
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

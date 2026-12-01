@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-[#ECECEC] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#8A6008]">{{ __('site.how_to_book.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#444444] max-w-2xl mx-auto mt-5 leading-relaxed">{{ __('site.how_to_book.page_subtitle') }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16 space-y-14 bg-white">
        {{-- Three Steps --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach(__('site.how_to_book.steps') as $step)
                <article data-reveal class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-7 flex flex-col">
                    <span class="font-heading text-4xl font-semibold text-[#8A6008] mb-3">{{ $step['number'] }}</span>
                    <h2 class="font-heading text-2xl text-[#111111] mb-3">{{ $step['title'] }}</h2>
                    <p class="text-sm sm:text-base text-[#444444] leading-relaxed">{{ $step['description'] }}</p>
                </article>
            @endforeach
        </div>

        {{-- Booking Policies --}}
        <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-7 sm:p-10">
            <h2 class="font-heading text-2xl sm:text-3xl text-[#8A6008] mb-8 text-center">{{ __('site.how_to_book.policies_title') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach(__('site.how_to_book.policies') as $policy)
                    <div class="border-t-2 border-[#E0B34E] pt-5">
                        <h3 class="font-heading text-xl text-[#111111] mb-2">{{ $policy['title'] }}</h3>
                        <p class="text-sm text-[#444444] leading-relaxed">{{ $policy['detail'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Ready CTA --}}
        <div class="text-center space-y-5 py-4" data-reveal>
            <h2 class="font-heading text-2xl sm:text-3xl text-[#111111]">{{ __('site.how_to_book.cta_title') }}</h2>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ \App\Services\WhatsAppService::url(\App\Services\WhatsAppService::generalMessage($currentLocale)) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   data-wa-track="how_to_book"
                   class="btn-bronze">
                    {{ __('site.how_to_book.cta_button') }}
                </a>
                <a href="{{ route('packages.index', ['locale' => $currentLocale]) }}" class="btn-gold">
                    {{ __('site.hero.cta_packages') }}
                </a>
            </div>
        </div>
    </section>
@endsection

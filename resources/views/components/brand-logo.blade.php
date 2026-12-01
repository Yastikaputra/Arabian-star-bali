@props(['size' => 'md', 'tone' => 'dark'])

@php
    $uploadedLogo = \App\Models\WebsiteSetting::val('site_logo', 'en', '');
    $companyName = \App\Models\WebsiteSetting::val('company_name', app()->getLocale(), __('site.brand'));
    $markSrc = $uploadedLogo ? asset($uploadedLogo) : asset('images/brand/arabian-star-mark.png');
    $titleColor = $tone === 'light' ? 'text-[#F3D88A]' : 'text-[#7A5406]';
    $subColor = $tone === 'light' ? 'text-[#F3D88A]' : 'text-[#8A6008]';
@endphp

@if($size === 'full')
    <span class="inline-flex flex-col items-center select-none">
        <img src="{{ $markSrc }}" alt="{{ $companyName }}" width="104" height="87" class="w-24 h-20 object-contain mb-2">
        <span class="font-heading text-xl tracking-[0.08em] uppercase text-[#7A5406]">
            {{ app()->getLocale() === 'ar' ? $companyName : 'ARABIAN STAR' }}
        </span>
        @if(app()->getLocale() !== 'ar')
            <span class="mt-1.5 flex items-center gap-2 text-[11px] tracking-[0.35em] uppercase text-[#8A6008]">
                <span class="w-6 h-px bg-[#C79A36]" aria-hidden="true"></span>
                <span>BALI</span>
                <span class="w-6 h-px bg-[#C79A36]" aria-hidden="true"></span>
            </span>
        @endif
    </span>
@else
    <span class="inline-flex items-center gap-2 sm:gap-2.5 select-none min-w-0">
        <img src="{{ $markSrc }}" alt="{{ $companyName }}" width="46" height="39" class="w-9 h-8 sm:w-11 sm:h-9 object-contain shrink-0">
        <span class="flex flex-col leading-none min-w-0">
            <span data-brand-title class="font-heading text-xs sm:text-base md:text-lg tracking-[0.06em] uppercase {{ $titleColor }} truncate transition-colors">
                {{ app()->getLocale() === 'ar' ? $companyName : 'ARABIAN STAR' }}
            </span>
            @if(app()->getLocale() !== 'ar')
                <span data-brand-sub class="mt-1 flex items-center gap-1.5 text-[9px] sm:text-[10px] tracking-[0.3em] uppercase {{ $subColor }} transition-colors">
                    <span class="w-3 sm:w-4 h-px bg-[#E0B34E]" aria-hidden="true"></span>
                    <span>BALI</span>
                    <span class="w-3 sm:w-4 h-px bg-[#E0B34E]" aria-hidden="true"></span>
                </span>
            @endif
        </span>
    </span>
@endif

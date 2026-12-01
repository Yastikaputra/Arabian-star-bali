@extends('layouts.app')

@section('content')
    <section class="bg-white border-b border-[#ECECEC] py-12 sm:py-16 text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl sm:text-4xl text-[#8A6008]">{{ __('site.airport.page_title') }}</h1>
            <div class="section-divider"></div>
            <p class="text-sm sm:text-base text-[#444444] max-w-2xl mx-auto mt-5 leading-relaxed">{{ __('site.airport.page_subtitle') }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 bg-white">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            {{-- Booking Form --}}
            <div class="lg:col-span-7 bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6 sm:p-8">
                <h2 class="font-heading text-2xl text-[#111111] mb-6">{{ __('site.airport.form_title') }}</h2>

                <form id="airport-transfer-form" class="space-y-5" novalidate>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="at-pickup-type" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.pickup_location') }}</label>
                            <select id="at-pickup-type" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] focus:border-[#111111]">
                                <option value="{{ __('site.airport.pickup_airport') }}">{{ __('site.airport.pickup_airport') }}</option>
                                <option value="{{ __('site.airport.pickup_hotel') }}">{{ __('site.airport.pickup_hotel') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="at-area" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.destination_area') }} *</label>
                            <select id="at-area" required class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] focus:border-[#111111]">
                                <option value="">{{ __('site.airport.select_area') }}</option>
                                @foreach($zones as $zone)
                                    <option value="{{ $zone->localized('area', $currentLocale) }}"
                                            data-price="{{ $zone->formattedPrice() }}"
                                            data-time="{{ $zone->localized('estimated_time', $currentLocale) }}">
                                        {{ $zone->localized('area', $currentLocale) }} ({{ $zone->formattedPrice() }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="at-hotel-address" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.pickup_address') }}</label>
                        <input id="at-hotel-address" type="text" placeholder="{{ __('site.airport.pickup_address_placeholder') }}"
                               class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="at-date" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.pickup_date') }} *</label>
                            <input id="at-date" type="date" required
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] focus:border-[#111111]">
                        </div>
                        <div>
                            <label for="at-time" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.pickup_time') }} *</label>
                            <input id="at-time" type="time" required
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] focus:border-[#111111]">
                        </div>
                        <div>
                            <label for="at-passengers" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.passengers') }} *</label>
                            <input id="at-passengers" type="number" min="1" max="14" value="2" required
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] focus:border-[#111111]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="at-flight" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.flight_number') }}</label>
                            <input id="at-flight" type="text" placeholder="{{ __('site.airport.flight_placeholder') }}"
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">
                        </div>
                        <div>
                            <label for="at-luggage" class="block text-xs font-medium text-[#444444] mb-1.5">{{ __('site.airport.luggage_info') }}</label>
                            <input id="at-luggage" type="text" placeholder="{{ __('site.airport.luggage_placeholder') }}"
                                   class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[4px] bg-white border border-[#D4D4D4] text-sm text-[#111111] placeholder-[#777777] focus:border-[#111111]">
                        </div>
                    </div>

                    {{-- Live Estimated Price Summary --}}
                    <div id="at-estimate-box" class="bg-white border border-[#DCDCDC] rounded-[4px] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="block text-xs text-[#666666]">{{ __('site.airport.estimated_rate') }}</span>
                            <span id="at-estimate-price" class="font-heading text-2xl font-semibold text-[#8A6008]">--</span>
                        </div>
                        <div class="sm:text-end">
                            <span class="block text-xs text-[#666666]">{{ __('site.airport.estimated_duration') }}</span>
                            <span id="at-estimate-time" class="text-sm font-semibold text-[#111111]">--</span>
                        </div>
                    </div>

                    <p id="at-error" class="hidden text-sm text-red-700 bg-red-50 border border-red-300 rounded-[4px] px-4 py-2.5" role="alert"></p>

                    <button type="submit" class="btn-bronze w-full">
                        {{ __('site.airport.submit_whatsapp') }}
                    </button>

                    <p class="text-xs text-[#555555]">
                        {{ __('site.airport.no_online_payment') }}
                    </p>
                </form>

                {{-- Generated WhatsApp Message Preview --}}
                <div id="at-whatsapp-preview" class="hidden mt-6 pt-6 border-t border-[#E5E5E5] space-y-3">
                    <h3 class="font-heading text-lg text-[#111111]">{{ __('site.airport.whatsapp_preview_title') }}</h3>
                    <pre id="at-preview-text" class="bg-white border border-[#DCDCDC] rounded-[4px] p-4 text-xs sm:text-sm text-[#222222] whitespace-pre-wrap font-sans"></pre>
                    <a id="at-whatsapp-link" href="#" target="_blank" rel="noopener noreferrer" class="btn-gold">
                        {{ __('site.airport.open_whatsapp_now') }}
                    </a>
                </div>
            </div>

            {{-- Area Rate Table --}}
            <div class="lg:col-span-5 bg-[#FAFAFA] border border-[#E5E5E5] rounded-[6px] p-6 sm:p-7">
                <h2 class="font-heading text-2xl text-[#111111] mb-2">{{ __('site.airport.rates_title') }}</h2>
                <p class="text-xs sm:text-sm text-[#555555] mb-5 leading-relaxed">{{ __('site.airport.rates_note') }}</p>

                <div class="overflow-x-auto">
                    <table class="w-full text-start text-sm">
                        <thead>
                            <tr class="border-b-2 border-[#E0B34E] text-xs text-[#111111] uppercase">
                                <th class="py-3 text-start font-semibold">{{ __('site.airport.area_col') }}</th>
                                <th class="py-3 text-start font-semibold">{{ __('site.airport.time_col') }}</th>
                                <th class="py-3 text-end font-semibold">{{ __('site.airport.price_col') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E5E5]">
                            @foreach($zones as $zone)
                                <tr class="hover:bg-white">
                                    <td class="py-3 text-[#111111]">{{ $zone->localized('area', $currentLocale) }}</td>
                                    <td class="py-3 text-[#555555] text-xs">{{ $zone->localized('estimated_time', $currentLocale) }}</td>
                                    <td class="py-3 text-end font-heading font-semibold text-[#8A6008] whitespace-nowrap">{{ $zone->formattedPrice() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const areaSelect = document.getElementById('at-area');
    const priceEl = document.getElementById('at-estimate-price');
    const timeEl = document.getElementById('at-estimate-time');
    const form = document.getElementById('airport-transfer-form');
    const errorEl = document.getElementById('at-error');
    const previewWrap = document.getElementById('at-whatsapp-preview');
    const previewText = document.getElementById('at-preview-text');
    const previewLink = document.getElementById('at-whatsapp-link');
    const waNumber = @json(\App\Services\WhatsAppService::cleanNumber());
    const locale = @json($currentLocale);

    const updateEstimate = () => {
        const opt = areaSelect.options[areaSelect.selectedIndex];
        if (!opt || !opt.value) {
            priceEl.textContent = '--';
            timeEl.textContent = '--';
            return;
        }
        priceEl.textContent = opt.getAttribute('data-price') || '--';
        timeEl.textContent = opt.getAttribute('data-time') || '--';
    };

    areaSelect.addEventListener('change', updateEstimate);
    updateEstimate();

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        errorEl.classList.add('hidden');

        const pickupType = document.getElementById('at-pickup-type').value;
        const area = areaSelect.value;
        const hotelAddress = document.getElementById('at-hotel-address').value.trim();
        const date = document.getElementById('at-date').value;
        const time = document.getElementById('at-time').value;
        const passengers = document.getElementById('at-passengers').value;
        const flight = document.getElementById('at-flight').value.trim();
        const luggage = document.getElementById('at-luggage').value.trim();
        const estPrice = priceEl.textContent;

        if (!area || !date || !time || !passengers) {
            errorEl.textContent = locale === 'ar'
                ? 'يرجى تحديد منطقة الوجهة وتاريخ ووقت الاستلام وعدد الركاب.'
                : 'Please select your destination area, pickup date, pickup time, and passenger count.';
            errorEl.classList.remove('hidden');
            return;
        }

        const msg = locale === 'ar'
            ? `مرحباً أرابيان ستار بالي، أرغب في حجز خدمة توصيل المطار.\n\nموقع الاستلام: ${pickupType}\nمنطقة الوجهة: ${area}\nاسم الفندق / العنوان: ${hotelAddress || '-'}\nتاريخ الاستلام: ${date}\nوقت الاستلام: ${time}\nعدد الركاب: ${passengers}\nرقم الرحلة: ${flight || '-'}\nالأمتعة: ${luggage || '-'}\nالسعر التقديري: ${estPrice}\n\nيرجى تأكيد الحجز والتفاصيل.`
            : `Hello Arabian Star Bali, I would like to book an Airport Transfer.\n\nPickup Location: ${pickupType}\nDestination Area: ${area}\nHotel / Villa Name: ${hotelAddress || '-'}\nPickup Date: ${date}\nPickup Time: ${time}\nPassengers: ${passengers}\nFlight Number: ${flight || '-'}\nLuggage Info: ${luggage || '-'}\nEstimated Rate: ${estPrice}\n\nPlease confirm availability.`;

        const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
        previewText.textContent = msg;
        previewLink.href = waUrl;
        previewWrap.classList.remove('hidden');

        if (typeof window.trackWhatsAppConversion === 'function') {
            window.trackWhatsAppConversion('airport_transfer_form', area);
        }

        window.open(waUrl, '_blank', 'noopener,noreferrer');
    });
});
</script>
@endpush

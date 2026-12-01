@extends('layouts.admin')

@section('title', $package->exists ? 'Edit Tour Package' : 'Create Tour Package')

@section('content')
    @php
        $itineraryToText = fn($rows) => collect($rows ?? [])->map(fn($r) => ($r['time'] ?? '') . ' | ' . ($r['title'] ?? '') . ' | ' . ($r['detail'] ?? ''))->implode("\n");
        $faqToText = fn($rows) => collect($rows ?? [])->map(fn($r) => ($r['q'] ?? '') . ' | ' . ($r['a'] ?? ''))->implode("\n");
        $tiersToText = fn($rows) => collect($rows ?? [])->map(fn($r) => ($r['label'] ?? '') . ' | ' . ($r['price_idr'] ?? 0))->implode("\n");
    @endphp

    <div class="flex items-center justify-between gap-4 mb-7">
        <div>
            <h1 class="font-heading text-3xl text-[#EFE9DA]">{{ $package->exists ? 'Edit Tour Package' : 'Add Tour Package' }}</h1>
            <p class="text-sm text-[#A79F8B] mt-1">Fill both English and Arabic fields for bilingual support.</p>
        </div>
        <a href="{{ route('admin.packages.index') }}" class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg border border-[#E0B34E]/35 text-sm text-[#EFE9DA]">
            Back to Packages
        </a>
    </div>

    <form method="POST"
          action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}"
          enctype="multipart/form-data"
          class="space-y-7 bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 sm:p-8">
        @csrf
        @if($package->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="category" class="block text-xs text-[#A79F8B] mb-1.5">Category *</label>
                <select id="category" name="category" required class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    @foreach($categories as $key => $labels)
                        <option value="{{ $key }}" @selected(old('category', $package->category) === $key)>{{ $labels['en'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="price_idr" class="block text-xs text-[#A79F8B] mb-1.5">Price From (IDR) *</label>
                <input id="price_idr" type="number" name="price_idr" min="0" value="{{ old('price_idr', $package->price_idr) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="duration_hours" class="block text-xs text-[#A79F8B] mb-1.5">Duration Hours (Filter)</label>
                <input id="duration_hours" type="number" name="duration_hours" min="1" value="{{ old('duration_hours', $package->duration_hours) }}"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="sort_order" class="block text-xs text-[#A79F8B] mb-1.5">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $package->sort_order ?? 0) }}"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="title_en" class="block text-xs text-[#A79F8B] mb-1.5">Package Title (EN) *</label>
                <input id="title_en" type="text" name="title_en" value="{{ old('title_en', $package->title_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="title_ar" class="block text-xs text-[#A79F8B] mb-1.5">Package Title (AR) *</label>
                <input id="title_ar" type="text" name="title_ar" dir="rtl" value="{{ old('title_ar', $package->title_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="duration_en" class="block text-xs text-[#A79F8B] mb-1.5">Duration Label (EN) *</label>
                <input id="duration_en" type="text" name="duration_en" value="{{ old('duration_en', $package->duration_en) }}" required placeholder="e.g., 10 Hours"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="duration_ar" class="block text-xs text-[#A79F8B] mb-1.5">Duration Label (AR) *</label>
                <input id="duration_ar" type="text" name="duration_ar" dir="rtl" value="{{ old('duration_ar', $package->duration_ar) }}" required placeholder="مثال: 10 ساعات"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="destinations_en" class="block text-xs text-[#A79F8B] mb-1.5">Destinations (EN) *</label>
                <input id="destinations_en" type="text" name="destinations_en" value="{{ old('destinations_en', $package->destinations_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="destinations_ar" class="block text-xs text-[#A79F8B] mb-1.5">Destinations (AR) *</label>
                <input id="destinations_ar" type="text" name="destinations_ar" dir="rtl" value="{{ old('destinations_ar', $package->destinations_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="short_description_en" class="block text-xs text-[#A79F8B] mb-1.5">Short Card Summary (EN)</label>
                <textarea id="short_description_en" name="short_description_en" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('short_description_en', $package->short_description_en) }}</textarea>
            </div>
            <div>
                <label for="short_description_ar" class="block text-xs text-[#A79F8B] mb-1.5">Short Card Summary (AR)</label>
                <textarea id="short_description_ar" name="short_description_ar" dir="rtl" rows="2" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('short_description_ar', $package->short_description_ar) }}</textarea>
            </div>

            <div>
                <label for="description_en" class="block text-xs text-[#A79F8B] mb-1.5">Full Description (EN) *</label>
                <textarea id="description_en" name="description_en" rows="4" required class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('description_en', $package->description_en) }}</textarea>
            </div>
            <div>
                <label for="description_ar" class="block text-xs text-[#A79F8B] mb-1.5">Full Description (AR) *</label>
                <textarea id="description_ar" name="description_ar" dir="rtl" rows="4" required class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('description_ar', $package->description_ar) }}</textarea>
            </div>
        </div>

        {{-- Image Upload --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-[#E0B34E]/15">
            <div>
                <label for="main_image_file" class="block text-xs text-[#A79F8B] mb-1.5">Upload New Cover Photo (JPG/PNG/WebP)</label>
                <input id="main_image_file" type="file" name="main_image_file" accept="image/*"
                       class="w-full text-sm text-[#A79F8B] file:me-3 file:px-4 file:py-2 file:rounded-lg file:border-0 file:bg-[#E0B34E] file:text-black file:font-semibold">
            </div>
            <div>
                <label for="main_image" class="block text-xs text-[#A79F8B] mb-1.5">Or Existing Image Path</label>
                <input id="main_image" type="text" name="main_image" value="{{ old('main_image', $package->main_image) }}" placeholder="images/packages/ubud-highlights.jpg"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
        </div>

        {{-- Lists & Structured Lines --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-[#E0B34E]/15">
            <div>
                <label for="included_en_text" class="block text-xs text-[#A79F8B] mb-1.5">What's Included (EN, one per line)</label>
                <textarea id="included_en_text" name="included_en_text" rows="4" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('included_en_text', implode("\n", $package->included_en ?? [])) }}</textarea>
            </div>
            <div>
                <label for="included_ar_text" class="block text-xs text-[#A79F8B] mb-1.5">What's Included (AR, one per line)</label>
                <textarea id="included_ar_text" name="included_ar_text" dir="rtl" rows="4" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('included_ar_text', implode("\n", $package->included_ar ?? [])) }}</textarea>
            </div>

            <div>
                <label for="excluded_en_text" class="block text-xs text-[#A79F8B] mb-1.5">What's Excluded (EN, one per line)</label>
                <textarea id="excluded_en_text" name="excluded_en_text" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('excluded_en_text', implode("\n", $package->excluded_en ?? [])) }}</textarea>
            </div>
            <div>
                <label for="excluded_ar_text" class="block text-xs text-[#A79F8B] mb-1.5">What's Excluded (AR, one per line)</label>
                <textarea id="excluded_ar_text" name="excluded_ar_text" dir="rtl" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('excluded_ar_text', implode("\n", $package->excluded_ar ?? [])) }}</textarea>
            </div>

            <div>
                <label for="itinerary_en_text" class="block text-xs text-[#A79F8B] mb-1.5">Itinerary (EN, format per line: <code>Time | Title | Detail</code>)</label>
                <textarea id="itinerary_en_text" name="itinerary_en_text" rows="5" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">{{ old('itinerary_en_text', $itineraryToText($package->itinerary_en)) }}</textarea>
            </div>
            <div>
                <label for="itinerary_ar_text" class="block text-xs text-[#A79F8B] mb-1.5">Itinerary (AR, format per line: <code>Time | Title | Detail</code>)</label>
                <textarea id="itinerary_ar_text" name="itinerary_ar_text" dir="rtl" rows="5" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">{{ old('itinerary_ar_text', $itineraryToText($package->itinerary_ar)) }}</textarea>
            </div>

            <div>
                <label for="pricing_tiers_en_text" class="block text-xs text-[#A79F8B] mb-1.5">Group Pricing Tiers (EN, format: <code>Label | PriceIDR</code>)</label>
                <textarea id="pricing_tiers_en_text" name="pricing_tiers_en_text" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">{{ old('pricing_tiers_en_text', $tiersToText($package->pricing_tiers_en)) }}</textarea>
            </div>
            <div>
                <label for="pricing_tiers_ar_text" class="block text-xs text-[#A79F8B] mb-1.5">Group Pricing Tiers (AR, format: <code>Label | PriceIDR</code>)</label>
                <textarea id="pricing_tiers_ar_text" name="pricing_tiers_ar_text" dir="rtl" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">{{ old('pricing_tiers_ar_text', $tiersToText($package->pricing_tiers_ar)) }}</textarea>
            </div>

            <div>
                <label for="notes_en_text" class="block text-xs text-[#A79F8B] mb-1.5">Important Notes (EN, one per line)</label>
                <textarea id="notes_en_text" name="notes_en_text" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('notes_en_text', implode("\n", $package->notes_en ?? [])) }}</textarea>
            </div>
            <div>
                <label for="notes_ar_text" class="block text-xs text-[#A79F8B] mb-1.5">Important Notes (AR, one per line)</label>
                <textarea id="notes_ar_text" name="notes_ar_text" dir="rtl" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('notes_ar_text', implode("\n", $package->notes_ar ?? [])) }}</textarea>
            </div>

            <div>
                <label for="faq_en_text" class="block text-xs text-[#A79F8B] mb-1.5">FAQ (EN, format per line: <code>Question | Answer</code>)</label>
                <textarea id="faq_en_text" name="faq_en_text" rows="4" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">{{ old('faq_en_text', $faqToText($package->faq_en)) }}</textarea>
            </div>
            <div>
                <label for="faq_ar_text" class="block text-xs text-[#A79F8B] mb-1.5">FAQ (AR, format per line: <code>Question | Answer</code>)</label>
                <textarea id="faq_ar_text" name="faq_ar_text" dir="rtl" rows="4" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">{{ old('faq_ar_text', $faqToText($package->faq_ar)) }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 pt-4 border-t border-[#E0B34E]/15 text-sm">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active)) class="rounded border-[#E0B34E]/40 bg-black text-[#E0B34E]">
                <span>Active (Visible on website)</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $package->is_popular)) class="rounded border-[#E0B34E]/40 bg-black text-[#E0B34E]">
                <span>Featured in Homepage Popular Tours</span>
            </label>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.packages.index') }}" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg border border-white/20 text-sm text-[#A79F8B]">
                Cancel
            </a>
            <button type="submit" class="min-h-[44px] px-6 py-2.5 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                {{ $package->exists ? 'Save Changes' : 'Create Package' }}
            </button>
        </div>
    </form>
@endsection

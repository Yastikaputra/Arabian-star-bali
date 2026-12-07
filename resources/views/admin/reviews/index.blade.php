@extends('layouts.admin')

@section('title', 'Manage Reviews')

@section('content')
    <div class="mb-7">
        <h1 class="font-heading text-3xl text-[#EFE9DA]">Manage Guest Reviews</h1>
        <p class="text-sm text-[#A79F8B] mt-1">Add, edit, reorder, hide/show, or delete customer reviews displayed on the homepage.</p>
    </div>

    {{-- Add Review --}}
    <form method="POST" action="{{ route('admin.reviews.store') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 mb-8 space-y-4">
        @csrf
        <h2 class="font-heading text-lg text-[#F3D88A]">Add Verified Customer Review</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="rev-author" class="block text-xs text-[#A79F8B] mb-1">Guest Name</label>
                <input id="rev-author" type="text" name="author_name" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="rev-country-en" class="block text-xs text-[#A79F8B] mb-1">Country (EN)</label>
                <input id="rev-country-en" type="text" name="origin_country_en" placeholder="e.g., UAE" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="rev-country-ar" class="block text-xs text-[#A79F8B] mb-1">Country (AR)</label>
                <input id="rev-country-ar" type="text" name="origin_country_ar" dir="rtl" placeholder="مثال: الإمارات" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="rev-rating" class="block text-xs text-[#A79F8B] mb-1">Rating (1-5)</label>
                <input id="rev-rating" type="number" name="rating" min="1" max="5" value="5" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="rev-en" class="block text-xs text-[#A79F8B] mb-1">Review Content (EN) *</label>
                <textarea id="rev-en" name="content_en" rows="3" required class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]"></textarea>
            </div>
            <div>
                <label for="rev-ar" class="block text-xs text-[#A79F8B] mb-1">Review Content (AR) *</label>
                <textarea id="rev-ar" name="content_ar" dir="rtl" rows="3" required class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]"></textarea>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="min-h-[42px] px-5 py-2 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                Save Review
            </button>
        </div>
    </form>

    {{-- Existing Reviews (Inline Editable + Toggle + Delete) --}}
    <div class="space-y-4">
        @foreach($reviews as $review)
            <div class="bg-[#0B0A08] border border-[#E0B34E]/20 rounded-xl p-5 space-y-4">
                <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_active" value="{{ $review->is_active ? 1 : 0 }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        <div>
                            <label class="block text-[11px] text-[#A79F8B] mb-1">Guest Name</label>
                            <input type="text" name="author_name" value="{{ $review->author_name }}" class="w-full px-3 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#A79F8B] mb-1">Country (EN)</label>
                            <input type="text" name="origin_country_en" value="{{ $review->origin_country_en }}" class="w-full px-3 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#A79F8B] mb-1">Country (AR)</label>
                            <input type="text" name="origin_country_ar" dir="rtl" value="{{ $review->origin_country_ar }}" class="w-full px-3 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#A79F8B] mb-1">Rating (1-5)</label>
                            <input type="number" name="rating" min="1" max="5" value="{{ $review->rating ?? 5 }}" class="w-full px-3 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#A79F8B] mb-1">Order</label>
                            <input type="number" name="sort_order" min="0" value="{{ $review->sort_order ?? 0 }}" class="w-full px-3 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] text-[#A79F8B] mb-1">Review Content (EN)</label>
                            <textarea name="content_en" rows="2" required class="w-full px-3 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">{{ $review->content_en }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#A79F8B] mb-1">Review Content (AR)</label>
                            <textarea name="content_ar" dir="rtl" rows="2" required class="w-full px-3 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">{{ $review->content_ar }}</textarea>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <button type="submit" class="px-4 py-1.5 rounded bg-[#E0B34E]/20 border border-[#E0B34E]/45 text-xs text-[#F3D88A] font-medium hover:bg-[#E0B34E] hover:text-black">
                            Save Changes
                        </button>
                </form>
                        <div class="flex items-center gap-3 text-xs">
                            <form method="POST" action="{{ route('admin.reviews.toggle-active', $review) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 rounded border {{ $review->is_active ? 'border-emerald-500/40 text-emerald-300' : 'border-red-500/40 text-red-300' }}">
                                    {{ $review->is_active ? 'Visible' : 'Hidden' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-300 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
            </div>
        @endforeach
    </div>
@endsection

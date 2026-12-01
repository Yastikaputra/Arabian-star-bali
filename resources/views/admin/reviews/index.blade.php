@extends('layouts.admin')

@section('title', 'Manage Reviews')

@section('content')
    <div class="mb-7">
        <h1 class="font-heading text-3xl text-[#EFE9DA]">Manage Guest Reviews</h1>
        <p class="text-sm text-[#A79F8B] mt-1">Keep the honest placeholder active until real verified customer reviews are added below.</p>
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

    {{-- Existing Reviews --}}
    <div class="space-y-4">
        @foreach($reviews as $review)
            <div class="bg-[#0B0A08] border border-[#E0B34E]/20 rounded-xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-3">
                        <span class="font-medium text-[#EFE9DA]">{{ $review->author_name ?: 'Placeholder Entry' }}</span>
                        @if($review->is_placeholder)
                            <span class="px-2 py-0.5 rounded bg-[#E0B34E]/20 border border-[#E0B34E]/40 text-[11px] text-[#F3D88A]">Placeholder</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <form method="POST" action="{{ route('admin.reviews.toggle-active', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-2.5 py-1 rounded border {{ $review->is_active ? 'border-emerald-500/40 text-emerald-300' : 'border-red-500/40 text-red-300' }}">
                                {{ $review->is_active ? 'Active' : 'Hidden' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-300 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
                <p class="text-sm text-[#EFE9DA]/90">{{ $review->content_en }}</p>
                <p class="text-sm text-[#A79F8B] mt-1" dir="rtl">{{ $review->content_ar }}</p>
            </div>
        @endforeach
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Manage Gallery')

@section('content')
    <div class="mb-7">
        <h1 class="font-heading text-3xl text-[#EFE9DA]">Manage Gallery</h1>
        <p class="text-sm text-[#A79F8B] mt-1">Upload photos and organize them into Bali Destinations, Vehicles, or Travel Experiences.</p>
    </div>

    {{-- Upload Form + ZIP Batch Import --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="lg:col-span-2 bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 space-y-4">
            @csrf
            <h2 class="font-heading text-lg text-[#F3D88A]">Upload New Photo</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="gal-category" class="block text-xs text-[#A79F8B] mb-1">Category *</label>
                    <select id="gal-category" name="category" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                        @foreach($categories as $key => $labels)
                            <option value="{{ $key }}">{{ $labels['en'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="gal-title-en" class="block text-xs text-[#A79F8B] mb-1">Title (EN) *</label>
                    <input id="gal-title-en" type="text" name="title_en" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="gal-title-ar" class="block text-xs text-[#A79F8B] mb-1">Title (AR) *</label>
                    <input id="gal-title-ar" type="text" name="title_ar" dir="rtl" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="gal-cap-en" class="block text-xs text-[#A79F8B] mb-1">Caption (EN)</label>
                    <input id="gal-cap-en" type="text" name="caption_en" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="gal-cap-ar" class="block text-xs text-[#A79F8B] mb-1">Caption (AR)</label>
                    <input id="gal-cap-ar" type="text" name="caption_ar" dir="rtl" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <div>
                    <label for="gal-file" class="block text-xs text-[#A79F8B] mb-1">Photo File *</label>
                    <input id="gal-file" type="file" name="image_file" accept="image/*" required class="w-full text-xs text-[#A79F8B] file:me-2 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-[#E0B34E] file:text-black file:font-semibold">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="min-h-[42px] px-5 py-2 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                    Upload Photo
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.gallery.import-zip') }}" enctype="multipart/form-data" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 space-y-4">
            @csrf
            <h2 class="font-heading text-lg text-[#F3D88A]">Bulk Import (.ZIP)</h2>
            <p class="text-xs text-[#A79F8B]">Upload a ZIP archive containing multiple JPG/PNG/WebP photos.</p>
            <div>
                <label for="zip-category" class="block text-xs text-[#A79F8B] mb-1">Default Category *</label>
                <select id="zip-category" name="category" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    @foreach($categories as $key => $labels)
                        <option value="{{ $key }}" @selected($key === 'travel_experiences')>{{ $labels['en'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="zip-prefix-en" class="block text-xs text-[#A79F8B] mb-1">Title Prefix (EN)</label>
                    <input id="zip-prefix-en" type="text" name="title_prefix_en" value="Bali Guest Moment" class="w-full min-h-[40px] px-3 py-1.5 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">
                </div>
                <div>
                    <label for="zip-prefix-ar" class="block text-xs text-[#A79F8B] mb-1">Title Prefix (AR)</label>
                    <input id="zip-prefix-ar" type="text" name="title_prefix_ar" dir="rtl" value="لحظات ضيوف بالي" class="w-full min-h-[40px] px-3 py-1.5 rounded-lg bg-black border border-[#E0B34E]/30 text-xs text-[#EFE9DA]">
                </div>
            </div>
            <div>
                <label for="zip-file" class="block text-xs text-[#A79F8B] mb-1">ZIP Archive *</label>
                <input id="zip-file" type="file" name="zip_file" accept=".zip,application/zip" required class="w-full text-xs text-[#A79F8B] file:me-2 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-[#E0B34E] file:text-black file:font-semibold">
            </div>
            <button type="submit" class="w-full min-h-[42px] px-4 py-2 rounded-lg bg-[#E0B34E]/20 border border-[#E0B34E]/60 text-[#F3D88A] text-sm font-semibold hover:bg-[#E0B34E] hover:text-black">
                Extract &amp; Add All Photos
            </button>
        </form>
    </div>

    {{-- Gallery Items --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($items as $item)
            <div class="bg-[#0B0A08] border border-[#E0B34E]/20 rounded-xl overflow-hidden flex flex-col">
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title_en }}" width="400" height="300" class="w-full aspect-[4/3] object-cover">
                <form method="POST" action="{{ route('admin.gallery.update', $item) }}" class="p-4 space-y-2.5 flex-1">
                    @csrf
                    @method('PUT')
                    <select name="category" class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#F3D88A]">
                        @foreach($categories as $key => $labels)
                            <option value="{{ $key }}" @selected($item->category === $key)>{{ $labels['en'] }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="title_en" value="{{ $item->title_en }}" required class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                    <input type="text" name="title_ar" dir="rtl" value="{{ $item->title_ar }}" required class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                    <input type="text" name="caption_en" value="{{ $item->caption_en }}" placeholder="Caption (EN)" class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#A79F8B]">
                    <input type="text" name="caption_ar" dir="rtl" value="{{ $item->caption_ar }}" placeholder="Caption (AR)" class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#A79F8B]">
                    <input type="hidden" name="is_active" value="{{ $item->is_active ? 1 : 0 }}">
                    <button type="submit" class="w-full py-1.5 rounded bg-[#E0B34E]/20 border border-[#E0B34E]/45 text-xs text-[#F3D88A] hover:bg-[#E0B34E] hover:text-black">Save Metadata</button>
                </form>
                <div class="px-4 py-3 border-t border-[#E0B34E]/15 flex items-center justify-between text-xs">
                    <form method="POST" action="{{ route('admin.gallery.toggle-active', $item) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 rounded border {{ $item->is_active ? 'border-emerald-500/40 text-emerald-300' : 'border-red-500/40 text-red-300' }}">
                            {{ $item->is_active ? 'Visible' : 'Hidden' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete this photo?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-300 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection

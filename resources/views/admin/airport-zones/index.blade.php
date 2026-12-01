@extends('layouts.admin')

@section('title', 'Airport Transfer Rates')

@section('content')
    <div class="mb-7">
        <h1 class="font-heading text-3xl text-[#EFE9DA]">Airport Transfer Zones &amp; Rates</h1>
        <p class="text-sm text-[#A79F8B] mt-1">Edit area names, estimated travel durations, and sample transfer rates (IDR).</p>
    </div>

    {{-- Add New Zone --}}
    <form method="POST" action="{{ route('admin.airport-zones.store') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 mb-8">
        @csrf
        <h2 class="font-heading text-lg text-[#F3D88A] mb-4">Add New Destination Zone</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label for="new-area-en" class="block text-xs text-[#A79F8B] mb-1">Area (EN) *</label>
                <input id="new-area-en" type="text" name="area_en" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="new-area-ar" class="block text-xs text-[#A79F8B] mb-1">Area (AR) *</label>
                <input id="new-area-ar" type="text" name="area_ar" dir="rtl" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="new-time-en" class="block text-xs text-[#A79F8B] mb-1">Est. Time (EN) *</label>
                <input id="new-time-en" type="text" name="estimated_time_en" placeholder="30-45 mins" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="new-time-ar" class="block text-xs text-[#A79F8B] mb-1">Est. Time (AR) *</label>
                <input id="new-time-ar" type="text" name="estimated_time_ar" dir="rtl" placeholder="30-45 دقيقة" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label for="new-price" class="block text-xs text-[#A79F8B] mb-1">Price (IDR) *</label>
                    <input id="new-price" type="number" name="price_idr" min="0" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                </div>
                <button type="submit" class="min-h-[42px] px-4 py-2 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">Add</button>
            </div>
        </div>
    </form>

    {{-- Editable Zones --}}
    <div class="space-y-4">
        @foreach($zones as $zone)
            <div class="bg-[#0B0A08] border border-[#E0B34E]/20 rounded-xl p-5">
                <form method="POST" action="{{ route('admin.airport-zones.update', $zone) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs text-[#A79F8B] mb-1">Area (EN)</label>
                        <input type="text" name="area_en" value="{{ $zone->area_en }}" required class="w-full min-h-[40px] px-3 py-1.5 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    </div>
                    <div>
                        <label class="block text-xs text-[#A79F8B] mb-1">Area (AR)</label>
                        <input type="text" name="area_ar" dir="rtl" value="{{ $zone->area_ar }}" required class="w-full min-h-[40px] px-3 py-1.5 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    </div>
                    <div>
                        <label class="block text-xs text-[#A79F8B] mb-1">Time (EN)</label>
                        <input type="text" name="estimated_time_en" value="{{ $zone->estimated_time_en }}" required class="w-full min-h-[40px] px-3 py-1.5 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    </div>
                    <div>
                        <label class="block text-xs text-[#A79F8B] mb-1">Time (AR)</label>
                        <input type="text" name="estimated_time_ar" dir="rtl" value="{{ $zone->estimated_time_ar }}" required class="w-full min-h-[40px] px-3 py-1.5 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    </div>
                    <div>
                        <label class="block text-xs text-[#A79F8B] mb-1">Price (IDR)</label>
                        <input type="number" name="price_idr" min="0" value="{{ $zone->price_idr }}" required class="w-full min-h-[40px] px-3 py-1.5 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
                    </div>
                    <div class="flex items-center gap-2 justify-end">
                        <input type="hidden" name="is_active" value="{{ $zone->is_active ? 1 : 0 }}">
                        <button type="submit" class="min-h-[40px] px-3.5 py-1.5 rounded-lg bg-[#E0B34E] text-black text-xs font-semibold hover:bg-[#F3D88A]">Save</button>
                    </div>
                </form>
                <div class="mt-3 pt-3 border-t border-[#E0B34E]/10 flex items-center justify-between text-xs">
                    <form method="POST" action="{{ route('admin.airport-zones.toggle-active', $zone) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 rounded border {{ $zone->is_active ? 'border-emerald-500/40 text-emerald-300' : 'border-red-500/40 text-red-300' }}">
                            {{ $zone->is_active ? 'Active' : 'Disabled' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.airport-zones.destroy', $zone) }}" onsubmit="return confirm('Delete this zone?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-300 hover:underline">Delete Zone</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection

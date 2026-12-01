@extends('layouts.admin')

@section('title', $vehicle->exists ? 'Edit Vehicle' : 'Add Vehicle')

@section('content')
    <div class="flex items-center justify-between gap-4 mb-7">
        <div>
            <h1 class="font-heading text-3xl text-[#EFE9DA]">{{ $vehicle->exists ? 'Edit Vehicle' : 'Add Vehicle' }}</h1>
            <p class="text-sm text-[#A79F8B] mt-1">Provide English and Arabic details plus photo for the vehicle card.</p>
        </div>
        <a href="{{ route('admin.vehicles.index') }}" class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg border border-[#E0B34E]/35 text-sm text-[#EFE9DA]">
            Back to Fleet
        </a>
    </div>

    <form method="POST"
          action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}"
          enctype="multipart/form-data"
          class="space-y-6 bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 sm:p-8">
        @csrf
        @if($vehicle->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="name_en" class="block text-xs text-[#A79F8B] mb-1.5">Vehicle Name (EN) *</label>
                <input id="name_en" type="text" name="name_en" value="{{ old('name_en', $vehicle->name_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="name_ar" class="block text-xs text-[#A79F8B] mb-1.5">Vehicle Name (AR) *</label>
                <input id="name_ar" type="text" name="name_ar" dir="rtl" value="{{ old('name_ar', $vehicle->name_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="category_en" class="block text-xs text-[#A79F8B] mb-1.5">Category (EN) *</label>
                <input id="category_en" type="text" name="category_en" value="{{ old('category_en', $vehicle->category_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="category_ar" class="block text-xs text-[#A79F8B] mb-1.5">Category (AR) *</label>
                <input id="category_ar" type="text" name="category_ar" dir="rtl" value="{{ old('category_ar', $vehicle->category_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="passenger_capacity_en" class="block text-xs text-[#A79F8B] mb-1.5">Passenger Capacity (EN) *</label>
                <input id="passenger_capacity_en" type="text" name="passenger_capacity_en" value="{{ old('passenger_capacity_en', $vehicle->passenger_capacity_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="passenger_capacity_ar" class="block text-xs text-[#A79F8B] mb-1.5">Passenger Capacity (AR) *</label>
                <input id="passenger_capacity_ar" type="text" name="passenger_capacity_ar" dir="rtl" value="{{ old('passenger_capacity_ar', $vehicle->passenger_capacity_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="luggage_capacity_en" class="block text-xs text-[#A79F8B] mb-1.5">Luggage Capacity (EN) *</label>
                <input id="luggage_capacity_en" type="text" name="luggage_capacity_en" value="{{ old('luggage_capacity_en', $vehicle->luggage_capacity_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="luggage_capacity_ar" class="block text-xs text-[#A79F8B] mb-1.5">Luggage Capacity (AR) *</label>
                <input id="luggage_capacity_ar" type="text" name="luggage_capacity_ar" dir="rtl" value="{{ old('luggage_capacity_ar', $vehicle->luggage_capacity_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>

            <div>
                <label for="transmission_en" class="block text-xs text-[#A79F8B] mb-1.5">Transmission (EN) *</label>
                <input id="transmission_en" type="text" name="transmission_en" value="{{ old('transmission_en', $vehicle->transmission_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="transmission_ar" class="block text-xs text-[#A79F8B] mb-1.5">Transmission (AR) *</label>
                <input id="transmission_ar" type="text" name="transmission_ar" dir="rtl" value="{{ old('transmission_ar', $vehicle->transmission_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pt-4 border-t border-[#E0B34E]/15">
            <div>
                <label for="price_idr" class="block text-xs text-[#A79F8B] mb-1.5">Price (IDR) *</label>
                <input id="price_idr" type="number" name="price_idr" min="0" value="{{ old('price_idr', $vehicle->price_idr) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="price_unit_en" class="block text-xs text-[#A79F8B] mb-1.5">Duration Unit (EN) *</label>
                <input id="price_unit_en" type="text" name="price_unit_en" value="{{ old('price_unit_en', $vehicle->price_unit_en) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="price_unit_ar" class="block text-xs text-[#A79F8B] mb-1.5">Duration Unit (AR) *</label>
                <input id="price_unit_ar" type="text" name="price_unit_ar" dir="rtl" value="{{ old('price_unit_ar', $vehicle->price_unit_ar) }}" required
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="sort_order" class="block text-xs text-[#A79F8B] mb-1.5">Sort Order</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $vehicle->sort_order ?? 0) }}"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="facilities_en_text" class="block text-xs text-[#A79F8B] mb-1.5">Facilities (EN, one per line)</label>
                <textarea id="facilities_en_text" name="facilities_en_text" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('facilities_en_text', implode("\n", $vehicle->facilities_en ?? [])) }}</textarea>
            </div>
            <div>
                <label for="facilities_ar_text" class="block text-xs text-[#A79F8B] mb-1.5">Facilities (AR, one per line)</label>
                <textarea id="facilities_ar_text" name="facilities_ar_text" dir="rtl" rows="3" class="w-full px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">{{ old('facilities_ar_text', implode("\n", $vehicle->facilities_ar ?? [])) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-[#E0B34E]/15">
            <div>
                <label for="image_file" class="block text-xs text-[#A79F8B] mb-1.5">Upload New Vehicle Photo</label>
                <input id="image_file" type="file" name="image_file" accept="image/*"
                       class="w-full text-sm text-[#A79F8B] file:me-3 file:px-4 file:py-2 file:rounded-lg file:border-0 file:bg-[#E0B34E] file:text-black file:font-semibold">
            </div>
            <div>
                <label for="image" class="block text-xs text-[#A79F8B] mb-1.5">Or Existing Image Path</label>
                <input id="image" type="text" name="image" value="{{ old('image', $vehicle->image) }}" placeholder="images/cars/toyota-alphard.jpg"
                       class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
        </div>

        <div class="pt-3">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $vehicle->is_active)) class="rounded border-[#E0B34E]/40 bg-black text-[#E0B34E]">
                <span>Active (Visible on Our Cars page)</span>
            </label>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.vehicles.index') }}" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg border border-white/20 text-sm text-[#A79F8B]">Cancel</a>
            <button type="submit" class="min-h-[44px] px-6 py-2.5 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                {{ $vehicle->exists ? 'Save Vehicle' : 'Add Vehicle' }}
            </button>
        </div>
    </form>
@endsection

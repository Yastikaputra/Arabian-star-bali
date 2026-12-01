@extends('layouts.admin')

@section('title', 'Manage Drivers Team')

@section('content')
    <div class="mb-7">
        <h1 class="font-heading text-3xl text-[#EFE9DA]">Manage Drivers Team</h1>
        <p class="text-sm text-[#A79F8B] mt-1">Replace placeholder driver profiles with verified driver photos, names, roles, and spoken languages.</p>
    </div>

    {{-- Add Driver Form --}}
    <form method="POST" action="{{ route('admin.drivers.store') }}" enctype="multipart/form-data" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6 mb-8 space-y-4">
        @csrf
        <h2 class="font-heading text-lg text-[#F3D88A]">Add Driver Profile</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label for="drv-name" class="block text-xs text-[#A79F8B] mb-1">Driver Name *</label>
                <input id="drv-name" type="text" name="name" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="drv-role-en" class="block text-xs text-[#A79F8B] mb-1">Role (EN) *</label>
                <input id="drv-role-en" type="text" name="role_en" placeholder="Private Tour Driver" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="drv-role-ar" class="block text-xs text-[#A79F8B] mb-1">Role (AR) *</label>
                <input id="drv-role-ar" type="text" name="role_ar" dir="rtl" placeholder="سائق جولات خاصة" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="drv-lang-en" class="block text-xs text-[#A79F8B] mb-1">Languages (EN) *</label>
                <input id="drv-lang-en" type="text" name="languages_en" value="English, Indonesian" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="drv-lang-ar" class="block text-xs text-[#A79F8B] mb-1">Languages (AR) *</label>
                <input id="drv-lang-ar" type="text" name="languages_ar" dir="rtl" value="الإنجليزية، الإندونيسية" required class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-black border border-[#E0B34E]/30 text-sm text-[#EFE9DA]">
            </div>
            <div>
                <label for="drv-photo" class="block text-xs text-[#A79F8B] mb-1">Portrait Photo</label>
                <input id="drv-photo" type="file" name="photo_file" accept="image/*" class="w-full text-xs text-[#A79F8B] file:me-2 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-[#E0B34E] file:text-black file:font-semibold">
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <label class="inline-flex items-center gap-2 text-xs text-[#EFE9DA]">
                <input type="checkbox" name="is_lead" value="1" class="rounded border-[#E0B34E]/40 bg-black text-[#E0B34E]">
                <span>Feature as Lead Coordinator at top</span>
            </label>
            <button type="submit" class="min-h-[42px] px-5 py-2 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                Add Driver
            </button>
        </div>
    </form>

    {{-- Existing Drivers --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($drivers as $driver)
            <div class="bg-[#0B0A08] border border-[#E0B34E]/20 rounded-xl p-5 flex flex-col gap-3">
                <div class="flex items-center gap-4">
                    @if($driver->photoUrl())
                        <img src="{{ $driver->photoUrl() }}" alt="{{ $driver->name }}" width="64" height="64" class="w-16 h-16 rounded-full object-cover border border-[#E0B34E]/40 shrink-0">
                    @else
                        <div class="w-16 h-16 rounded-full bg-black border border-[#E0B34E]/30 flex items-center justify-center text-[#E0B34E] shrink-0">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="font-medium text-[#EFE9DA] truncate">{{ $driver->name }}</p>
                        <div class="flex flex-wrap gap-1.5 mt-1">
                            @if($driver->is_lead)
                                <span class="px-2 py-0.5 rounded bg-[#E0B34E]/20 text-[11px] text-[#F3D88A]">Lead</span>
                            @endif
                            @if($driver->is_placeholder)
                                <span class="px-2 py-0.5 rounded bg-white/10 text-[11px] text-[#A79F8B]">Placeholder</span>
                            @endif
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.drivers.update', $driver) }}" enctype="multipart/form-data" class="space-y-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $driver->name }}" required class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#EFE9DA]">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="role_en" value="{{ $driver->role_en }}" required class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#A79F8B]">
                        <input type="text" name="role_ar" dir="rtl" value="{{ $driver->role_ar }}" required class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#A79F8B]">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="languages_en" value="{{ $driver->languages_en }}" required class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#A79F8B]">
                        <input type="text" name="languages_ar" dir="rtl" value="{{ $driver->languages_ar }}" required class="w-full px-2.5 py-1.5 rounded bg-black border border-[#E0B34E]/25 text-xs text-[#A79F8B]">
                    </div>
                    <input type="file" name="photo_file" accept="image/*" class="w-full text-[11px] text-[#A79F8B]">
                    <div class="flex flex-wrap gap-3 text-[11px] text-[#A79F8B]">
                        <label class="inline-flex items-center gap-1.5">
                            <input type="checkbox" name="is_lead" value="1" @checked($driver->is_lead)> Lead
                        </label>
                        <label class="inline-flex items-center gap-1.5">
                            <input type="checkbox" name="is_placeholder" value="1" @checked($driver->is_placeholder)> Placeholder
                        </label>
                        <input type="hidden" name="is_active" value="{{ $driver->is_active ? 1 : 0 }}">
                    </div>
                    <button type="submit" class="w-full py-1.5 rounded bg-[#E0B34E]/20 border border-[#E0B34E]/45 text-xs text-[#F3D88A] hover:bg-[#E0B34E] hover:text-black">Save Driver</button>
                </form>

                <div class="pt-2 border-t border-[#E0B34E]/15 flex items-center justify-between text-xs">
                    <form method="POST" action="{{ route('admin.drivers.toggle-active', $driver) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 rounded border {{ $driver->is_active ? 'border-emerald-500/40 text-emerald-300' : 'border-red-500/40 text-red-300' }}">
                            {{ $driver->is_active ? 'Active' : 'Hidden' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.drivers.destroy', $driver) }}" onsubmit="return confirm('Remove this driver?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-300 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Manage Vehicle Fleet')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
        <div>
            <h1 class="font-heading text-3xl text-[#EFE9DA]">Manage Vehicle Fleet</h1>
            <p class="text-sm text-[#A79F8B] mt-1">Manage vehicle models, passenger/luggage capacity, pricing, photos, and availability.</p>
        </div>
        <a href="{{ route('admin.vehicles.create') }}" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
            + Add Vehicle
        </a>
    </div>

    <div class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-sm">
                <thead class="bg-black/60 border-b border-[#E0B34E]/25 text-xs text-[#E0B34E]">
                    <tr>
                        <th class="px-4 py-3.5 text-start font-medium">Vehicle</th>
                        <th class="px-4 py-3.5 text-start font-medium">Category</th>
                        <th class="px-4 py-3.5 text-start font-medium">Capacity</th>
                        <th class="px-4 py-3.5 text-start font-medium">Rate (IDR)</th>
                        <th class="px-4 py-3.5 text-start font-medium">Status</th>
                        <th class="px-4 py-3.5 text-end font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E0B34E]/15">
                    @forelse($vehicles as $vehicle)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $vehicle->imageUrl() }}" alt="{{ $vehicle->name_en }}" width="64" height="48" class="w-16 h-12 rounded object-cover border border-[#E0B34E]/20 shrink-0">
                                    <div>
                                        <p class="font-medium text-[#EFE9DA]">{{ $vehicle->name_en }}</p>
                                        <p class="text-xs text-[#A79F8B]" dir="rtl">{{ $vehicle->name_ar }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-[#A79F8B]">{{ $vehicle->category_en }}</td>
                            <td class="px-4 py-3.5 text-[#EFE9DA] text-xs">{{ $vehicle->passenger_capacity_en }} · {{ $vehicle->luggage_capacity_en }}</td>
                            <td class="px-4 py-3.5 font-heading text-[#F3D88A] whitespace-nowrap">{{ $vehicle->formattedIdrPrice() }} / {{ $vehicle->price_unit_en }}</td>
                            <td class="px-4 py-3.5">
                                <form method="POST" action="{{ route('admin.vehicles.toggle-active', $vehicle) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded text-xs font-medium border {{ $vehicle->is_active ? 'border-emerald-500/40 bg-emerald-950/50 text-emerald-300' : 'border-red-500/40 bg-red-950/50 text-red-300' }}">
                                        {{ $vehicle->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5 text-end whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="inline-flex items-center px-3 py-1.5 rounded border border-[#E0B34E]/40 text-xs text-[#F3D88A] hover:bg-[#E0B34E]/15">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" class="inline" onsubmit="return confirm('Delete this vehicle?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded border border-red-500/40 text-xs text-red-300 hover:bg-red-950/50">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-[#A79F8B]">No vehicles in fleet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

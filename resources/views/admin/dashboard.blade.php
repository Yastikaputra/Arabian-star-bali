@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-heading text-3xl text-[#EFE9DA]">Dashboard Overview</h1>
            <p class="text-sm text-[#A79F8B] mt-1">Manage tour packages, fleet vehicles, airport transfer rates, gallery photos, and global settings.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.packages.create') }}" class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                + Add Package
            </a>
            <a href="{{ route('admin.vehicles.create') }}" class="min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg border border-[#E0B34E]/45 text-[#F3D88A] text-sm font-medium hover:bg-[#E0B34E]/15">
                + Add Vehicle
            </a>
        </div>
    </div>

    @if($whatsappPlaceholder)
        <div class="mb-8 rounded-xl border border-[#E0B34E]/45 bg-[#E0B34E]/10 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-heading text-lg text-[#F3D88A]">WhatsApp Number Is Currently a Placeholder</h2>
                <p class="text-sm text-[#EFE9DA]/85 mt-1">Update the global WhatsApp number, email, office address, and Google Analytics ID before publishing the site.</p>
            </div>
            <a href="{{ route('admin.settings.index') }}" class="shrink-0 min-h-[42px] inline-flex items-center px-4 py-2 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
                Update Settings
            </a>
        </div>
    @endif

    {{-- Live Database Inventory --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
        <a href="{{ route('admin.packages.index') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 hover:border-[#E0B34E]/60 transition-colors">
            <span class="text-xs text-[#A79F8B]">Tour Packages</span>
            <p class="font-heading text-3xl text-[#E0B34E] mt-1">{{ $activePackagesCount }} <span class="text-sm text-[#A79F8B]">/ {{ $totalPackagesCount }} total</span></p>
        </a>

        <a href="{{ route('admin.vehicles.index') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 hover:border-[#E0B34E]/60 transition-colors">
            <span class="text-xs text-[#A79F8B]">Active Vehicles</span>
            <p class="font-heading text-3xl text-[#E0B34E] mt-1">{{ $activeVehiclesCount }} <span class="text-sm text-[#A79F8B]">/ {{ $totalVehiclesCount }} total</span></p>
        </a>

        <a href="{{ route('admin.airport-zones.index') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 hover:border-[#E0B34E]/60 transition-colors">
            <span class="text-xs text-[#A79F8B]">Airport Transfer Zones</span>
            <p class="font-heading text-3xl text-[#E0B34E] mt-1">{{ $transferZonesCount }}</p>
        </a>

        <a href="{{ route('admin.gallery.index') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 hover:border-[#E0B34E]/60 transition-colors">
            <span class="text-xs text-[#A79F8B]">Active Gallery Photos</span>
            <p class="font-heading text-3xl text-[#E0B34E] mt-1">{{ $galleryCount }}</p>
        </a>

        <a href="{{ route('admin.reviews.index') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 hover:border-[#E0B34E]/60 transition-colors">
            <span class="text-xs text-[#A79F8B]">Published Guest Reviews</span>
            <p class="font-heading text-3xl text-[#E0B34E] mt-1">{{ $reviewsCount }}</p>
        </a>

        <a href="{{ route('admin.drivers.index') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 hover:border-[#E0B34E]/60 transition-colors">
            <span class="text-xs text-[#A79F8B]">Drivers Team Profiles</span>
            <p class="font-heading text-3xl text-[#E0B34E] mt-1">{{ $driversCount }}</p>
        </a>

        <a href="{{ route('admin.messages.index') }}" class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-5 hover:border-[#E0B34E]/60 transition-colors">
            <span class="text-xs text-[#A79F8B]">Unread Contact Inquiries</span>
            <p class="font-heading text-3xl text-[#E0B34E] mt-1">{{ $unreadMessagesCount }}</p>
        </a>
    </div>

    {{-- Recent Contact Messages --}}
    <div class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-heading text-xl text-[#EFE9DA]">Recent Contact Form Inquiries</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs text-[#E0B34E] hover:underline">View All</a>
        </div>

        @if($recentMessages->isEmpty())
            <p class="text-sm text-[#A79F8B] py-4">No contact inquiries submitted yet. Messages submitted on the Contact page will appear here.</p>
        @else
            <div class="divide-y divide-[#E0B34E]/15">
                @foreach($recentMessages as $msg)
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-medium text-[#EFE9DA]">
                                {{ $msg->subject }}
                                @if(!$msg->is_read)
                                    <span class="ms-2 px-2 py-0.5 rounded bg-[#E0B34E] text-black text-[11px] font-semibold">Unread</span>
                                @endif
                            </p>
                            <p class="text-xs text-[#A79F8B] mt-0.5">{{ $msg->name }} ({{ $msg->email }}) · {{ $msg->created_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('admin.messages.index') }}" class="text-xs text-[#F3D88A] hover:underline">Open</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

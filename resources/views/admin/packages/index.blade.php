@extends('layouts.admin')

@section('title', 'Manage Tour Packages')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
        <div>
            <h1 class="font-heading text-3xl text-[#EFE9DA]">Manage Tour Packages</h1>
            <p class="text-sm text-[#A79F8B] mt-1">Add, edit, toggle active status, update pricing, or remove packages.</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="min-h-[44px] inline-flex items-center px-5 py-2.5 rounded-lg bg-[#E0B34E] text-black text-sm font-semibold hover:bg-[#F3D88A]">
            + Add Tour Package
        </a>
    </div>

    <div class="bg-[#0B0A08] border border-[#E0B34E]/25 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-sm">
                <thead class="bg-black/60 border-b border-[#E0B34E]/25 text-xs text-[#E0B34E]">
                    <tr>
                        <th class="px-4 py-3.5 text-start font-medium">Package</th>
                        <th class="px-4 py-3.5 text-start font-medium">Category</th>
                        <th class="px-4 py-3.5 text-start font-medium">Price (IDR)</th>
                        <th class="px-4 py-3.5 text-start font-medium">Popular</th>
                        <th class="px-4 py-3.5 text-start font-medium">Status</th>
                        <th class="px-4 py-3.5 text-end font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E0B34E]/15">
                    @forelse($packages as $pkg)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $pkg->imageUrl() }}" alt="{{ $pkg->title_en }}" width="64" height="48" class="w-16 h-12 rounded object-cover border border-[#E0B34E]/20 shrink-0">
                                    <div>
                                        <p class="font-medium text-[#EFE9DA]">{{ $pkg->title_en }}</p>
                                        <p class="text-xs text-[#A79F8B]" dir="rtl">{{ $pkg->title_ar }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-[#A79F8B]">{{ $pkg->categoryLabel('en') }}</td>
                            <td class="px-4 py-3.5 font-heading text-[#F3D88A] whitespace-nowrap">{{ $pkg->formattedIdrPrice() }}</td>
                            <td class="px-4 py-3.5">
                                <form method="POST" action="{{ route('admin.packages.toggle-popular', $pkg) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded text-xs font-medium border {{ $pkg->is_popular ? 'border-[#E0B34E] bg-[#E0B34E]/20 text-[#F3D88A]' : 'border-white/15 text-[#A79F8B]' }}">
                                        {{ $pkg->is_popular ? 'Popular' : 'Standard' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5">
                                <form method="POST" action="{{ route('admin.packages.toggle-active', $pkg) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded text-xs font-medium border {{ $pkg->is_active ? 'border-emerald-500/40 bg-emerald-950/50 text-emerald-300' : 'border-red-500/40 bg-red-950/50 text-red-300' }}">
                                        {{ $pkg->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5 text-end whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.packages.edit', $pkg) }}" class="inline-flex items-center px-3 py-1.5 rounded border border-[#E0B34E]/40 text-xs text-[#F3D88A] hover:bg-[#E0B34E]/15">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.packages.destroy', $pkg) }}" class="inline" onsubmit="return confirm('Delete this package?')">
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
                            <td colspan="6" class="px-4 py-8 text-center text-[#A79F8B]">No packages found. Add your first tour package above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

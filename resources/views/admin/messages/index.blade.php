@extends('layouts.admin')

@section('title', 'Contact Inquiries')

@section('content')
    <div class="mb-7">
        <h1 class="font-heading text-3xl text-[#EFE9DA]">Contact Inquiries</h1>
        <p class="text-sm text-[#A79F8B] mt-1">Messages submitted through the bilingual Contact Us page.</p>
    </div>

    <div class="space-y-4">
        @forelse($messages as $msg)
            <div class="bg-[#0B0A08] border {{ $msg->is_read ? 'border-[#E0B34E]/15' : 'border-[#E0B34E]/50' }} rounded-xl p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div>
                        <h2 class="font-heading text-xl text-[#EFE9DA]">
                            {{ $msg->subject }}
                            @if(!$msg->is_read)
                                <span class="ms-2 px-2 py-0.5 rounded bg-[#E0B34E] text-black text-[11px] font-semibold">New</span>
                            @endif
                        </h2>
                        <p class="text-xs text-[#A79F8B] mt-1">
                            From: <strong class="text-[#EFE9DA]">{{ $msg->name }}</strong> &middot;
                            <a href="mailto:{{ $msg->email }}" class="text-[#F3D88A]">{{ $msg->email }}</a>
                            @if($msg->phone) &middot; {{ $msg->phone }} @endif
                            &middot; Locale: {{ strtoupper($msg->locale) }}
                            &middot; {{ $msg->created_at->format('Y-m-d H:i') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <form method="POST" action="{{ route('admin.messages.read', $msg) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 rounded border border-[#E0B34E]/35 text-xs text-[#F3D88A] hover:bg-[#E0B34E]/15">
                                {{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Delete this message?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded border border-red-500/35 text-xs text-red-300 hover:bg-red-950/40">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-sm text-[#EFE9DA]/90 whitespace-pre-line bg-black/60 border border-[#E0B34E]/10 rounded-lg p-4">{{ $msg->message }}</p>
            </div>
        @empty
            <div class="bg-[#0B0A08] border border-dashed border-[#E0B34E]/30 rounded-xl p-10 text-center">
                <p class="text-sm text-[#A79F8B]">No contact inquiries yet.</p>
            </div>
        @endforelse
    </div>
@endsection

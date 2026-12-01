<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') | Arabian Star Bali</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Marcellus&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-[#EFE9DA] min-h-screen flex flex-col lg:flex-row">
    {{-- Mobile Admin Header --}}
    <header class="lg:hidden sticky top-0 z-30 bg-[#0B0A08] border-b border-[#E0B34E]/25 px-4 h-16 flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="font-heading text-lg text-[#F3D88A]">Arabian Star Admin</a>
        <button id="admin-menu-open" type="button" aria-expanded="false" aria-controls="admin-sidebar"
                class="min-h-[44px] px-3 py-2 rounded-lg border border-[#E0B34E]/35 text-sm text-[#EFE9DA]">
            Menu
        </button>
    </header>

    {{-- Sidebar --}}
    <aside id="admin-sidebar" class="hidden lg:flex fixed lg:sticky top-0 inset-y-0 start-0 z-40 w-64 shrink-0 h-screen bg-[#080705] border-e border-[#E0B34E]/25 flex-col justify-between p-5 overflow-y-auto">
        <div>
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#E0B34E]/20">
                <a href="{{ route('admin.dashboard') }}">
                    <x-brand-logo />
                </a>
                <button id="admin-menu-close" type="button" aria-label="Close sidebar"
                        class="lg:hidden min-w-[40px] min-h-[40px] rounded-lg border border-[#E0B34E]/30 text-[#EFE9DA]">
                    &times;
                </button>
            </div>

            @php
                $navGroups = [
                    'Overview' => [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard'],
                    ],
                    'Catalog & Media' => [
                        ['route' => 'admin.packages.index', 'match' => 'admin.packages.*', 'label' => 'Tour Packages'],
                        ['route' => 'admin.vehicles.index', 'match' => 'admin.vehicles.*', 'label' => 'Vehicle Fleet'],
                        ['route' => 'admin.drivers.index', 'match' => 'admin.drivers.*', 'label' => 'Drivers Team'],
                        ['route' => 'admin.airport-zones.index', 'match' => 'admin.airport-zones.*', 'label' => 'Airport Transfer Rates'],
                        ['route' => 'admin.gallery.index', 'match' => 'admin.gallery.*', 'label' => 'Gallery'],
                        ['route' => 'admin.reviews.index', 'match' => 'admin.reviews.*', 'label' => 'Reviews'],
                    ],
                    'Communication & Config' => [
                        ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Contact Messages'],
                        ['route' => 'admin.settings.index', 'match' => 'admin.settings.*', 'label' => 'Website Settings'],
                    ],
                ];
            @endphp

            <nav aria-label="Admin navigation" class="space-y-6">
                @foreach($navGroups as $groupLabel => $links)
                    <div>
                        <p class="px-3 mb-2 text-[11px] uppercase tracking-[0.16em] text-[#A79F8B]">{{ $groupLabel }}</p>
                        <ul class="space-y-1">
                            @foreach($links as $link)
                                @php $isActive = request()->routeIs($link['match']); @endphp
                                <li>
                                    <a href="{{ route($link['route']) }}"
                                       class="min-h-[42px] px-3 py-2 rounded-lg text-sm font-medium flex items-center justify-between transition-colors {{ $isActive ? 'bg-[#E0B34E]/15 text-[#F3D88A] border-s-2 border-[#E0B34E]' : 'text-[#EFE9DA]/80 hover:bg-white/5 hover:text-[#EFE9DA]' }}"
                                       @if($isActive) aria-current="page" @endif>
                                        <span>{{ $link['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </div>

        <div class="pt-5 border-t border-[#E0B34E]/20 space-y-2.5 text-sm">
            <a href="{{ route('home', ['locale' => 'en']) }}" target="_blank" rel="noopener noreferrer"
               class="w-full min-h-[42px] inline-flex items-center justify-center px-3 py-2 rounded-lg border border-[#E0B34E]/35 text-[#F3D88A] hover:bg-[#E0B34E]/10">
                View Public Website
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full min-h-[42px] px-3 py-2 rounded-lg border border-white/15 text-[#A79F8B] hover:text-[#EFE9DA] hover:border-white/30">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if(session('status'))
                <div class="mb-6 rounded-lg border border-emerald-500/50 bg-emerald-950/40 px-4 py-3 text-sm text-emerald-200" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-lg border border-red-500/40 bg-red-950/40 px-4 py-3 text-sm text-red-200" role="alert">
                    <ul class="list-disc ps-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const openBtn = document.getElementById('admin-menu-open');
            const closeBtn = document.getElementById('admin-menu-close');
            const sidebar = document.getElementById('admin-sidebar');
            if (openBtn && sidebar) {
                openBtn.addEventListener('click', () => {
                    sidebar.classList.remove('hidden');
                    sidebar.classList.add('flex');
                    openBtn.setAttribute('aria-expanded', 'true');
                });
            }
            if (closeBtn && sidebar) {
                closeBtn.addEventListener('click', () => {
                    sidebar.classList.add('hidden');
                    sidebar.classList.remove('flex');
                    if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
                });
            }
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar && window.innerWidth < 1024 && !sidebar.classList.contains('hidden')) {
                    sidebar.classList.add('hidden');
                    sidebar.classList.remove('flex');
                    if (openBtn) openBtn.focus();
                }
            });
        });
    </script>
</body>
</html>

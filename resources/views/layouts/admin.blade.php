<!DOCTYPE html>
<html lang="id" class="h-full bg-[#050507] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard — AW Tour Operator')</title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #050507;
        }
        ::-webkit-scrollbar-thumb {
            background: #27272A;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #3F3F46;
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-zinc-100 bg-[#050507] min-h-screen flex flex-col md:flex-row overflow-x-hidden relative" x-data="{ mobileNav: false }">

    {{-- SUBTLE AMBIENT GLOW ON PURE BLACK --}}
    <div class="pointer-events-none fixed top-0 right-0 w-[480px] h-[480px] bg-blue-600/[0.04] rounded-full blur-[140px] -z-10"></div>
    <div class="pointer-events-none fixed bottom-0 left-64 w-[520px] h-[520px] bg-amber-500/[0.03] rounded-full blur-[160px] -z-10"></div>

    @php
        $pendingNavCount = \App\Models\CustomRequest::where('status', 'pending')->count();
    @endphp

    {{-- MOBILE TOPBAR (< md) --}}
    <div class="md:hidden bg-[#0A0A0E]/95 backdrop-blur-xl border-b border-white/10 px-4 py-3 flex items-center justify-between sticky top-0 z-40">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}"
                 alt="AW Tour"
                 class="h-8 w-auto object-contain"
                 onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
            <div class="hidden w-8 h-8 rounded-xl bg-amber-500/20 border border-amber-500/40 flex items-center justify-center text-amber-400 font-bold text-xs">
                AW
            </div>
            <div class="flex flex-col">
                <span class="font-extrabold text-sm text-white tracking-wider leading-none">AW TOUR</span>
                <span class="text-[10px] text-amber-400 font-semibold tracking-wider uppercase leading-none mt-1">Admin Panel</span>
            </div>
        </a>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}"
               class="relative p-2 rounded-xl bg-[#121218] border border-white/10 text-zinc-300 hover:text-white"
               title="Quotation Menunggu Review">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if($pendingNavCount > 0)
                    <span class="absolute -top-1 -right-1 min-w-[16px] h-4 px-1 rounded-full bg-amber-500 text-zinc-950 text-[9px] font-extrabold flex items-center justify-center">{{ $pendingNavCount }}</span>
                @endif
            </a>
            <button @click="mobileNav = true"
                    class="p-2 text-zinc-300 hover:text-white hover:bg-white/10 rounded-xl transition-colors focus:outline-none"
                    aria-label="Buka Menu Admin">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- MOBILE BACKDROP OVERLAY --}}
    <div x-show="mobileNav"
         x-cloak
         @click="mobileNav = false"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 md:hidden"></div>

    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 lg:w-72 bg-[#0A0A0E] border-r border-white/10 flex flex-col justify-between transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:min-h-screen shrink-0"
           :class="mobileNav ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

        <div class="flex-1 overflow-y-auto py-5 px-4 space-y-6">
            {{-- BRAND HEADER --}}
            <div class="flex items-center justify-between px-2 pb-4 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="AW Tour"
                         class="h-9 w-auto object-contain transition-transform group-hover:scale-105"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                    <div class="hidden w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/40 flex items-center justify-center text-amber-400 font-extrabold text-sm">
                        AW
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-base text-white tracking-wider leading-none">AW TOUR</span>
                        <span class="text-[10px] text-amber-400 font-semibold tracking-wider uppercase leading-none mt-1">Admin Control</span>
                    </div>
                </a>

                <button @click="mobileNav = false" class="md:hidden text-zinc-400 hover:text-white p-1.5 rounded-xl hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- NAVIGATION MENU --}}
            <nav class="space-y-5">
                {{-- Group 1: Operasional --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-zinc-500 mb-2">Operasional</p>

                    <a href="{{ route('admin.dashboard') }}"
                       @click="mobileNav = false"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.requests.index') }}"
                       @click="mobileNav = false"
                       class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.requests.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="truncate">Permintaan Quotation</span>
                        </span>
                        @if($pendingNavCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ request()->routeIs('admin.requests.*') ? 'bg-white text-blue-700' : 'bg-amber-500/20 text-amber-300 border border-amber-500/30' }}">
                                {{ $pendingNavCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.calendar.index') }}"
                       @click="mobileNav = false"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.calendar.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Kelola Tanggal Terpesan</span>
                    </a>
                </div>

                {{-- Group 2: Katalog & Konten --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-zinc-500 mb-2">Katalog &amp; Konten</p>

                    <a href="{{ route('admin.transports.index') }}"
                       @click="mobileNav = false"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.transports.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17a2 2 0 100-4 2 2 0 000 4zm8 0a2 2 0 100-4 2 2 0 000 4zm-8-4h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2h-1"/>
                        </svg>
                        <span>Kelola Armada</span>
                    </a>

                    <a href="{{ route('admin.destinations.index') }}"
                       @click="mobileNav = false"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.destinations.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Kelola Destinasi</span>
                    </a>

                    <a href="{{ route('admin.open-trips.index') }}"
                       @click="mobileNav = false"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.open-trips.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Jadwal Open Trip</span>
                    </a>

                    <a href="{{ route('admin.gallery.index') }}"
                       @click="mobileNav = false"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.gallery.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Dokumentasi &amp; Galeri</span>
                    </a>

                    <a href="{{ route('admin.site-settings.edit') }}"
                       @click="mobileNav = false"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.site-settings.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25 ring-1 ring-blue-400/40' : 'text-zinc-300 hover:text-white hover:bg-white/[0.06]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V7l9-4 9 4v12a2 2 0 01-2 2zM9 21v-8h6v8"/>
                        </svg>
                        <span>Profil &amp; Kontak Website</span>
                    </a>
                </div>

                {{-- Website Publik Link --}}
                <div class="pt-3 border-t border-white/10">
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium text-zinc-300 hover:bg-white/[0.06] hover:text-white transition-all">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>Lihat Website</span>
                        </span>
                        <span class="text-[10px] bg-emerald-500/15 text-emerald-300 px-2 py-0.5 rounded-full font-bold border border-emerald-500/30">Live ↗</span>
                    </a>
                </div>
            </nav>
        </div>

        {{-- USER ADMIN PROFILE & LOGOUT FOOTER --}}
        <div class="p-4 border-t border-white/10">
            <div class="bg-[#121218] rounded-2xl p-3.5 border border-white/10 space-y-3 shadow-lg">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-md shadow-blue-600/30 shrink-0 ring-2 ring-blue-500/30">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin AW Tour' }}</span>
                        <span class="text-[11px] text-zinc-400 truncate">{{ Auth::user()->email ?? 'admin@awtour.com' }}</span>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST" class="pt-2 border-t border-white/10">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-between px-2 py-1.5 rounded-lg text-zinc-300 hover:text-rose-300 hover:bg-rose-500/10 text-xs font-medium transition-colors">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </span>
                        <span class="text-[10px] text-zinc-500">Keluar</span>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    {{-- MAIN CONTENT AREA --}}
    <main class="flex-1 min-w-0 bg-[#050507] overflow-y-auto flex flex-col justify-between">

        <div>
            {{-- TOP APPBAR HEADER --}}
            <header class="bg-[#0A0A0E]/90 backdrop-blur-xl border-b border-white/10 px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-md bg-white/[0.06] border border-white/10 text-[10px] font-semibold uppercase tracking-wider text-zinc-400">
                        Admin
                    </span>
                    <span class="hidden sm:inline text-zinc-600">/</span>
                    <h2 class="text-sm sm:text-base font-bold text-white truncate">
                        @yield('page_title', 'Dashboard')
                    </h2>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-3">
                    {{-- Functional Global Search Form --}}
                    <form action="{{ route('admin.requests.index') }}" method="GET" class="relative flex-1 sm:flex-initial">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request()->routeIs('admin.requests.*') ? request('search') : '' }}"
                               placeholder="Cari no tiket, klien, atau instansi..."
                               class="w-full sm:w-64 md:w-72 pl-10 pr-4 py-2 bg-[#121218] border border-white/10 rounded-xl text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                    </form>

                    {{-- Pending Requests Shortcut --}}
                    <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}"
                       class="hidden md:inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-[#121218] border border-white/10 text-xs font-medium text-zinc-200 hover:text-white hover:border-white/20 transition-colors shrink-0"
                       title="Lihat Quotation Menunggu Review">
                        <span class="w-2 h-2 rounded-full {{ $pendingNavCount > 0 ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                        <span>{{ $pendingNavCount }} Menunggu</span>
                    </a>

                    <div class="hidden sm:flex w-8 h-8 rounded-full bg-blue-600 text-white font-bold items-center justify-center text-xs shadow-md shadow-blue-600/25 ring-2 ring-blue-500/30 shrink-0"
                         title="{{ Auth::user()->name ?? 'Admin AW Tour' }}">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </header>

            {{-- FLASH ALERTS --}}
            <div class="px-4 sm:px-6 lg:px-8 pt-5 max-w-7xl mx-auto">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="p-4 mb-2 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-200 text-xs flex items-center justify-between shadow-xl">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-emerald-500/25 text-emerald-300 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-emerald-300 hover:text-white p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="p-4 mb-2 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-xs flex items-center justify-between shadow-xl">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-rose-500/25 text-rose-300 font-bold flex items-center justify-center shrink-0">!</span>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-rose-300 hover:text-white p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="p-4 mb-2 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-xs space-y-1.5 shadow-xl">
                        <div class="flex items-center justify-between font-bold">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>Terjadi kesalahan pada input data:</span>
                            </span>
                            <button @click="show = false" class="text-rose-300 hover:text-white p-1 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <ul class="list-disc pl-6 space-y-0.5 text-rose-200">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- PAGE CONTENT --}}
            <div class="px-4 sm:px-6 lg:px-8 py-5 max-w-7xl mx-auto space-y-6">
                @yield('content')
            </div>
        </div>

        {{-- ADMIN FOOTER --}}
        <footer class="mt-8 border-t border-white/10 px-6 py-4 text-center text-xs text-zinc-500">
            &copy; {{ date('Y') }} AW Tour Operator Surabaya — Admin Control Panel.
        </footer>

    </main>

    @stack('scripts')
</body>
</html>

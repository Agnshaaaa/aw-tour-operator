<!DOCTYPE html>
<html lang="id" class="h-full bg-[#080B14] text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard — AW Tour Operator')</title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        /* Custom scrollbar for futuristic look */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #080B14;
        }
        ::-webkit-scrollbar-thumb {
            background: #1E293B;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-slate-100 bg-[#080B14] min-h-screen flex flex-col md:flex-row overflow-x-hidden relative" x-data="{ mobileNav: false }">

    {{-- AMBIENT FUTURISTIC BACKGROUND GLOWS --}}
    <div class="pointer-events-none fixed top-0 right-0 w-[500px] h-[500px] bg-blue-600/[0.07] rounded-full blur-[140px] -z-10"></div>
    <div class="pointer-events-none fixed bottom-0 left-64 w-[600px] h-[600px] bg-indigo-600/[0.05] rounded-full blur-[160px] -z-10"></div>

    {{-- MOBILE TOPBAR (Visible only on < md) --}}
    <div class="md:hidden bg-[#0B0F19]/95 backdrop-blur-xl border-b border-white/[0.06] px-4 py-3 flex items-center justify-between sticky top-0 z-40">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" 
                 alt="AW Tour" 
                 class="h-8 w-auto object-contain"
                 onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
            <div class="hidden w-8 h-8 rounded-xl bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-blue-400 font-bold text-xs">
                AW
            </div>
            <div class="flex flex-col">
                <span class="font-extrabold text-sm text-white tracking-wider leading-none">AW TOUR</span>
                <span class="text-[9px] text-blue-400 font-semibold tracking-wider uppercase leading-none mt-1">Tour & Travel</span>
            </div>
        </a>

        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-blue-500/20">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
            <button @click="mobileNav = true" 
                    class="p-2 text-slate-400 hover:text-white hover:bg-white/[0.05] rounded-xl transition-colors focus:outline-none"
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
         class="fixed inset-0 bg-[#080B14]/80 backdrop-blur-md z-50 md:hidden"></div>

    {{-- SIDEBAR CONTAINER (Off-canvas drawer on mobile, static on desktop) --}}
    <aside class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 lg:w-72 bg-[#0B0F19]/95 backdrop-blur-2xl border-r border-white/[0.06] flex flex-col justify-between transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:min-h-screen shrink-0"
           :class="mobileNav ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
        
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-6">
            {{-- BRAND HEADER --}}
            <div class="flex items-center justify-between px-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" 
                         alt="AW Tour" 
                         class="h-9 w-auto object-contain transition-transform group-hover:scale-105"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                    <div class="hidden w-9 h-9 rounded-2xl bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-blue-400 font-extrabold text-sm">
                        AW
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-base text-white tracking-wider leading-none">AW TOUR</span>
                        <span class="text-[10px] text-blue-400 font-semibold tracking-wider uppercase leading-none mt-1">Tour & Travel</span>
                    </div>
                </a>

                {{-- Close Button on Mobile Drawer --}}
                <button @click="mobileNav = false" class="md:hidden text-slate-400 hover:text-white p-1.5 rounded-xl hover:bg-white/[0.05]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- NAVIGATION MENU --}}
            <nav class="space-y-1.5">
                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}" 
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Permintaan Quotation --}}
                <a href="{{ route('admin.requests.index') }}" 
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.requests.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Permintaan Quotation</span>
                </a>

                {{-- Kelola Tanggal Terpesan --}}
                <a href="{{ route('admin.calendar.index') }}" 
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.calendar.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Kelola Tanggal Terpesan</span>
                </a>

                {{-- Kelola Armada --}}
                <a href="{{ route('admin.transports.index') }}" 
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.transports.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17a2 2 0 100-4 2 2 0 000 4zm8 0a2 2 0 100-4 2 2 0 000 4zm-8-4h8m-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2h-1"/>
                    </svg>
                    <span>Kelola Armada</span>
                </a>

                {{-- Kelola Destinasi --}}
                <a href="{{ route('admin.destinations.index') }}" 
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.destinations.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Kelola Destinasi</span>
                </a>

                {{-- Jadwal Open Trip --}}
                <a href="{{ route('admin.open-trips.index') }}" 
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.open-trips.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Jadwal Open Trip</span>
                </a>

                {{-- Dokumentasi & Galeri --}}
                <a href="{{ route('admin.gallery.index') }}" 
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.gallery.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Dokumentasi &amp; Galeri</span>
                </a>

                {{-- Profil & Kontak Website --}}
                <a href="{{ route('admin.site-settings.edit') }}"
                   @click="mobileNav = false"
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.site-settings.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V7l9-4 9 4v12a2 2 0 01-2 2zM9 21v-8h6v8"/>
                    </svg>
                    <span>Profil &amp; Kontak Website</span>
                </a>

                <div class="pt-3 border-t border-white/[0.06] my-2"></div>

                {{-- Website Publik External Link --}}
                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center justify-between px-4 py-2.5 rounded-2xl text-xs font-medium text-slate-400 hover:bg-white/[0.04] hover:text-white transition-all">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Lihat Website</span>
                    </span>
                    <span class="text-[10px] bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded-full font-bold border border-blue-500/20">Live ↗</span>
                </a>
            </nav>
        </div>

        {{-- USER ADMIN PROFILE & LOGOUT FOOTER (Matching reference bottom card) --}}
        <div class="p-4 border-t border-white/[0.06]">
            <div class="bg-[#101726]/80 rounded-2xl p-3 border border-white/[0.06] space-y-2.5 shadow-lg">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-md shadow-blue-500/30 shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin AW Tour' }}</span>
                        <span class="text-[10px] text-slate-400 truncate">{{ Auth::user()->email ?? 'admin@awtour.com' }}</span>
                    </div>
                </div>

                {{-- Logout Button Form --}}
                <form action="{{ route('admin.logout') }}" method="POST" class="pt-1.5 border-t border-white/[0.06]">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center gap-2 text-slate-400 hover:text-rose-400 text-xs font-medium transition-colors py-0.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    {{-- MAIN CONTENT AREA --}}
    <main class="flex-1 min-w-0 bg-[#080B14] overflow-y-auto flex flex-col justify-between">
        
        <div>
            {{-- TOP APPBAR HEADER (Matching reference topbar) --}}
            <header class="bg-[#0B0F19]/80 backdrop-blur-xl border-b border-white/[0.06] px-6 py-3.5 flex items-center justify-between sticky top-0 z-30">
                {{-- Global Search Bar in pill shape --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           placeholder="Cari pesanan, destinasi, atau nama klien..." 
                           class="w-72 sm:w-80 md:w-96 pl-10 pr-4 py-2 bg-[#101726]/90 border border-white/[0.06] rounded-full text-xs text-white placeholder-slate-500 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/40 shadow-inner transition-all">
                </div>

                {{-- Right Profile & Notifications --}}
                <div class="flex items-center gap-3">
                    <button type="button" 
                            class="relative p-2 rounded-full bg-[#101726] border border-white/[0.06] text-slate-400 hover:text-white transition-colors" 
                            title="Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-[#0B0F19]"></span>
                    </button>

                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-md shadow-blue-500/25 ring-2 ring-blue-500/30">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </header>

            {{-- FLASH ALERTS --}}
            <div class="p-4 sm:p-6 pb-0 max-w-7xl mx-auto">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition 
                         class="p-4 mb-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs flex items-center justify-between shadow-xl">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-emerald-400 hover:text-white p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition 
                         class="p-4 mb-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs flex items-center justify-between shadow-xl">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-rose-500/20 text-rose-300 font-bold flex items-center justify-center shrink-0">!</span>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-rose-400 hover:text-white p-1 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show" x-transition 
                         class="p-4 mb-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs space-y-1.5 shadow-xl">
                        <div class="flex items-center justify-between font-bold">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>Terjadi kesalahan pada input data:</span>
                            </span>
                            <button @click="show = false" class="text-rose-400 hover:text-white p-1 rounded-lg">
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
            <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto space-y-6">
                @yield('content')
            </div>
        </div>

        {{-- ADMIN FOOTER --}}
        <footer class="mt-8 border-t border-white/[0.06] px-6 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} AW Tour Operator Surabaya. Futuristic Executive Admin Panel.
        </footer>

    </main>

    @stack('scripts')
</body>
</html>

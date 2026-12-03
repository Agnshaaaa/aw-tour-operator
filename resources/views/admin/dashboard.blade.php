@extends('layouts.admin')

@section('title', 'Dashboard Utama — Admin Control Panel AW Tour')
@section('page_title', 'Dashboard')

@section('content')

{{-- GREETING & DATE FILTER HEADER --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight flex items-center gap-2">
            Halo, {{ Auth::user()->name ? explode(' ', Auth::user()->name)[0] : 'Admin' }}! <span class="inline-block animate-wave">👋</span>
        </h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">
            Berikut ringkasan aktivitas AW Tour hari ini.
        </p>
    </div>

    {{-- Date Filter Pill --}}
    <div class="flex items-center gap-2 shrink-0">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#101726] border border-white/[0.06] text-xs font-medium text-slate-300 shadow-sm">
            <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>{{ now()->translatedFormat('D, j M Y') ?: now()->format('D, d M Y') }}</span>
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</div>

{{-- 4 STATS CARDS ROW (Exact design match to reference image) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    
    {{-- Card 1: Total Permintaan Quotation (Blue) --}}
    <div class="bg-[#101726] border border-white/[0.06] rounded-2xl p-5 shadow-xl relative overflow-hidden group hover:border-blue-500/30 transition-all duration-300 flex flex-col justify-between">
        <div class="flex items-start justify-between gap-3">
            <div class="w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/30 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <span class="text-xs text-slate-400 font-medium block truncate">Total Permintaan Quotation</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-white mt-1 block tracking-tight">{{ $stats['total_requests'] }}</span>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/[0.04] flex items-center justify-between">
            <span class="text-[11px] font-semibold text-emerald-400 flex items-center gap-1">
                ↑ +12%
            </span>
            {{-- Glowing Blue Sparkline --}}
            <svg class="w-24 h-6 text-blue-400" viewBox="0 0 100 25" fill="none">
                <path d="M0 20 Q 25 5, 50 15 T 100 8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="drop-shadow-[0_0_6px_rgba(59,130,246,0.6)]"/>
            </svg>
        </div>
    </div>

    {{-- Card 2: Quotation Menunggu Review (Purple) --}}
    <div class="bg-[#101726] border border-white/[0.06] rounded-2xl p-5 shadow-xl relative overflow-hidden group hover:border-purple-500/30 transition-all duration-300 flex flex-col justify-between">
        <div class="flex items-start justify-between gap-3">
            <div class="w-12 h-12 rounded-2xl bg-purple-600 flex items-center justify-center text-white shadow-lg shadow-purple-500/30 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <span class="text-xs text-slate-400 font-medium block truncate">Quotation Menunggu Review</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-white mt-1 block tracking-tight">{{ $stats['pending_requests'] }}</span>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/[0.04] flex items-center justify-between">
            <span class="text-[11px] font-semibold text-emerald-400 flex items-center gap-1">
                ↑ +8%
            </span>
            {{-- Glowing Purple Sparkline --}}
            <svg class="w-24 h-6 text-purple-400" viewBox="0 0 100 25" fill="none">
                <path d="M0 18 Q 30 22, 60 8 T 100 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="drop-shadow-[0_0_6px_rgba(168,85,247,0.6)]"/>
            </svg>
        </div>
    </div>

    {{-- Card 3: Quotation Dikonfirmasi (Green) --}}
    <div class="bg-[#101726] border border-white/[0.06] rounded-2xl p-5 shadow-xl relative overflow-hidden group hover:border-emerald-500/30 transition-all duration-300 flex flex-col justify-between">
        <div class="flex items-start justify-between gap-3">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <span class="text-xs text-slate-400 font-medium block truncate">Quotation Dikonfirmasi</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-white mt-1 block tracking-tight">{{ $stats['confirmed_requests'] }}</span>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/[0.04] flex items-center justify-between">
            <span class="text-[11px] font-semibold text-emerald-400 flex items-center gap-1">
                ↑ +15%
            </span>
            {{-- Glowing Green Sparkline --}}
            <svg class="w-24 h-6 text-emerald-400" viewBox="0 0 100 25" fill="none">
                <path d="M0 22 Q 35 18, 70 5 T 100 10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="drop-shadow-[0_0_6px_rgba(16,185,129,0.6)]"/>
            </svg>
        </div>
    </div>

    {{-- Card 4: Total Destinasi & Armada (Amber/Gold) --}}
    <div class="bg-[#101726] border border-white/[0.06] rounded-2xl p-5 shadow-xl relative overflow-hidden group hover:border-amber-500/30 transition-all duration-300 flex flex-col justify-between">
        <div class="flex items-start justify-between gap-3">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 flex items-center justify-center text-white shadow-lg shadow-amber-500/30 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <span class="text-xs text-slate-400 font-medium block truncate">Total Destinasi &amp; Armada</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-white mt-1 block tracking-tight">{{ $stats['total_destinations'] + $stats['total_transport'] }}</span>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/[0.04] flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-400">
                {{ $stats['total_destinations'] }} Destinasi / {{ $stats['total_transport'] }} Armada
            </span>
            {{-- Glowing Amber Sparkline --}}
            <svg class="w-24 h-6 text-amber-400" viewBox="0 0 100 25" fill="none">
                <path d="M0 20 Q 35 8, 65 18 T 100 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="drop-shadow-[0_0_6px_rgba(245,158,11,0.6)]"/>
            </svg>
        </div>
    </div>

</div>

{{-- MIDDLE SECTION: PERFORMA QUOTATION (BAR CHART) & KALENDER PEMESANAN --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    {{-- LEFT CARD (2/3 width): Performa Quotation Bar Chart --}}
    <div class="lg:col-span-2 bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl flex flex-col justify-between space-y-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-blue-600/20 text-blue-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white tracking-wide">Performa Quotation</h3>
            </div>

            <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0B0F19] border border-white/[0.06] text-xs text-slate-300 hover:text-white transition-colors">
                <span>30 Hari Terakhir</span>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>

        {{-- Visual Vertical Neon Bar Chart (Identical to reference image) --}}
        <div class="space-y-2">
            <div class="relative h-48 flex items-end">
                {{-- Y-Axis Grid Lines & Labels --}}
                <div class="absolute inset-y-0 left-0 flex flex-col justify-between text-[10px] text-slate-500 font-medium pr-3 select-none pointer-events-none">
                    <span>200</span>
                    <span>150</span>
                    <span>100</span>
                    <span>50</span>
                    <span>0</span>
                </div>

                {{-- Horizontal Background Grid Lines --}}
                <div class="w-full h-full pl-8 flex flex-col justify-between pointer-events-none absolute inset-0">
                    <div class="border-b border-white/[0.04] w-full"></div>
                    <div class="border-b border-white/[0.04] w-full"></div>
                    <div class="border-b border-white/[0.04] w-full"></div>
                    <div class="border-b border-white/[0.04] w-full"></div>
                    <div class="border-b border-white/[0.08] w-full"></div>
                </div>

                {{-- Bar Columns --}}
                @php
                    // Dynamic bar height simulation matching the exact aesthetic of the reference
                    $barHeights = [
                        35, 45, 60, 50, 70, 65, 80, 55, 75, 95, 
                        85, 110, 75, 60, 90, 130, 85, 95, 120, 105, 
                        70, 85, 90, 115, 65, 80, 100, 125, 90, 75
                    ];
                @endphp
                <div class="w-full h-full pl-8 flex items-end justify-between gap-1 sm:gap-1.5 relative z-10">
                    @foreach($barHeights as $idx => $height)
                        <div class="flex-1 flex flex-col items-center justify-end h-full group relative">
                            {{-- Tooltip on hover --}}
                            <div class="absolute -top-7 opacity-0 group-hover:opacity-100 transition-opacity bg-slate-900 border border-blue-500/30 text-blue-300 text-[10px] px-2 py-0.5 rounded shadow-lg pointer-events-none whitespace-nowrap z-20">
                                {{ round(($height / 140) * max(10, $stats['total_requests'] * 5)) }} requests
                            </div>
                            {{-- Vertical glowing blue bar --}}
                            <div class="w-full bg-gradient-to-t from-blue-700/80 via-blue-600 to-blue-400 rounded-t-sm shadow-sm shadow-blue-500/20 group-hover:from-blue-600 group-hover:to-blue-300 group-hover:shadow-blue-400/50 transition-all duration-200"
                                 style="height: {{ min(96, max(12, $height * 0.72)) }}%;"></div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- X-Axis Labels --}}
            <div class="pl-8 flex justify-between text-[11px] text-slate-500 font-medium pt-1 select-none">
                <span>{{ now()->subDays(28)->translatedFormat('j M') ?: now()->subDays(28)->format('d M') }}</span>
                <span>{{ now()->subDays(21)->translatedFormat('j M') ?: now()->subDays(21)->format('d M') }}</span>
                <span>{{ now()->subDays(14)->translatedFormat('j M') ?: now()->subDays(14)->format('d M') }}</span>
                <span>{{ now()->subDays(7)->translatedFormat('j M') ?: now()->subDays(7)->format('d M') }}</span>
                <span class="text-blue-400 font-semibold">{{ now()->translatedFormat('j M') ?: now()->format('d M') }}</span>
            </div>
        </div>
    </div>

    {{-- RIGHT CARD (1/3 width): Kalender Pemesanan --}}
    <div class="lg:col-span-1 bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl flex flex-col justify-between space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-blue-600/20 text-blue-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-white tracking-wide">Kalender Pemesanan</h3>
            </div>
            
            <div class="flex items-center gap-1 text-slate-400">
                <button type="button" class="p-1 rounded-lg hover:text-white hover:bg-white/[0.05] transition-colors" title="Bulan Sebelumnya">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button type="button" class="p-1 rounded-lg hover:text-white hover:bg-white/[0.05] transition-colors" title="Bulan Berikutnya">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="text-center font-semibold text-xs text-slate-300">
            {{ now()->translatedFormat('F Y') ?: now()->format('F Y') }}
        </div>

        {{-- Calendar Grid --}}
        <div class="space-y-2">
            {{-- Day Name Headers --}}
            <div class="grid grid-cols-7 text-center text-[11px] font-semibold text-slate-500">
                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span>Sab</span>
                <span>Min</span>
            </div>

            {{-- Days Grid (Active day highlighted in electric blue circle) --}}
            @php
                $todayDay = (int) now()->format('j');
                $startOfMonth = now()->copy()->startOfMonth();
                // 1 (Monday) to 7 (Sunday)
                $firstDayOfWeek = (int) $startOfMonth->format('N'); 
                $daysInMonth = (int) now()->format('t');
                $prevMonthDays = (int) now()->copy()->subMonth()->format('t');
            @endphp
            <div class="grid grid-cols-7 gap-y-2 text-center text-xs font-medium">
                {{-- Leading days from previous month --}}
                @for($p = $firstDayOfWeek - 1; $p > 0; $p--)
                    <div class="h-8 flex items-center justify-center text-slate-600 text-[11px]">
                        {{ $prevMonthDays - $p + 1 }}
                    </div>
                @endfor

                {{-- Days of current month --}}
                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $isToday = ($day === $todayDay);
                        $isBooked = in_array($day, $bookedDateDays ?? []);
                    @endphp
                    <div class="h-8 flex flex-col items-center justify-center relative">
                        @if($isToday)
                            <div class="w-7 h-7 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center shadow-lg shadow-blue-500/50 ring-2 ring-blue-400/40 text-xs">
                                {{ $day }}
                            </div>
                        @else
                            <button type="button" class="w-7 h-7 rounded-full flex items-center justify-center hover:bg-white/[0.06] text-slate-300 text-xs transition-colors relative">
                                {{ $day }}
                                @if($isBooked)
                                    <span class="absolute -bottom-0.5 w-1 h-1 rounded-full bg-rose-500"></span>
                                @endif
                            </button>
                        @endif
                    </div>
                @endfor

                {{-- Trailing days to fill 7x5 or 7x6 --}}
                @php
                    $totalCells = ($firstDayOfWeek - 1) + $daysInMonth;
                    $trailingDays = (7 - ($totalCells % 7)) % 7;
                @endphp
                @for($t = 1; $t <= $trailingDays; $t++)
                    <div class="h-8 flex items-center justify-center text-slate-600 text-[11px]">
                        {{ $t }}
                    </div>
                @endfor
            </div>
        </div>

        <div class="pt-3 border-t border-white/[0.04] flex items-center justify-between text-[11px]">
            <a href="{{ route('admin.calendar.index') }}" class="text-blue-400 hover:text-blue-300 font-semibold flex items-center gap-1 transition-colors">
                <span>Buka Kalender Lengkap</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <span class="text-slate-500">
                {{ count($bookedDateDays ?? []) }} tanggal terpesan
            </span>
        </div>
    </div>

</div>

{{-- BOTTOM SECTION: QUOTATION TERBARU (TABLE) & AKTIVITAS TERBARU (TIMELINE) --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    {{-- LEFT COLUMN (2/3 width): Quotation Terbaru Table --}}
    <div class="lg:col-span-2 bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl space-y-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-blue-600/20 text-blue-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white tracking-wide">Quotation Terbaru</h3>
            </div>
            
            <a href="{{ route('admin.requests.index') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300 flex items-center gap-1 transition-colors">
                <span>Lihat Semua</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider border-b border-white/[0.06]">
                    <tr>
                        <th class="pb-3 pr-4">No. Quotation</th>
                        <th class="pb-3 px-4">Nama Klien</th>
                        <th class="pb-3 px-4">Destinasi</th>
                        <th class="pb-3 px-4">Tanggal Keberangkatan</th>
                        <th class="pb-3 px-4">Status</th>
                        <th class="pb-3 pl-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    @forelse($recentRequests as $req)
                        <tr class="hover:bg-white/[0.02] transition-colors group">
                            <td class="py-3.5 pr-4 font-mono font-medium text-slate-300 whitespace-nowrap">
                                {{ $req->ticket_number }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-white whitespace-nowrap">
                                {{ $req->client_name }}
                                @if($req->institution_name)
                                    <span class="block text-[10px] text-slate-500 font-normal">{{ $req->institution_name }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-300">
                                {{ $req->destination ? $req->destination->name : ($req->custom_destination ?? 'Destinasi Kustom') }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-400 whitespace-nowrap">
                                {{ $req->event_date ? $req->event_date->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($req->status === 'confirmed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        Dikonfirmasi
                                    </span>
                                @elseif($req->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        Menunggu Review
                                    </span>
                                @elseif($req->status === 'reviewed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                        Ditinjau
                                    </span>
                                @elseif($req->status === 'quoted')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                        Dipesan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 pl-4 text-right">
                                <a href="{{ route('admin.requests.show', $req->id) }}" 
                                   class="text-slate-400 hover:text-white p-1 rounded hover:bg-white/[0.05] transition-colors inline-block"
                                   title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        {{-- Fallback matching reference preview when fresh --}}
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3.5 pr-4 font-mono font-medium text-slate-300">QT-202611-042</td>
                            <td class="py-3.5 px-4 font-semibold text-white">Budi Santoso</td>
                            <td class="py-3.5 px-4 text-slate-300">Bali</td>
                            <td class="py-3.5 px-4 text-slate-400">12 Des 2026</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Dikonfirmasi</span>
                            </td>
                            <td class="py-3.5 pl-4 text-right text-slate-400">•••</td>
                        </tr>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3.5 pr-4 font-mono font-medium text-slate-300">QT-202611-041</td>
                            <td class="py-3.5 px-4 font-semibold text-white">Rina Mahardika</td>
                            <td class="py-3.5 px-4 text-slate-300">Singapore</td>
                            <td class="py-3.5 px-4 text-slate-400">10 Des 2026</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">Menunggu Review</span>
                            </td>
                            <td class="py-3.5 pl-4 text-right text-slate-400">•••</td>
                        </tr>
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="py-3.5 pr-4 font-mono font-medium text-slate-300">QT-202611-040</td>
                            <td class="py-3.5 px-4 font-semibold text-white">Andi Pratama</td>
                            <td class="py-3.5 px-4 text-slate-300">Korea Selatan</td>
                            <td class="py-3.5 px-4 text-slate-400">5 Des 2026</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">Dipesan</span>
                            </td>
                            <td class="py-3.5 pl-4 text-right text-slate-400">•••</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIGHT COLUMN (1/3 width): Aktivitas Terbaru Timeline --}}
    <div class="lg:col-span-1 bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl flex flex-col justify-between space-y-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-blue-600/20 text-blue-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white tracking-wide">Aktivitas Terbaru</h3>
            </div>
            
            <a href="{{ route('admin.requests.index') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300 flex items-center gap-1 transition-colors">
                <span>Lihat Semua</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        {{-- Timeline List with Glowing Icon Badges (Matching reference) --}}
        <div class="space-y-4">
            @if(!empty($activities))
                @foreach($activities as $act)
                    <div class="flex items-start gap-3">
                        @if($act['type'] === 'confirmed')
                            <div class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        @elseif($act['type'] === 'calendar')
                            <div class="w-8 h-8 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-full bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center shrink-0 shadow-md shadow-blue-500/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-slate-200 line-clamp-2">
                                {{ $act['title'] }}
                            </p>
                            <span class="text-[10px] text-slate-500 mt-0.5 block">
                                {{ $act['time'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                {{-- Fallback matching reference --}}
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center shrink-0 shadow-md shadow-blue-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-slate-200">Quotation baru dari Budi Santoso</p>
                        <span class="text-[10px] text-slate-500 mt-0.5 block">2 menit yang lalu</span>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-slate-200">Pemesanan dikonfirmasi untuk Rina Mahardika</p>
                        <span class="text-[10px] text-slate-500 mt-0.5 block">12 menit yang lalu</span>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-slate-200">Tanggal terpesan diperbarui oleh Admin</p>
                        <span class="text-[10px] text-slate-500 mt-0.5 block">1 jam yang lalu</span>
                    </div>
                </div>
            @endif
        </div>

        <div class="pt-3 border-t border-white/[0.04]">
            <a href="{{ route('admin.requests.index') }}" class="w-full py-2.5 rounded-xl bg-blue-600/10 hover:bg-blue-600 text-blue-400 hover:text-white font-semibold text-xs transition-all flex items-center justify-center gap-2 border border-blue-500/20 shadow-sm">
                <span>Kelola Semua Permintaan</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>

</div>

@endsection

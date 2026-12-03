@extends('layouts.admin')

@section('title', 'Dashboard Utama — Admin Control Panel AW Tour')
@section('page_title', 'Dashboard')

@section('content')

{{-- GREETING & QUICK ACTIONS --}}
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-[#121218] border border-white/10 rounded-2xl p-5 sm:p-6 shadow-xl">
    <div>
        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/25 text-amber-300 text-[11px] font-semibold mb-2">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
            <span>Ringkasan Operasional AW Tour</span>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
            Halo, {{ Auth::user()->name ? explode(' ', Auth::user()->name)[0] : 'Admin' }}!
        </h1>
        <p class="text-xs sm:text-sm text-zinc-400 mt-1">
            Pantau permintaan quotation, jadwal terpesan, dan katalog website dari satu panel.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#0A0A0E] border border-white/10 text-xs font-medium text-zinc-300">
            <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>{{ now()->translatedFormat('D, d M Y') ?: now()->format('D, d M Y') }}</span>
        </div>

        <a href="{{ route('admin.calendar.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0A0A0E] hover:bg-white/[0.06] border border-white/10 text-xs font-semibold text-zinc-200 hover:text-white transition-colors">
            <span>Kalender</span>
        </a>

        <a href="{{ route('admin.requests.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white shadow-lg shadow-blue-600/25 transition-all">
            <span>Kelola Quotation</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>
</div>

{{-- 4 STATS CARDS ROW --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

    {{-- Card 1: Total Permintaan Quotation --}}
    <div class="bg-[#121218] border border-white/10 hover:border-blue-500/40 rounded-2xl p-5 shadow-xl transition-all flex flex-col justify-between">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <span class="text-xs text-zinc-400 font-medium block">Total Permintaan</span>
                <span class="text-3xl font-extrabold text-white mt-1.5 block tabular-nums tracking-tight">{{ $stats['total_requests'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-600/20 border border-blue-500/30 flex items-center justify-center text-blue-400 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
            <span class="text-zinc-400">Semua quotation masuk</span>
            <a href="{{ route('admin.requests.index') }}" class="text-blue-400 hover:text-blue-300 font-semibold">Lihat →</a>
        </div>
    </div>

    {{-- Card 2: Menunggu Review --}}
    <div class="bg-[#121218] border border-white/10 hover:border-amber-500/40 rounded-2xl p-5 shadow-xl transition-all flex flex-col justify-between">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <span class="text-xs text-zinc-400 font-medium block">Menunggu Review</span>
                <span class="text-3xl font-extrabold text-white mt-1.5 block tabular-nums tracking-tight">{{ $stats['pending_requests'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
            <span class="text-zinc-400">Perlu tindak lanjut</span>
            <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}" class="text-amber-400 hover:text-amber-300 font-semibold">Tinjau →</a>
        </div>
    </div>

    {{-- Card 3: Dikonfirmasi --}}
    <div class="bg-[#121218] border border-white/10 hover:border-emerald-500/40 rounded-2xl p-5 shadow-xl transition-all flex flex-col justify-between">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <span class="text-xs text-zinc-400 font-medium block">Quotation Dikonfirmasi</span>
                <span class="text-3xl font-extrabold text-white mt-1.5 block tabular-nums tracking-tight">{{ $stats['confirmed_requests'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
            <span class="text-zinc-400">Sudah konfirmasi / DP</span>
            <a href="{{ route('admin.requests.index', ['status' => 'confirmed']) }}" class="text-emerald-400 hover:text-emerald-300 font-semibold">Detail →</a>
        </div>
    </div>

    {{-- Card 4: Katalog Destinasi & Armada --}}
    <div class="bg-[#121218] border border-white/10 hover:border-violet-500/40 rounded-2xl p-5 shadow-xl transition-all flex flex-col justify-between">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <span class="text-xs text-zinc-400 font-medium block">Katalog Destinasi &amp; Armada</span>
                <span class="text-3xl font-extrabold text-white mt-1.5 block tabular-nums tracking-tight">{{ $stats['total_destinations'] + $stats['total_transport'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-violet-500/20 border border-violet-500/30 flex items-center justify-center text-violet-300 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
            <span class="text-zinc-300 font-medium">{{ $stats['total_destinations'] }} Destinasi · {{ $stats['total_transport'] }} Armada</span>
            <a href="{{ route('admin.destinations.index') }}" class="text-violet-300 hover:text-violet-200 font-semibold">Kelola →</a>
        </div>
    </div>

</div>

{{-- MIDDLE SECTION: TREN QUOTATION (14 HARI) & KALENDER PEMESANAN --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    {{-- LEFT CARD (8 cols): Tren Permintaan Quotation --}}
    @php
        $trendItems = $dailyTrend ?? [];
        $maxTrend = max(1, collect($trendItems)->max('count') ?? 1);
        $totalTrend = collect($trendItems)->sum('count');
    @endphp
    <div class="lg:col-span-8 bg-[#121218] rounded-2xl p-6 border border-white/10 shadow-xl flex flex-col justify-between space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-600/20 border border-blue-500/30 text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-white">Tren Permintaan Quotation</h3>
                    <p class="text-[11px] text-zinc-400">Jumlah permintaan masuk dalam 14 hari terakhir</p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-[#0A0A0E] border border-white/10 text-xs font-semibold text-zinc-200 self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                <span>{{ $totalTrend }} Permintaan (14 Hari)</span>
            </div>
        </div>

        <div class="space-y-2.5">
            <div class="relative h-52 flex items-end">
                {{-- Y-Axis Labels --}}
                <div class="absolute inset-y-0 left-0 w-7 flex flex-col justify-between text-[11px] text-zinc-500 font-medium tabular-nums select-none pointer-events-none">
                    <span>{{ $maxTrend }}</span>
                    <span>{{ (int) ceil($maxTrend / 2) }}</span>
                    <span>0</span>
                </div>

                {{-- Horizontal Grid Lines --}}
                <div class="w-full h-full pl-9 flex flex-col justify-between pointer-events-none absolute inset-0">
                    <div class="border-b border-dashed border-white/10 w-full"></div>
                    <div class="border-b border-dashed border-white/10 w-full"></div>
                    <div class="border-b border-white/15 w-full"></div>
                </div>

                {{-- Bar Columns --}}
                <div class="w-full h-full pl-9 flex items-end justify-between gap-2 relative z-10">
                    @foreach($trendItems as $item)
                        @php
                            $pct = $item['count'] > 0 ? max(14, round(($item['count'] / $maxTrend) * 92)) : 6;
                        @endphp
                        <div class="flex-1 flex flex-col items-center justify-end h-full group relative">
                            <div class="absolute -top-8 opacity-0 group-hover:opacity-100 transition-opacity bg-[#050507] border border-blue-500/40 text-white text-[10px] font-semibold px-2 py-1 rounded-lg shadow-xl pointer-events-none whitespace-nowrap z-20">
                                {{ $item['date'] }}: {{ $item['count'] }} req
                            </div>
                            <div class="w-full max-w-[28px] rounded-t-md transition-all duration-200 {{ $item['count'] > 0 ? 'bg-gradient-to-t from-blue-700 via-blue-500 to-sky-400 shadow-md shadow-blue-500/20 group-hover:brightness-110' : 'bg-white/[0.08] group-hover:bg-white/20' }}"
                                 style="height: {{ $pct }}%;"></div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- X-Axis Labels --}}
            @if(count($trendItems) >= 4)
                <div class="pl-9 flex justify-between text-[11px] text-zinc-400 font-medium pt-1 select-none">
                    <span>{{ $trendItems[0]['label'] }}</span>
                    <span>{{ $trendItems[4]['label'] }}</span>
                    <span>{{ $trendItems[9]['label'] }}</span>
                    <span class="text-blue-400 font-semibold">{{ $trendItems[count($trendItems) - 1]['label'] }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- RIGHT CARD (4 cols): Kalender Pemesanan --}}
    <div class="lg:col-span-4 bg-[#121218] rounded-2xl p-6 border border-white/10 shadow-xl flex flex-col justify-between space-y-4">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-600/20 border border-blue-500/30 text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Kalender Pemesanan</h3>
                    <p class="text-[11px] text-zinc-400">{{ now()->translatedFormat('F Y') ?: now()->format('F Y') }}</p>
                </div>
            </div>

            <a href="{{ route('admin.calendar.index') }}"
               class="px-2.5 py-1 rounded-lg bg-[#0A0A0E] border border-white/10 text-[11px] font-semibold text-zinc-300 hover:text-white hover:border-white/20 transition-colors">
                Atur
            </a>
        </div>

        {{-- Calendar Grid --}}
        <div class="space-y-2">
            <div class="grid grid-cols-7 text-center text-[11px] font-semibold text-zinc-400 pb-1 border-b border-white/10">
                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span>Sab</span>
                <span class="text-zinc-500">Min</span>
            </div>

            @php
                $todayDay = (int) now()->format('j');
                $startOfMonth = now()->copy()->startOfMonth();
                $firstDayOfWeek = (int) $startOfMonth->format('N');
                $daysInMonth = (int) now()->format('t');
                $prevMonthDays = (int) now()->copy()->subMonth()->format('t');
            @endphp
            <div class="grid grid-cols-7 gap-y-1.5 text-center text-xs font-medium pt-1">
                @for($p = $firstDayOfWeek - 1; $p > 0; $p--)
                    <div class="h-8 flex items-center justify-center text-zinc-600 text-[11px]">
                        {{ $prevMonthDays - $p + 1 }}
                    </div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $isToday = ($day === $todayDay);
                        $isBooked = in_array($day, $bookedDateDays ?? []);
                    @endphp
                    <div class="h-8 flex items-center justify-center">
                        @if($isToday)
                            <div class="w-7 h-7 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center shadow-md shadow-blue-600/40 ring-2 ring-blue-400/50 text-xs"
                                 title="Hari Ini">
                                {{ $day }}
                            </div>
                        @elseif($isBooked)
                            <div class="w-7 h-7 rounded-full bg-rose-500/20 border border-rose-500/40 text-rose-300 font-bold flex items-center justify-center text-xs"
                                 title="Tanggal Terpesan">
                                {{ $day }}
                            </div>
                        @else
                            <span class="w-7 h-7 rounded-full flex items-center justify-center text-zinc-200 text-xs">
                                {{ $day }}
                            </span>
                        @endif
                    </div>
                @endfor

                @php
                    $totalCells = ($firstDayOfWeek - 1) + $daysInMonth;
                    $trailingDays = (7 - ($totalCells % 7)) % 7;
                @endphp
                @for($t = 1; $t <= $trailingDays; $t++)
                    <div class="h-8 flex items-center justify-center text-zinc-600 text-[11px]">
                        {{ $t }}
                    </div>
                @endfor
            </div>
        </div>

        <div class="pt-3 border-t border-white/10 space-y-2.5">
            <div class="flex items-center justify-between text-[11px] text-zinc-400">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Hari Ini
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500/40 border border-rose-400"></span> Terpesan
                    </span>
                </div>
                <span class="text-zinc-300 font-semibold">{{ count($bookedDateDays ?? []) }} tanggal</span>
            </div>

            <a href="{{ route('admin.calendar.index') }}" class="w-full py-2 rounded-xl bg-[#0A0A0E] hover:bg-white/[0.06] border border-white/10 text-blue-400 hover:text-blue-300 font-semibold text-xs flex items-center justify-center gap-1.5 transition-colors">
                <span>Buka Kalender Lengkap</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

</div>

{{-- BOTTOM SECTION: QUOTATION TERBARU & AKTIVITAS TERBARU --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

    {{-- LEFT COLUMN (8 cols): Quotation Terbaru --}}
    <div class="lg:col-span-8 bg-[#121218] rounded-2xl p-6 border border-white/10 shadow-xl flex flex-col justify-between space-y-5">
        <div class="space-y-5">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-600/20 border border-blue-500/30 text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-white">Quotation Terbaru</h3>
                </div>

                <a href="{{ route('admin.requests.index') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300 flex items-center gap-1 transition-colors">
                    <span>Lihat Semua</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#0A0A0E]">
                <table class="w-full text-xs text-left">
                    <thead class="text-zinc-300 font-semibold uppercase text-[10px] tracking-wider bg-white/[0.03] border-b border-white/10">
                        <tr>
                            <th class="py-3 px-4">No. Quotation</th>
                            <th class="py-3 px-4">Klien</th>
                            <th class="py-3 px-4">Destinasi</th>
                            <th class="py-3 px-4">Berangkat</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/[0.07]">
                        @forelse($recentRequests as $req)
                            <tr class="hover:bg-white/[0.03] transition-colors">
                                <td class="py-3.5 px-4 font-mono font-semibold text-blue-400 whitespace-nowrap">
                                    <a href="{{ route('admin.requests.show', $req->id) }}" class="hover:underline">
                                        {{ $req->ticket_number }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-semibold text-white block">{{ $req->client_name }}</span>
                                    @if($req->institution_name)
                                        <span class="block text-[11px] text-zinc-400">{{ $req->institution_name }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-zinc-200">
                                    {{ $req->destination ? $req->destination->name : ($req->custom_destination ?? 'Destinasi Kustom') }}
                                </td>
                                <td class="py-3.5 px-4 text-zinc-300 whitespace-nowrap tabular-nums">
                                    {{ $req->event_date ? $req->event_date->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($req->status === 'confirmed')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Dikonfirmasi
                                        </span>
                                    @elseif($req->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            Menunggu Review
                                        </span>
                                    @elseif($req->status === 'reviewed')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                            Ditinjau
                                        </span>
                                    @elseif($req->status === 'quoted')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                            Penawaran Terkirim
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.requests.show', $req->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-white/[0.06] hover:bg-blue-600 text-zinc-200 hover:text-white text-[11px] font-semibold transition-colors inline-block">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 px-4 text-center text-zinc-400">
                                    Belum ada permintaan quotation yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- RIGHT COLUMN (4 cols): Aktivitas Terbaru --}}
    <div class="lg:col-span-4 bg-[#121218] rounded-2xl p-6 border border-white/10 shadow-xl flex flex-col justify-between space-y-5">
        <div class="space-y-5">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-white">Aktivitas Terbaru</h3>
                </div>
            </div>

            <div class="space-y-3.5">
                @forelse($activities as $act)
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-[#0A0A0E] border border-white/[0.07]">
                        @if($act['type'] === 'confirmed')
                            <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        @elseif($act['type'] === 'calendar')
                            <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-300 border border-amber-500/30 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-lg bg-blue-600/20 text-blue-300 border border-blue-500/30 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-zinc-100 leading-snug">
                                {{ $act['title'] }}
                            </p>
                            <span class="text-[11px] text-zinc-400 mt-1 block">
                                {{ $act['time'] }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-6 rounded-xl bg-[#0A0A0E] border border-white/10 text-center text-xs text-zinc-400">
                        Belum ada aktivitas terbaru.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="pt-3 border-t border-white/10">
            <a href="{{ route('admin.requests.index') }}" class="w-full py-2.5 rounded-xl bg-blue-600/15 hover:bg-blue-600 text-blue-300 hover:text-white font-semibold text-xs transition-all flex items-center justify-center gap-2 border border-blue-500/30">
                <span>Kelola Semua Permintaan</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>

</div>

@endsection

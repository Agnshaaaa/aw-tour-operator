@extends('layouts.admin')

@section('title', 'Manajemen Permintaan Quotation — Admin Control Panel')
@section('page_title', 'Daftar Permintaan Quotation')

@section('content')

{{-- TOP TOOLBAR & STATUS FILTERS --}}
<div class="bg-[#101726] p-5 rounded-2xl border border-white/[0.06] shadow-xl space-y-4">
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        
        {{-- Status Filter Tabs (Futuristic Minimalist Pills) --}}
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('admin.requests.index', request()->only('search')) }}" 
               class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ !request('status') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 ring-1 ring-blue-400/30' : 'bg-[#0B0F19] text-slate-400 hover:text-white hover:bg-white/[0.05] border border-white/[0.06]' }}">
                Semua Status
            </a>
            <a href="{{ route('admin.requests.index', array_merge(request()->only('search'), ['status' => 'pending'])) }}" 
               class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'pending' ? 'bg-amber-500 text-slate-950 shadow-md font-bold' : 'bg-[#0B0F19] text-slate-400 hover:text-white hover:bg-white/[0.05] border border-white/[0.06]' }}">
                ⏳ Menunggu Review
            </a>
            <a href="{{ route('admin.requests.index', array_merge(request()->only('search'), ['status' => 'reviewed'])) }}" 
               class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'reviewed' ? 'bg-blue-600 text-white shadow-md' : 'bg-[#0B0F19] text-slate-400 hover:text-white hover:bg-white/[0.05] border border-white/[0.06]' }}">
                Ditinjau
            </a>
            <a href="{{ route('admin.requests.index', array_merge(request()->only('search'), ['status' => 'quoted'])) }}" 
               class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'quoted' ? 'bg-indigo-600 text-white shadow-md' : 'bg-[#0B0F19] text-slate-400 hover:text-white hover:bg-white/[0.05] border border-white/[0.06]' }}">
                Penawaran Terkirim
            </a>
            <a href="{{ route('admin.requests.index', array_merge(request()->only('search'), ['status' => 'confirmed'])) }}" 
               class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'confirmed' ? 'bg-emerald-500 text-slate-950 shadow-md font-bold' : 'bg-[#0B0F19] text-slate-400 hover:text-white hover:bg-white/[0.05] border border-white/[0.06]' }}">
                Dikonfirmasi DP
            </a>
            <a href="{{ route('admin.requests.index', array_merge(request()->only('search'), ['status' => 'cancelled'])) }}" 
               class="px-3.5 py-2 rounded-xl font-semibold transition-all {{ request('status') === 'cancelled' ? 'bg-rose-500 text-white shadow-md' : 'bg-[#0B0F19] text-slate-400 hover:text-white hover:bg-white/[0.05] border border-white/[0.06]' }}">
                Dibatalkan
            </a>
        </div>

        {{-- Search Bar --}}
        <form method="GET" action="{{ route('admin.requests.index') }}" class="flex items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari no tiket / instansi / nama..." 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all shadow-inner">
                @if(request('search'))
                    <a href="{{ route('admin.requests.index', request()->only('status')) }}" 
                       class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white" 
                       title="Hapus Pencarian">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold rounded-xl transition-all shadow-md shadow-blue-500/20 shrink-0">
                Cari
            </button>
        </form>

    </div>
</div>

{{-- REQUESTS TABLE --}}
<div class="bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl space-y-4">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="text-slate-400 font-semibold uppercase text-[10px] tracking-wider border-b border-white/[0.06]">
                <tr>
                    <th class="pb-3.5 pr-4">No. Tiket</th>
                    <th class="pb-3.5 px-4">Instansi / PIC</th>
                    <th class="pb-3.5 px-4">Destinasi</th>
                    <th class="pb-3.5 px-4">Jadwal &amp; Pax</th>
                    <th class="pb-3.5 px-4">Armada</th>
                    <th class="pb-3.5 px-4">Status</th>
                    <th class="pb-3.5 pl-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.04]">
                @forelse($requests as $req)
                    <tr class="hover:bg-white/[0.02] transition-colors">
                        <td class="py-4 pr-4 font-mono font-medium text-slate-300 whitespace-nowrap">
                            <a href="{{ route('admin.requests.show', $req->id) }}" class="text-blue-400 hover:underline font-bold">
                                {{ $req->ticket_number }}
                            </a>
                            <span class="block text-[10px] text-slate-500 font-sans font-normal mt-0.5">
                                {{ $req->created_at->format('d/m/y H:i') }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <span class="font-bold text-white block">{{ $req->institution_name }}</span>
                            <span class="text-[11px] text-slate-400 block mt-0.5">{{ $req->client_name }} ({{ $req->phone }})</span>
                        </td>
                        <td class="py-4 px-4 font-medium text-slate-300">
                            {{ $req->destination_display_name }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="block font-semibold text-white">{{ $req->event_date->format('d M Y') }}</span>
                            <span class="text-[11px] text-slate-400 block mt-0.5">{{ $req->pax }} Orang • {{ $req->event_type }}</span>
                        </td>
                        <td class="py-4 px-4 text-slate-300">
                            {{ $req->transport_mode }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            @if($req->status === 'pending')
                                <span class="px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px] font-semibold">Menunggu Review</span>
                            @elseif($req->status === 'reviewed')
                                <span class="px-2.5 py-1 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20 text-[10px] font-semibold">Ditinjau</span>
                            @elseif($req->status === 'quoted')
                                <span class="px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 text-[10px] font-semibold">Penawaran Dikirim</span>
                            @elseif($req->status === 'confirmed')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-semibold">Dikonfirmasi DP</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-400 border border-rose-500/20 text-[10px] font-semibold">Dibatalkan</span>
                            @endif
                        </td>
                        <td class="py-4 pl-4 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('admin.requests.show', $req->id) }}" 
                               class="px-3 py-1.5 rounded-xl bg-blue-600/10 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/20 text-xs font-semibold transition-all inline-block shadow-sm">
                                Detail Tiket
                            </a>
                            <form action="{{ route('admin.requests.destroy', $req->id) }}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Hapus permintaan tiket {{ $req->ticket_number }} secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-400 rounded-xl hover:bg-rose-500/10 transition-colors" title="Hapus Tiket">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-slate-500">
                            Tidak ditemukan data permintaan quotation dengan filter yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Links --}}
    <div class="pt-4 border-t border-white/[0.04]">
        {{ $requests->links() }}
    </div>
</div>

@endsection

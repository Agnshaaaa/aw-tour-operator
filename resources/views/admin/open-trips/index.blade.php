@extends('layouts.admin')
@section('title', 'Kelola Open Trip — Admin AW Tour')
@section('page_title', 'Kelola Jadwal Open Trip')
@section('content')

{{-- TOP BAR --}}
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-white/[0.06] bg-[#101726] p-5 shadow-xl">
    <div>
        <h2 class="text-base font-bold text-white">Jadwal Open Trip</h2>
        <p class="text-xs text-slate-400">Kelola kuota, tanggal keberangkatan, harga, dan status open trip.</p>
    </div>
    <a href="{{ route('admin.open-trips.create') }}" class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-center text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition-all flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>Tambah Open Trip Baru</span>
    </a>
</div>

{{-- OPEN TRIPS TABLE & FILTERS --}}
<div class="mt-6 rounded-2xl border border-white/[0.06] bg-[#101726] p-6 shadow-xl space-y-5">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul trip..." class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
        </div>
        <div>
            <select name="status" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                <option value="">Semua Status</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-xs font-semibold text-white transition-all shadow-md shadow-blue-500/20">Filter</button>
            <a href="{{ route('admin.open-trips.index') }}" class="rounded-xl bg-[#0B0F19] hover:bg-[#151e33] border border-white/[0.06] px-4 py-2.5 text-xs font-medium text-slate-300 transition-colors">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-white/[0.06]">
                <tr>
                    <th class="pb-3.5 pr-4">Judul Trip & Destinasi</th>
                    <th class="pb-3.5 px-4">Tanggal Keberangkatan</th>
                    <th class="pb-3.5 px-4">Kuota / Terdaftar</th>
                    <th class="pb-3.5 px-4">Harga / Pax</th>
                    <th class="pb-3.5 px-4 text-center">Status</th>
                    <th class="pb-3.5 pl-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.04]">
                @forelse($openTrips as $trip)
                    <tr class="hover:bg-white/[0.02] transition-colors">
                        <td class="py-4 pr-4">
                            <strong class="block text-white text-sm">{{ $trip->title }}</strong>
                            <span class="text-[11px] text-slate-400 block mt-0.5">Destinasi: {{ $trip->destination->name ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-4 text-slate-300 whitespace-nowrap">
                            {{ $trip->departure_date->format('d M Y') }} - {{ $trip->return_date->format('d M Y') }}
                        </td>
                        <td class="py-4 px-4 text-slate-300 whitespace-nowrap">
                            <span class="font-bold text-white">{{ $trip->registered }}</span> / {{ $trip->quota }} Pax
                        </td>
                        <td class="py-4 px-4 text-blue-400 font-bold whitespace-nowrap">
                            Rp {{ number_format($trip->price_per_person, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $trip->status === 'open' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-slate-800 text-slate-400 border border-white/[0.06]' }}">
                                {{ ucfirst($trip->status) }}
                            </span>
                        </td>
                        <td class="py-4 pl-4 text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('admin.open-trips.edit', $trip->id) }}" class="px-3 py-1.5 rounded-xl bg-blue-600/10 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/20 text-xs font-semibold transition-all inline-block shadow-sm">Edit</a>
                            <form action="{{ route('admin.open-trips.destroy', $trip->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal trip {{ addslashes($trip->title) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-400 rounded-xl hover:bg-rose-500/10 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-12 text-center text-slate-500">Belum ada jadwal open trip. Silakan tambah baru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-4 border-t border-white/[0.04]">{{ $openTrips->links() }}</div>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Kelola Transportasi — Admin AW Tour')
@section('page_title', 'Kelola Armada & Transportasi')
@section('content')

{{-- TOP BAR --}}
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-white/[0.06] bg-[#101726] p-5 shadow-xl">
    <div>
        <h2 class="text-base font-bold text-white">Konten Armada Website</h2>
        <p class="text-xs text-slate-400">Kelola foto, kapasitas, harga estimasi, fitur, dan status tampil armada.</p>
    </div>
    <a href="{{ route('admin.transports.create') }}" class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-center text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition-all flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>Tambah Armada Baru</span>
    </a>
</div>

{{-- TRANSPORTS TABLE --}}
<div class="mt-6 rounded-2xl border border-white/[0.06] bg-[#101726] p-6 shadow-xl space-y-4">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-white/[0.06]">
                <tr>
                    <th class="pb-3.5 pr-4">Armada</th>
                    <th class="pb-3.5 px-4">Kapasitas / Harga</th>
                    <th class="pb-3.5 px-4 text-center">Status</th>
                    <th class="pb-3.5 pl-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.04]">
                @forelse($offerings as $offering)
                    <tr class="hover:bg-white/[0.02] transition-colors">
                        <td class="py-4 pr-4">
                            <div class="flex items-center gap-3">
                                @if($offering->image)
                                    <img src="{{ $offering->image }}" alt="" class="h-12 w-16 rounded-xl object-cover border border-white/[0.06] shrink-0">
                                @else
                                    <div class="flex h-12 w-16 items-center justify-center rounded-xl bg-[#0B0F19] border border-white/[0.06] p-2.5 shrink-0">
                                        <svg class="w-full h-full text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <strong class="block text-white text-sm truncate">{{ $offering->name }}</strong>
                                    <span class="text-[11px] text-slate-400 block truncate mt-0.5">{{ $offering->description }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="text-white font-semibold">{{ $offering->capacity ?: '—' }}</span>
                            <span class="block text-[11px] text-blue-400 mt-0.5">{{ $offering->price_label ?: '—' }}</span>
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            @if($offering->is_active)
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-semibold">Tampil</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-400 border border-white/[0.06] text-[10px] font-semibold">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="py-4 pl-4 text-right whitespace-nowrap space-x-1.5">
                            <a href="{{ route('admin.transports.edit', $offering->id) }}" class="px-3 py-1.5 rounded-xl bg-blue-600/10 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/20 text-xs font-semibold transition-all inline-block shadow-sm">Edit</a>
                            <form action="{{ route('admin.transports.destroy', $offering->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus informasi {{ addslashes($offering->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-400 rounded-xl hover:bg-rose-500/10 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-12 text-center text-slate-500">Belum ada informasi transportasi. Tambahkan armada untuk menampilkannya di situs.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-4 border-t border-white/[0.04]">{{ $offerings->links() }}</div>
</div>
@endsection

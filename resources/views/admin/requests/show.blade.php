@extends('layouts.admin')

@section('title', 'Detail Tiket ' . $customRequest->ticket_number . ' — Admin Control Panel')
@section('page_title', 'Detail Permintaan: ' . $customRequest->ticket_number)

@section('content')

{{-- TOP ACTION BAR --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.requests.index') }}" 
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#101726] hover:bg-[#151e33] text-slate-300 hover:text-white border border-white/[0.06] text-xs font-semibold transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar</span>
        </a>

        <div class="flex items-center gap-2">
            @if($customRequest->status === 'pending')
                <span class="px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 text-xs font-semibold flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    <span>Menunggu Review</span>
                </span>
            @elseif($customRequest->status === 'reviewed')
                <span class="px-3 py-1 rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20 text-xs font-semibold">
                    Sedang Ditinjau
                </span>
            @elseif($customRequest->status === 'quoted')
                <span class="px-3 py-1 rounded-full bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 text-xs font-semibold">
                    Penawaran Terkirim
                </span>
            @elseif($customRequest->status === 'confirmed')
                <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-semibold flex items-center gap-1">
                    Terkonfirmasi DP
                </span>
            @else
                <span class="px-3 py-1 rounded-full bg-rose-500/10 text-rose-400 border border-rose-500/20 text-xs font-semibold">
                    Dibatalkan
                </span>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-2">
        {{-- Hubungi Klien WhatsApp --}}
        @php
            $cleanPhone = preg_replace('/[^0-9]/', '', $customRequest->phone);
            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62' . substr($cleanPhone, 1);
            }
            $waMsg = urlencode("Halo {$customRequest->client_name} ({$customRequest->institution_name}), kami dari AW Tour Operator mengonfirmasi permintaan quotation rombongan nomor tiket {$customRequest->ticket_number}.");
            $clientWaUrl = "https://wa.me/{$cleanPhone}?text={$waMsg}";
        @endphp
        <a href="{{ $clientWaUrl }}" target="_blank"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs shadow-md shadow-emerald-600/25 transition-all">
            <svg class="w-4 h-4 text-emerald-100" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.275.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.072.043.419-.101.824z"/>
            </svg>
            <span>Hubungi WhatsApp</span>
        </a>

        {{-- Tombol Hapus Request --}}
        <form action="{{ route('admin.requests.destroy', $customRequest->id) }}" method="POST" 
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus permintaan quotation ini secara permanen? Data tanggal dan pesanan terkait juga akan dihapus.');">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="p-2 rounded-xl bg-[#101726] hover:bg-rose-500/10 text-slate-400 hover:text-rose-400 border border-white/[0.06] transition-colors"
                    title="Hapus Permintaan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- LEFT & CENTER COLUMN (2 COLS): TICKET DETAILS --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- 1. IDENTITAS KLIEN & INSTANSI --}}
        <div class="bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-white/[0.06] pb-3.5">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Profil Instansi &amp; Kontak PIC
                </h2>
                <span class="text-xs text-slate-400">Dibuat: {{ $customRequest->created_at->format('d M Y, H:i') }} WIB</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-[#0B0F19] border border-white/[0.06] space-y-1.5">
                    <span class="text-slate-400 block font-medium">Nama Lembaga / Instansi:</span>
                    <span class="font-bold text-white text-sm block">{{ $customRequest->institution_name }}</span>
                    <span class="text-[11px] text-slate-400">Jenis Acara: <strong class="text-slate-200">{{ $customRequest->event_type }}</strong></span>
                </div>

                <div class="p-4 rounded-xl bg-[#0B0F19] border border-white/[0.06] space-y-1.5">
                    <span class="text-slate-400 block font-medium">Person in Charge (PIC):</span>
                    <span class="font-bold text-white text-sm block">{{ $customRequest->client_name }}</span>
                    <span class="text-[11px] text-slate-400">No. HP / WA: <strong class="text-emerald-400">{{ $customRequest->phone }}</strong></span>
                    @if($customRequest->email)
                        <span class="text-[11px] text-slate-400 block">Email: <span class="text-slate-300">{{ $customRequest->email }}</span></span>
                    @endif
                </div>
            </div>
        </div>

        {{-- 2. DESTINASI, JADWAL & ARMADA --}}
        <div class="bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl space-y-4">
            <h2 class="text-base font-bold text-white flex items-center gap-2 border-b border-white/[0.06] pb-3.5">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Rencana Perjalanan &amp; Logistik
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div class="p-3.5 rounded-xl bg-[#0B0F19] border border-white/[0.06] space-y-1">
                    <span class="text-slate-400 text-[11px] block">Destinasi</span>
                    <span class="font-bold text-white block truncate">{{ $customRequest->destination_display_name }}</span>
                    @if($customRequest->destination)
                        <span class="text-[10px] text-blue-400 block truncate">{{ $customRequest->destination->location }}</span>
                    @endif
                </div>

                <div class="p-3.5 rounded-xl bg-[#0B0F19] border border-white/[0.06] space-y-1">
                    <span class="text-slate-400 text-[11px] block">Keberangkatan</span>
                    <span class="font-bold text-white block">{{ $customRequest->event_date->format('d M Y') }}</span>
                    @if($customRequest->return_date)
                        <span class="text-[10px] text-slate-400 block">Pulang: {{ $customRequest->return_date->format('d M Y') }}</span>
                    @endif
                </div>

                <div class="p-3.5 rounded-xl bg-[#0B0F19] border border-white/[0.06] space-y-1">
                    <span class="text-slate-400 text-[11px] block">Jumlah Peserta</span>
                    <span class="font-bold text-white text-base block">{{ $customRequest->pax }}</span>
                    <span class="text-[10px] text-slate-400 block">Orang (Pax)</span>
                </div>

                <div class="p-3.5 rounded-xl bg-[#0B0F19] border border-white/[0.06] space-y-1">
                    <span class="text-slate-400 text-[11px] block">Moda Armada</span>
                    <span class="font-bold text-white block truncate">{{ $customRequest->transport_mode }}</span>
                    <span class="text-[10px] text-slate-400 block">Transportasi</span>
                </div>
            </div>

            {{-- Structured Notes Details --}}
            @if($customRequest->notes)
                <div class="p-4 rounded-xl bg-[#0B0F19] border border-white/[0.06] text-xs space-y-2">
                    <span class="text-[11px] font-bold text-blue-400 uppercase tracking-wider block">Catatan &amp; Rincian Kebutuhan Klien:</span>
                    <div class="text-slate-300 whitespace-pre-line leading-relaxed font-sans">
                        {{ $customRequest->notes }}
                    </div>
                </div>
            @endif
        </div>

        {{-- 3. ADD-ON OLEH-OLEH PRODUK UMKM --}}
        <div class="bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b border-white/[0.06] pb-3.5">
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Add-on Oleh-oleh Produk UMKM
                </h2>
                <span class="text-xs text-slate-400">{{ $customRequest->umkmOrders->count() }} Produk Dipilih</span>
            </div>

            @if($customRequest->umkmOrders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-white/[0.06]">
                            <tr>
                                <th class="pb-3 px-3">Produk</th>
                                <th class="pb-3 px-3">Produsen</th>
                                <th class="pb-3 px-3 text-center">Jumlah</th>
                                <th class="pb-3 px-3 text-right">Harga Satuan</th>
                                <th class="pb-3 px-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.04]">
                            @php $grandTotalUmkm = 0; @endphp
                            @foreach($customRequest->umkmOrders as $order)
                                @php 
                                    $subtotal = $order->quantity * $order->price_at_order; 
                                    $grandTotalUmkm += $subtotal;
                                @endphp
                                <tr>
                                    <td class="px-3 py-3 font-semibold text-white">
                                        {{ $order->product->name ?? 'Produk UMKM' }}
                                    </td>
                                    <td class="px-3 py-3 text-slate-400">
                                        {{ $order->product->producer ?? '-' }}
                                    </td>
                                    <td class="px-3 py-3 text-center font-bold text-blue-400">
                                        {{ $order->quantity }} {{ $order->product->unit ?? 'pcs' }}
                                    </td>
                                    <td class="px-3 py-3 text-right text-slate-300">
                                        Rp {{ number_format($order->price_at_order, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-bold text-white">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-blue-600/[0.05] font-bold text-xs text-white">
                                <td colspan="4" class="px-3 py-3 text-right">Total Tambahan Add-on UMKM:</td>
                                <td class="px-3 py-3 text-right text-blue-400 font-mono">
                                    Rp {{ number_format($grandTotalUmkm, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center text-slate-500 text-xs">
                    Klien tidak memilih paket add-on produk UMKM.
                </div>
            @endif
        </div>

    </div>

    {{-- RIGHT COLUMN (1 COL): STATUS CONTROL & INTERNAL ADMIN NOTES --}}
    <div class="space-y-6">

        {{-- STATUS CONTROLLER CARD --}}
        <div class="bg-[#101726] rounded-2xl p-6 border border-white/[0.06] shadow-xl space-y-5 sticky top-20">
            <h2 class="text-base font-bold text-white flex items-center gap-2 border-b border-white/[0.06] pb-3.5">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Kelola Status &amp; Catatan
            </h2>

            <form action="{{ route('admin.requests.update-status', $customRequest->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                {{-- Status Selection --}}
                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-medium text-slate-300">
                        Status Permintaan:
                    </label>
                    <select name="status" id="status" 
                            class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                        <option value="pending" {{ $customRequest->status === 'pending' ? 'selected' : '' }}>Pending (Baru Masuk)</option>
                        <option value="reviewed" {{ $customRequest->status === 'reviewed' ? 'selected' : '' }}>Ditinjau (Sedang Diproses)</option>
                        <option value="quoted" {{ $customRequest->status === 'quoted' ? 'selected' : '' }}>Penawaran Terkirim (Menunggu DP)</option>
                        <option value="confirmed" {{ $customRequest->status === 'confirmed' ? 'selected' : '' }}>Confirmed DP (Jadwal Terkunci)</option>
                        <option value="cancelled" {{ $customRequest->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Bebaskan Kalender)</option>
                    </select>
                </div>

                {{-- Information Box --}}
                <div class="p-3 rounded-xl bg-blue-500/[0.06] border border-blue-500/20 text-[11px] text-slate-300 space-y-1">
                    <span class="font-bold text-blue-400 block">Sinkronisasi Kalender Otomatis:</span>
                    <p class="leading-relaxed">Memilih <strong class="text-emerald-400">Confirmed DP</strong> otomatis mendaftarkan tanggal di Kalender Terpesan publik. Memilih <strong class="text-rose-400">Dibatalkan</strong> otomatis melepaskan tanggal tersebut.</p>
                </div>

                {{-- Admin Internal Notes --}}
                <div class="space-y-1.5">
                    <label for="admin_notes" class="block text-xs font-medium text-slate-300">
                        Catatan Internal Admin:
                    </label>
                    <textarea name="admin_notes" id="admin_notes" rows="4" 
                              placeholder="Contoh: Sudah dikirimi proposal via WA; Menunggu approval kepala sekolah; DP 30% diterima..." 
                              class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('admin_notes', $customRequest->admin_notes) }}</textarea>
                </div>

                {{-- Submit Button --}}
                <button type="submit" 
                        class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-lg shadow-blue-500/25 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Perubahan Status</span>
                </button>
            </form>

            {{-- Booking Date Status Link --}}
            <div class="pt-3 border-t border-white/[0.06]">
                <span class="text-[11px] text-slate-400 block mb-1">Status Kalender Pemesanan:</span>
                @if($customRequest->bookedDates->count() > 0)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-300 font-semibold">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Terkunci di Kalender ({{ $customRequest->event_date->format('d M Y') }})</span>
                        </span>
                        <a href="{{ route('admin.calendar.index', ['year' => $customRequest->event_date->year, 'month' => $customRequest->event_date->month]) }}" 
                           class="text-blue-400 hover:underline text-[11px]">
                            Lihat ↗
                        </a>
                    </div>
                @else
                    <div class="p-3 rounded-xl bg-[#0B0F19] border border-white/[0.06] text-xs text-slate-400">
                        Tanggal belum terdaftar / telah dilepas dari kalender ketersediaan.
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>

@endsection

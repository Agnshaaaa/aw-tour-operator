@extends('layouts.app')

@section('title', $destination->name . ' — Paket Tour Rombongan AW Tour Operator')

@section('content')

<!-- BREADCRUMB & HERO BANNER -->
<div class="relative overflow-hidden bg-aw-navy text-white pt-18 sm:pt-20 pb-8 border-b border-aw-sage/20">
    @if($destination->cover_image)
        <img src="{{ $destination->cover_image }}" alt="{{ $destination->name }}" class="absolute inset-0 h-full w-full object-cover opacity-20">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-aw-navy via-aw-navy/90 to-aw-navy/60"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-[11px] text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-aw-gold">Beranda</a>
            <span>/</span>
            <a href="{{ route('destinations.index') }}" class="hover:text-aw-gold">Destinasi Tour</a>
            <span>/</span>
            <span class="text-aw-gold font-semibold">{{ $destination->name }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pt-1">
            <div class="space-y-1.5">
                <span class="inline-block bg-aw-forest border border-aw-sage/40 text-aw-mint text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                    Category: {{ $destination->category->name }}
                </span>
                <h1 class="font-display text-xl sm:text-2xl font-extrabold text-white">
                    {{ $destination->name }}
                </h1>
                <p class="text-slate-300 text-xs flex items-center gap-2">
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $destination->location }}
                    </span>
                    <span>•</span>
                    <span>Min. Peserta: <strong>{{ $destination->min_pax }} Pax</strong></span>
                </p>
            </div>

            <!-- Price Highlight Badge -->
            <div class="bg-slate-800/90 border border-aw-gold/40 px-4 py-3 rounded-xl text-left lg:text-right">
                <span class="text-[10px] text-slate-400 uppercase tracking-widest block font-semibold">Estimasi Penawaran Paket</span>
                <span class="font-extrabold text-lg sm:text-xl text-aw-gold">
                    {{ $destination->formatted_price }}
                </span>
            </div>
        </div>

    </div>
</div>

<!-- MAIN CONTENT SECTION -->
<div class="py-8 bg-gradient-to-b from-[#FAF7F2] via-[#F2ECE3] to-[#EAE2D6] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7">
            
            <!-- LEFT COLUMN: DETAIL CONTENT -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- DESKRIPSI UTAMA -->
                <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-slate-200 space-y-3">
                    <h2 class="font-display font-bold text-base sm:text-lg text-aw-navy border-b border-slate-100 pb-2.5">
                        Deskripsi Perjalanan
                    </h2>
                    <p class="text-slate-700 text-xs sm:text-sm leading-relaxed whitespace-pre-line">
                        {{ $destination->description ?? $destination->short_description }}
                    </p>
                </div>

                <!-- ITINERARY PER HARI -->
                @if(optional($destination->detail)->itinerary)
                    <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-slate-200 space-y-4">
                        <h2 class="font-display font-bold text-base sm:text-lg text-aw-navy border-b border-slate-100 pb-2.5 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Rencana Perjalanan (Itinerary)
                        </h2>

                        <div class="space-y-4 relative before:absolute before:inset-0 before:left-3 before:w-0.5 before:bg-aw-gold/30">
                            @foreach($destination->detail->itinerary as $item)
                                <div class="relative pl-8 space-y-1">
                                    <span class="absolute left-1 top-1.5 w-4 h-4 rounded-full bg-aw-gold border-2 border-white shadow"></span>
                                    <div class="flex items-center gap-2 text-xs font-bold text-aw-navy">
                                        <span class="bg-aw-navy text-aw-gold text-[10px] px-2 py-0.5 rounded">Hari {{ $item['hari'] }}</span>
                                        <span>{{ $item['judul'] }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $item['kegiatan'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- FASILITAS TERMASUK & TIDAK TERMASUK -->
                @if(optional($destination->detail)->inclusions || optional($destination->detail)->exclusions)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        
                        <!-- INCLUSIONS -->
                        @if(optional($destination->detail)->inclusions)
                            <div class="bg-emerald-50/70 rounded-3xl p-6 border border-emerald-200 space-y-3">
                                <h3 class="font-display font-bold text-sm text-emerald-900 flex items-center gap-2 uppercase tracking-wider">
                                    <span>✅</span> Fasilitas Termasuk (Inclusions)
                                </h3>
                                <ul class="space-y-2 text-xs text-emerald-800">
                                    @foreach($destination->detail->inclusions as $inc)
                                        <li class="flex items-start gap-2">
                                            <span class="text-emerald-600 font-bold">•</span>
                                            <span>{{ $inc }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- EXCLUSIONS -->
                        @if(optional($destination->detail)->exclusions)
                            <div class="bg-rose-50/70 rounded-3xl p-6 border border-rose-200 space-y-3">
                                <h3 class="font-display font-bold text-sm text-rose-900 flex items-center gap-2 uppercase tracking-wider">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Tidak Termasuk (Exclusions)
                                </h3>
                                <ul class="space-y-2 text-xs text-rose-800">
                                    @foreach($destination->detail->exclusions as $exc)
                                        <li class="flex items-start gap-2">
                                            <span class="text-rose-600 font-bold">•</span>
                                            <span>{{ $exc }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    </div>
                @endif

                <!-- CATATAN / KETENTUAN -->
                @if(optional($destination->detail)->notes)
                    <div class="bg-amber-50 rounded-2xl p-5 border border-amber-200 text-xs text-amber-900 space-y-1">
                        <strong class="font-bold flex items-center gap-1">
                            <span>📌</span> Catatan Syarat & Ketentuan:
                        </strong>
                        <p class="leading-relaxed">{{ $destination->detail->notes }}</p>
                    </div>
                @endif

            </div>

            <!-- RIGHT COLUMN: STICKY BOOKING CARD -->
            <div class="lg:col-span-4">
                <div class="sticky top-20 bg-white rounded-2xl p-5 shadow-lg border border-slate-200 space-y-4">
                    
                    <div class="space-y-1.5 border-b border-slate-100 pb-3">
                        <span class="text-[10px] uppercase font-bold text-slate-500 block tracking-widest">Penawaran Rombongan</span>
                        <div class="font-extrabold text-xl text-aw-navy">
                            {{ $destination->formatted_price }}
                        </div>
                        <p class="text-[11px] text-slate-600">Harga final disesuaikan dengan jumlah armada &amp; kebutuhan acara.</p>
                    </div>

                    <div class="space-y-2.5">
                        <a href="{{ route('quotation.create') }}?destination_id={{ $destination->id }}" 
                           class="w-full inline-flex items-center justify-center gap-2 bg-aw-gold hover:bg-aw-gold-600 text-white font-bold py-2.5 px-4 rounded-full shadow-md transition-all text-xs">
                            <span>🧮 Buat Custom Quotation</span>
                        </a>

                        <a href="{{ $siteSettings->whatsapp_url }}?text={{ urlencode('Halo Admin AW Tour, saya tertarik konsultasi paket ' . $destination->name) }}" 
                           target="_blank"
                           class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2.5 px-4 rounded-full transition-all text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <span>Chat WA Admin (+{{ $siteSettings->whatsapp_number }})</span>
                        </a>
                    </div>

                    <div class="pt-2 text-[11px] text-slate-600 space-y-1">
                        <p>✓ Bebas ubah jadwal tanggal</p>
                        <p>✓ Terima invoice resmi instansi (PDF)</p>
                        <p>✓ Garansi pelayanan ramah & responsif</p>
                    </div>

                </div>
            </div>

        </div>


        <!-- RELATED DESTINATIONS -->
        @if($relatedDestinations->count() > 0)
            <div class="pt-10 border-t border-slate-200 mt-10 space-y-5">
                <h3 class="font-display font-bold text-lg text-aw-navy">
                    Destinasi Terkait Lainnya
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($relatedDestinations as $rel)
                        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm hover:shadow-md transition-all space-y-2.5">
                            <h4 class="font-display font-bold text-sm text-aw-navy">{{ $rel->name }}</h4>
                            <p class="text-xs text-slate-500 line-clamp-2">{{ $rel->short_description }}</p>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                <span class="font-extrabold text-xs text-[#9A6228]">{{ $rel->formatted_price }}</span>
                                <a href="{{ route('destinations.show', $rel->slug) }}" class="text-xs font-bold text-aw-navy hover:underline">
                                    Lihat Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

@endsection

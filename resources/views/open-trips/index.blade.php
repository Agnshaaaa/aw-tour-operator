@extends('layouts.app')

@section('title', 'Jadwal Open Trip Terjadwal — AW Tour Operator')
@section('meta_description', 'Ikuti paket Open Trip Surabaya, Bromo, Malang, Ijen & Jogja dengan tanggal pasti dan kuota terbatas. Fasilitas tour pimpinan pemandu berpengalaman.')

@section('content')
{{-- HERO BANNER --}}
<section class="aw-subhero" style="background-image: url('{{ asset('images/laut-bg.png') }}');">
    <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-[1px] -z-10"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/25 to-transparent -z-10"></div>
    <div class="max-w-7xl mx-auto w-full relative z-10">
        <div class="text-center max-w-2xl mx-auto space-y-2.5">
            <span class="inline-block px-3 py-0.5 rounded-full bg-slate-900/80 text-aw-gold text-[10px] font-semibold uppercase tracking-wider border border-aw-gold/40 shadow-sm">
                Fixed Schedule Open Trip
            </span>
            <h1 class="aw-page-title drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">
                Jadwal Keberangkatan Open Trip
            </h1>
            <p class="aw-page-subtitle drop-shadow-[0_1px_4px_rgba(0,0,0,0.9)]">
                Gabung bersama perjalanan wisata seru tanpa batas minimum peserta! Solusi ekonomis bagi individu, pasangan, atau kelompok kecil dengan fasilitas kelas pangeran.
            </p>

            <div class="pt-1 flex flex-wrap items-center justify-center gap-2.5 text-[11px] text-slate-200 font-medium">
                <div class="flex items-center gap-1.5 bg-slate-900/80 px-2.5 py-1 rounded-lg backdrop-blur-sm border border-white/10">
                    <svg class="w-4 h-4 text-aw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Pasti Berangkat</span>
                </div>
                <div class="flex items-center gap-1.5 bg-slate-900/80 px-2.5 py-1 rounded-lg backdrop-blur-sm border border-white/10">
                    <svg class="w-4 h-4 text-aw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    <span>Penjemputan Surabaya &amp; Malang</span>
                </div>
                <div class="flex items-center gap-1.5 bg-slate-900/80 px-2.5 py-1 rounded-lg backdrop-blur-sm border border-white/10">
                    <svg class="w-4 h-4 text-aw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Pemandu Wisata Licenced Tour Guide</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MAIN OPEN TRIPS CATALOG --}}
<section class="py-8 bg-gradient-to-b from-[#FAF7F2] via-[#F2ECE3] to-[#EAE2D6] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($openTrips->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center max-w-md mx-auto shadow-md border border-slate-100">
                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-serif font-bold text-lg text-aw-navy mb-1.5">Belum Ada Jadwal Open Trip</h3>
                <p class="text-xs text-slate-500 mb-5">Saat ini belum ada kuota open trip publik yang dibuka. Ingin ajukan trip rombongan Anda sendiri?</p>
                <a href="{{ route('quotation.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-aw-gold text-white font-bold text-xs rounded-xl shadow-md">
                    <span>Buat Custom Trip Rombongan</span> &rarr;
                </a>
            </div>
        @else

            {{-- Open Trips Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($openTrips as $trip)
                    @php
                        $percentage = round(($trip->registered / $trip->quota) * 100);
                        $slotsLeft = $trip->available_slots;
                    @endphp

                    <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-stone-200/90 hover:shadow-xl transition-all duration-300 flex flex-col group">
                        
                        {{-- Image & Quota Badge Container --}}
                        <div class="relative h-40 overflow-hidden bg-slate-200">
                            <img src="{{ $trip->destination->image_url ?? 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=800&q=80' }}" 
                                 alt="{{ $trip->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20"></div>

                            {{-- Category Badge --}}
                            <div class="absolute top-4 left-4">
                                <span class="bg-aw-navy/90 backdrop-blur-md text-white text-[11px] font-bold px-3 py-1 rounded-full border border-white/20 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $trip->destination->location }}
                                </span>
                            </div>

                            {{-- Quota / Availability Badge --}}
                            <div class="absolute top-4 right-4">
                                @if($slotsLeft <= 3 && $slotsLeft > 0)
                                    <span class="bg-rose-600 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-md animate-pulse">
                                        🔥 Sisa {{ $slotsLeft }} Kursi!
                                    </span>
                                @elseif($slotsLeft == 0)
                                    <span class="bg-slate-800 text-slate-300 text-[11px] font-bold px-3 py-1 rounded-full shadow-md">
                                        FULL BOOKED
                                    </span>
                                @else
                                    <span class="bg-emerald-600 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-md">
                                        ✓ Kuota Terbuka
                                    </span>
                                @endif
                            </div>

                            {{-- Bottom Date Info on Image --}}
                            <div class="absolute bottom-3 left-4 right-4 text-white flex items-center justify-between text-xs">
                                <span class="font-bold flex items-center gap-1">
                                    <svg class="w-4 h-4 text-aw-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $trip->departure_date->format('d M Y') }}
                                </span>
                                <span class="bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded text-[11px] font-semibold">
                                    {{ $trip->duration }}
                                </span>
                            </div>
                        </div>

                        {{-- Card Content --}}
                        <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
                            
                            <div>
                                <h3 class="font-serif font-bold text-base text-aw-navy group-hover:text-aw-gold transition-colors leading-snug mb-1.5">
                                    {{ $trip->title }}
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $trip->highlight ?? $trip->destination->description }}
                                </p>
                            </div>

                            {{-- Quota Tracker Progress Bar --}}
                            <div class="space-y-1.5 pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between text-[11px] font-semibold">
                                    <span class="text-slate-500">Kuota Terisi:</span>
                                    <span class="text-aw-navy font-bold">{{ $trip->registered }} / {{ $trip->quota }} Orang</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-gradient-to-r from-aw-gold to-emerald-500 h-full rounded-full transition-all duration-500" 
                                         style="width: {{ min(100, $percentage) }}%"></div>
                                </div>
                            </div>

                            {{-- Price & CTA Footer --}}
                            <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] text-slate-500 font-semibold block uppercase">Harga per pax</span>
                                    <span class="font-serif text-base font-bold text-aw-navy">
                                        Rp {{ number_format($trip->price_per_person, 0, ',', '.') }}
                                    </span>
                                </div>

                                <a href="{{ route('open-trips.show', $trip->id) }}" 
                                   class="inline-flex items-center gap-1 px-4 py-2 rounded-lg bg-aw-navy text-white text-xs font-bold hover:bg-aw-gold transition-all shadow-sm">
                                    <span>Detail Trip</span> &rarr;
                                </a>
                            </div>

                        </div>

                    </div>
                @endforeach
            </div>

            {{-- Pagination Links --}}
            <div class="mt-6">
                {{ $openTrips->links() }}
            </div>

        @endif

        {{-- B2B Group Lead Generator Banner --}}
        <div class="mt-10 bg-gradient-to-r from-aw-navy via-aw-forest to-aw-navy rounded-2xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
            <div class="absolute right-0 top-0 opacity-10 w-96 h-96 bg-[radial-gradient(#D39252_2px,transparent_2px)] [background-size:20px_20px]"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-5">
                <div class="space-y-1.5 text-center md:text-left max-w-2xl">
                    <span class="text-[10px] font-bold text-aw-gold uppercase tracking-widest bg-white/10 px-2.5 py-0.5 rounded-full">
                        Layanan Rombongan B2B Kampus &amp; Instansi
                    </span>
                    <h3 class="font-serif text-lg sm:text-xl font-bold">Punya Rombongan Sendiri?</h3>
                    <p class="text-xs text-slate-300">
                        Tidak cocok dengan tanggal Open Trip publik? Ajukan <span class="text-aw-gold font-semibold">Custom Group Quotation</span> untuk menentukan jadwal keberangkatan, armada bus, dan destinasi privat rombongan Anda!
                    </p>
                </div>

                <div class="shrink-0 flex flex-col sm:flex-row gap-2.5">
                    <a href="{{ route('quotation.create') }}" class="px-5 py-2.5 rounded-xl bg-aw-gold text-white font-bold text-xs hover:bg-amber-600 transition-all shadow-md text-center">
                        ⚡ Buat Custom Quotation
                    </a>
                    <a href="{{ $siteSettings->whatsapp_url }}?text={{ urlencode('Halo Admin AW Tour, saya ingin tanya paket open trip dan rombongan') }}"
                       target="_blank" 
                       class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-500 transition-all shadow-md text-center flex items-center justify-center gap-2">
                        <span>Konsultasi WA</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Katalog Destinasi Wisata Rombongan — AW Tour Operator')

@section('content')

<!-- HEADER BANNER -->
<section class="aw-subhero" style="background-image: url('{{ asset('images/laut-bg.png') }}');">
    <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-[1px] -z-10"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/25 to-transparent -z-10"></div>
    <div class="max-w-7xl mx-auto w-full relative z-10">
        <div class="text-center max-w-2xl mx-auto space-y-2.5">
            <span class="inline-block px-3 py-0.5 rounded-full bg-slate-900/80 text-aw-gold text-[10px] font-semibold uppercase tracking-wider border border-aw-gold/40 shadow-sm">
                Katalog Wisata B2B
            </span>
            <h1 class="aw-page-title drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">
                Katalog Destinasi Tour Rombongan
            </h1>
            <p class="aw-page-subtitle drop-shadow-[0_1px_4px_rgba(0,0,0,0.9)]">
                Jelajahi berbagai pilihan destinasi wisata populer untuk paket Studi Tour, Capacity Building, dan Family Gathering.
            </p>
        </div>
    </div>
</section>

<!-- FILTER & SEARCH BAR SECTION -->
<div class="relative w-full py-3.5 bg-white border-b border-slate-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('destinations.index') }}" method="GET" class="flex flex-col md:flex-row items-center justify-between gap-3">
            
            <!-- Location Type Filter Tabs -->
            <div class="flex flex-wrap items-center gap-1.5 w-full md:w-auto">
                <a href="{{ route('destinations.index') }}" 
                   class="px-3 py-1.5 rounded-full text-[11px] font-semibold transition-all {{ !request('location_type') ? 'bg-aw-navy text-aw-gold shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua Destinasi
                </a>

                <a href="{{ route('destinations.index', ['location_type' => 'lokal']) }}" 
                   class="px-3 py-1.5 rounded-full text-[11px] font-semibold transition-all {{ request('location_type') === 'lokal' ? 'bg-aw-navy text-aw-gold shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Destinasi Lokal (Domestik)
                </a>

                <a href="{{ route('destinations.index', ['location_type' => 'luar_negeri']) }}" 
                   class="px-3 py-1.5 rounded-full text-[11px] font-semibold transition-all {{ request('location_type') === 'luar_negeri' ? 'bg-aw-navy text-aw-gold shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Destinasi Luar Negeri (Internasional)
                </a>
            </div>

            <!-- Search Bar -->
            <div class="w-full md:w-64 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau lokasi..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-full border-slate-300 text-xs focus:border-aw-gold focus:ring-aw-gold">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

        </form>
    </div>
</div>

<!-- CATALOG GRID SECTION -->
<div class="py-8 bg-gradient-to-b from-[#FAF7F2] via-[#F2ECE3] to-[#EAE2D6] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($destinations->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($destinations as $dest)
                    <div class="bg-white rounded-2xl overflow-hidden border border-stone-200/90 shadow-md shadow-slate-900/5 hover:shadow-xl transition-all flex flex-col justify-between group">
                        
                        <div>
                            <!-- Visual Banner Card -->
                            <div class="relative h-40 bg-gradient-to-br from-slate-800 via-slate-900 to-aw-navy overflow-hidden">
                                @if($dest->cover_image)
                                    <img src="{{ $dest->cover_image }}" alt="{{ $dest->name }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-aw-navy/90 via-transparent to-transparent z-10"></div>
                                
                                <span class="absolute top-2.5 left-2.5 z-20 bg-aw-navy/90 backdrop-blur-sm text-aw-mint text-[10px] font-semibold px-2.5 py-0.5 rounded-full border border-aw-sage/30">
                                    {{ $dest->location_type === 'luar_negeri' ? 'Luar Negeri' : 'Lokal' }}
                                </span>

                                <div class="absolute bottom-2.5 left-3 right-3 z-20">
                                    <h3 class="font-display font-bold text-base text-white group-hover:text-aw-gold transition-colors leading-tight">
                                        {{ $dest->name }}
                                    </h3>
                                    <p class="text-[11px] text-slate-300 flex items-center gap-1 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $dest->location }}
                                    </p>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-4 space-y-3">
                                <p class="text-slate-600 text-xs line-clamp-2 leading-relaxed">
                                    {{ $dest->short_description }}
                                </p>

                                <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <div>
                                        <span class="text-[10px] uppercase text-slate-500 block font-semibold">Mulai Dari</span>
                                        <span class="font-extrabold text-aw-navy text-sm">{{ $dest->formatted_price }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] uppercase text-slate-500 block font-semibold">Min. Peserta</span>
                                        <span class="font-semibold text-slate-700 text-xs">{{ $dest->min_pax }} Pax</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Buttons -->
                        <div class="p-4 pt-0 flex items-center gap-2.5">
                            <a href="{{ route('destinations.show', $dest->slug) }}" 
                               class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-aw-navy text-xs font-bold py-2 rounded-lg transition-colors">
                                Detail Paket
                            </a>
                            <a href="{{ route('quotation.create') }}?destination_id={{ $dest->id }}" 
                               class="flex-1 text-center bg-aw-gold hover:bg-aw-gold-600 text-white text-xs font-bold py-2 rounded-lg shadow-sm transition-colors">
                                Quotation
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- PAGINATION -->
            <div class="pt-10">
                {{ $destinations->links() }}
            </div>
        @else
            <!-- EMPTY STATE -->
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 max-w-lg mx-auto space-y-4">
                <span class="text-4xl block">🔍</span>
                <h3 class="font-display font-bold text-xl text-aw-navy">Destinasi Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500">
                    Maaf, tidak ada destinasi wisata yang sesuai dengan pencarian atau filter pilihan Anda.
                </p>
                <a href="{{ route('destinations.index') }}" class="inline-block bg-aw-navy text-white text-xs font-bold px-6 py-2.5 rounded-full shadow">
                    Reset Filter Pencarian
                </a>
            </div>
        @endif

    </div>
</div>

@endsection

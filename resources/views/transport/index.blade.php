@extends('layouts.app')

@section('title', 'Pilihan Transportasi — AW Tour Operator')
@section('meta_description', 'Pilihan armada transportasi untuk perjalanan rombongan AW Tour Operator.')

@section('content')
<section class="aw-subhero" style="background-image: url('{{ asset('images/laut-bg.png') }}');">
    <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-[1px] -z-10"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/25 to-transparent -z-10"></div>
    <div class="max-w-7xl mx-auto w-full relative z-10">
        <div class="text-center max-w-2xl mx-auto space-y-2.5">
            <span class="inline-block px-3 py-0.5 rounded-full bg-slate-900/80 text-aw-gold text-[10px] font-semibold uppercase tracking-wider border border-aw-gold/40 shadow-sm">
                Armada Perjalanan
            </span>
            <h1 class="aw-page-title drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">
                Pilihan Transportasi
            </h1>
            <p class="aw-page-subtitle drop-shadow-[0_1px_4px_rgba(0,0,0,0.9)]">
                Informasi armada dan tipe kendaraan untuk membantu menyesuaikan perjalanan rombongan Anda.
            </p>
        </div>
    </div>
</section>

<section class="py-8 bg-gradient-to-b from-[#FAF7F2] via-[#F2ECE3] to-[#EAE2D6] min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs sm:text-sm text-amber-900">
            <strong class="block mb-0.5">Informasi harga</strong>
            Harga merupakan estimasi dan dapat berubah sesuai tanggal, rute, durasi, kebutuhan perjalanan, dan ketersediaan armada.
        </div>

        <div>
            <div class="mb-5">
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#9A6228]">Armada perjalanan</p>
                <h2 class="font-display text-lg sm:text-xl font-bold text-aw-navy">Kendaraan Rombongan</h2>
            </div>
            @if($vehicles->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($vehicles as $vehicle)
                        <article class="bg-white rounded-2xl overflow-hidden shadow-md border border-stone-200/90 flex flex-col">
                            <div class="relative h-40 bg-gradient-to-br from-slate-900 to-aw-navy">
                                @if($vehicle->image)
                                    <img src="{{ $vehicle->image }}" alt="{{ $vehicle->name }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                                <div class="absolute bottom-3 left-4 right-4">
                                    @if($vehicle->capacity)<span class="inline-block mb-1.5 px-2.5 py-0.5 rounded-full bg-aw-gold text-white text-[10px] font-bold">{{ $vehicle->capacity }}</span>@endif
                                    <h3 class="font-display text-base sm:text-lg font-bold text-white">{{ $vehicle->name }}</h3>
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex-1 flex flex-col gap-3">
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $vehicle->description }}</p>
                                @if($vehicle->features)
                                    <ul class="flex flex-wrap gap-1.5">
                                        @foreach($vehicle->features as $feature)
                                            <li class="px-2 py-0.5 rounded-md bg-slate-100 text-[11px] text-slate-600">{{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                <div class="mt-auto pt-3 border-t border-slate-100">
                                    @if($vehicle->price_label)<p class="font-display font-bold text-sm sm:text-base text-[#9A6228] mb-3">{{ $vehicle->price_label }}</p>@endif
                                    <a href="{{ route('quotation.create', ['transport' => $vehicle->name]) }}" class="block text-center bg-aw-navy hover:bg-aw-gold text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-colors">Ajukan Quotation</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="rounded-2xl bg-white p-6 text-center text-xs text-slate-500">Informasi armada akan segera diperbarui.</p>
            @endif
        </div>



        <div class="bg-aw-navy text-white rounded-2xl p-6 sm:p-8 text-center space-y-3">
            <h2 class="font-display text-lg sm:text-xl font-bold">Belum yakin armada yang sesuai?</h2>
            <p class="max-w-xl mx-auto text-xs sm:text-sm text-slate-300">Ceritakan kebutuhan perjalanan rombongan Anda. Tim AW Tour akan membantu menyiapkan pilihan yang sesuai.</p>
            <a href="{{ route('quotation.create') }}" class="inline-flex px-5 py-2.5 rounded-full bg-aw-gold hover:bg-amber-600 text-white font-bold text-xs">Mulai Quotation</a>
        </div>
    </div>
</section>
@endsection

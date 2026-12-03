@extends('layouts.admin')

@section('title', 'Tambah Destinasi Wisata — Admin Control Panel')
@section('page_title', 'Tambah Destinasi Wisata Baru')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Top back button --}}
    <div>
        <a href="{{ route('admin.destinations.index') }}" 
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#101726] hover:bg-[#151e33] text-slate-300 hover:text-white border border-white/[0.06] text-xs font-semibold transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Destinasi</span>
        </a>
    </div>

    {{-- Create Form Card --}}
    <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-[#101726] rounded-2xl p-6 sm:p-8 border border-white/[0.06] shadow-xl space-y-6">
        @csrf

        <div class="border-b border-white/[0.06] pb-4">
            <h2 class="text-base font-bold text-white">Formulir Destinasi Wisata</h2>
            <p class="text-xs text-slate-400 mt-1">Lengkapi informasi destinasi untuk ditampilkan pada katalog paket tour rombongan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">

            {{-- Kategori Layanan --}}
            <div class="space-y-1.5 sm:col-span-1">
                <label for="category_id" class="block text-xs font-medium text-slate-300">
                    Kategori Layanan <span class="text-rose-400">*</span>
                </label>
                <select name="category_id" id="category_id" required 
                        class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Lokasi Type (Lokal vs Luar Negeri) --}}
            <div class="space-y-1.5 sm:col-span-1">
                <label for="location_type" class="block text-xs font-medium text-slate-300">
                    Cakupan Wilayah <span class="text-rose-400">*</span>
                </label>
                <select name="location_type" id="location_type" required 
                        class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                    <option value="lokal" {{ old('location_type', 'lokal') == 'lokal' ? 'selected' : '' }}>Destinasi Lokal (Domestik)</option>
                    <option value="luar_negeri" {{ old('location_type') == 'luar_negeri' ? 'selected' : '' }}>Destinasi Luar Negeri (Internasional)</option>
                </select>
            </div>

            {{-- Nama Destinasi --}}
            <div class="space-y-1.5 sm:col-span-1">
                <label for="name" class="block text-xs font-medium text-slate-300">
                    Nama Destinasi <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                       placeholder="Contoh: Bromo Sunrise & Savana" 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
            </div>

            {{-- Lokasi --}}
            <div class="space-y-1.5 sm:col-span-1">
                <label for="location" class="block text-xs font-medium text-slate-300">
                    Lokasi Wilayah / Kota <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="location" id="location" value="{{ old('location') }}" required 
                       placeholder="Contoh: Probolinggo & Pasuruan, Jawa Timur" 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
            </div>

            {{-- Estimasi Harga Min & Max --}}
            <div class="space-y-1.5">
                <label for="min_price" class="block text-xs font-medium text-slate-300">
                    Harga Mulai Dari (Rp) <span class="text-rose-400">*</span>
                </label>
                <input type="number" name="min_price" id="min_price" value="{{ old('min_price', 0) }}" min="0" required 
                       placeholder="Contoh: 650000" 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
            </div>

            <div class="space-y-1.5">
                <label for="max_price" class="block text-xs font-medium text-slate-300">
                    Harga Maksimum (Rp, Opsional)
                </label>
                <input type="number" name="max_price" id="max_price" value="{{ old('max_price') }}" min="0" 
                       placeholder="Contoh: 1200000" 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
            </div>

            {{-- Min Pax --}}
            <div class="space-y-1.5 sm:col-span-1">
                <label for="min_pax" class="block text-xs font-medium text-slate-300">
                    Minimum Peserta (Pax) <span class="text-rose-400">*</span>
                </label>
                <input type="number" name="min_pax" id="min_pax" value="{{ old('min_pax', 20) }}" min="1" required 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
            </div>

            {{-- Cover Image --}}
            <div class="space-y-1.5 sm:col-span-1">
                <label class="block text-xs font-medium text-slate-300">
                    Gambar Cover Destinasi
                </label>
                <input type="file" name="cover_image" accept="image/*" 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-slate-300 rounded-xl px-3 py-1.5 text-xs file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:bg-blue-600 file:text-white hover:file:bg-blue-500">
                <input type="text" name="cover_image_url" value="{{ old('cover_image_url') }}" 
                       placeholder="Atau URL gambar web (https://...)" 
                       class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner mt-1.5">
            </div>

            {{-- Deskripsi Singkat --}}
            <div class="space-y-1.5 sm:col-span-2">
                <label for="short_description" class="block text-xs font-medium text-slate-300">
                    Deskripsi Singkat (Tampil di Card Katalog) <span class="text-rose-400">*</span>
                </label>
                <textarea name="short_description" id="short_description" rows="2" required 
                          placeholder="Jelaskan ringkasan daya tarik destinasi dalam 1-2 kalimat..." 
                          class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('short_description') }}</textarea>
            </div>

            {{-- Deskripsi Lengkap --}}
            <div class="space-y-1.5 sm:col-span-2">
                <label for="description" class="block text-xs font-medium text-slate-300">
                    Deskripsi Lengkap Destinasi (Opsional)
                </label>
                <textarea name="description" id="description" rows="3" 
                          placeholder="Penjelasan detail tentang destinasi, keunggulan, fasilitas, dan daya tarik wisata..." 
                          class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('description') }}</textarea>
            </div>

            {{-- Itinerary --}}
            <div class="space-y-1.5 sm:col-span-2">
                <label for="itinerary" class="block text-xs font-medium text-slate-300">Itinerary (satu hari per baris)</label>
                <textarea name="itinerary" id="itinerary" rows="4" placeholder="Hari 1 | Surabaya ke Malang | Berangkat pagi dan check-in hotel" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('itinerary') }}</textarea>
                <span class="text-[10px] text-slate-500">Format tiap baris: Hari | Judul kegiatan | Rincian. Pisahkan ketiga bagian dengan karakter |.</span>
            </div>

            {{-- Fasilitas Termasuk (Inclusions) --}}
            <div class="space-y-1.5">
                <label for="inclusions" class="block text-xs font-medium text-slate-300">
                    Fasilitas Termasuk (Inclusions)
                </label>
                <textarea name="inclusions" id="inclusions" rows="4" 
                          placeholder="Satu item per baris:&#10;Transportasi Bus AC&#10;Tiket Masuk Lokasi&#10;Makan 3x sehari&#10;Tour Leader & Guide" 
                          class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('inclusions') }}</textarea>
                <span class="text-[10px] text-slate-500">Ketik setiap fasilitas di baris baru.</span>
            </div>

            {{-- Fasilitas Tidak Termasuk (Exclusions) --}}
            <div class="space-y-1.5">
                <label for="exclusions" class="block text-xs font-medium text-slate-300">
                    Tidak Termasuk (Exclusions)
                </label>
                <textarea name="exclusions" id="exclusions" rows="4" 
                          placeholder="Satu item per baris:&#10;Pengeluaran pribadi&#10;Oleh-oleh&#10;Tip guide & driver sukarela" 
                          class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('exclusions') }}</textarea>
                <span class="text-[10px] text-slate-500">Ketik setiap item di baris baru.</span>
            </div>

            {{-- Catatan Tambahan (Notes) --}}
            <div class="space-y-1.5 sm:col-span-2">
                <label for="notes" class="block text-xs font-medium text-slate-300">
                    Catatan Penting Perjalanan (Notes)
                </label>
                <textarea name="notes" id="notes" rows="2" 
                          placeholder="Contoh: Peserta diwajibkan membawa jaket tebal karena suhu udara dingin di malam hari." 
                          class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('notes') }}</textarea>
            </div>

            {{-- Checkboxes --}}
            <div class="sm:col-span-2 flex flex-wrap items-center gap-6 pt-3 border-t border-white/[0.06]">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} 
                           class="w-4 h-4 rounded bg-[#0B0F19] border-white/20 text-blue-600 focus:ring-blue-500 focus:ring-offset-0">
                    <span class="font-semibold text-slate-200">Aktifkan di Katalog Website</span>
                </label>

                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} 
                           class="w-4 h-4 rounded bg-[#0B0F19] border-white/20 text-amber-500 focus:ring-amber-500 focus:ring-offset-0">
                    <span class="font-semibold text-amber-400">Tampilkan sebagai Destinasi Unggulan</span>
                </label>
            </div>

        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.06]">
            <a href="{{ route('admin.destinations.index') }}" 
               class="px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-[#151e33] text-slate-300 font-semibold text-xs transition-colors border border-white/[0.06]">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-lg shadow-blue-500/25 transition-all">
                Simpan Destinasi Baru
            </button>
        </div>

    </form>

</div>

@endsection

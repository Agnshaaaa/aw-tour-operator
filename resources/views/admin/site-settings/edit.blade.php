@extends('layouts.admin')
@section('title', 'Pengaturan Situs — Admin AW Tour')
@section('page_title', 'Pengaturan Halaman Publik (Site Settings)')
@section('content')
<div class="mx-auto max-w-4xl rounded-2xl border border-white/[0.06] bg-[#101726] p-6 sm:p-8 shadow-xl">
    <p class="mb-6 text-xs text-slate-400">Kelola konten dinamis yang tampil di halaman publik (Hero, Navbar, Footer, dan WhatsApp).</p>
    <form action="{{ route('admin.site-settings.update') }}" method="POST" class="space-y-8 text-xs">
        @csrf @method('PUT')
        
        <div class="space-y-5">
            <h3 class="text-sm font-bold text-blue-400 border-b border-white/[0.06] pb-2.5">Identitas Brand</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2 space-y-1.5"><label for="company_name" class="block text-xs font-medium text-slate-300">Nama Perusahaan *</label><input id="company_name" name="company_name" required maxlength="160" value="{{ old('company_name', $settings->company_name) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">@error('company_name')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                <div class="sm:col-span-2 space-y-1.5"><label for="site_title" class="block text-xs font-medium text-slate-300">Site Title (Meta & Browser Tab) *</label><input id="site_title" name="site_title" required maxlength="160" value="{{ old('site_title', $settings->site_title) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="AW Tour Operator Surabaya">@error('site_title')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
            </div>
        </div>

        <div class="space-y-5">
            <h3 class="text-sm font-bold text-blue-400 border-b border-white/[0.06] pb-2.5">Hero Section (Landing Page)</h3>
            <div class="grid grid-cols-1 gap-4">
                <div class="space-y-1.5"><label for="hero_heading" class="block text-xs font-medium text-slate-300">Hero Heading (Judul Utama) *</label><input id="hero_heading" name="hero_heading" required maxlength="255" value="{{ old('hero_heading', $settings->hero_heading) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="Wujudkan Perjalanan Rombongan Impian">@error('hero_heading')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                <div class="space-y-1.5"><label for="hero_subheading" class="block text-xs font-medium text-slate-300">Hero Subheading (Deskripsi Singkat)</label><textarea id="hero_subheading" name="hero_subheading" rows="3" maxlength="500" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="Spesialis Group Customized Tour di Surabaya...">{{ old('hero_subheading', $settings->hero_subheading) }}</textarea><p class="text-[10px] text-slate-500">Maksimal 500 karakter</p>@error('hero_subheading')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
            </div>
        </div>

        <div class="space-y-5">
            <h3 class="text-sm font-bold text-blue-400 border-b border-white/[0.06] pb-2.5">Profil & Kontak</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2 space-y-1.5"><label for="profile_description" class="block text-xs font-medium text-slate-300">Deskripsi Company Profile</label><textarea id="profile_description" name="profile_description" rows="4" maxlength="2000" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('profile_description', $settings->profile_description) }}</textarea>@error('profile_description')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                <div class="space-y-1.5"><label for="location" class="block text-xs font-medium text-slate-300">Lokasi</label><input id="location" name="location" maxlength="255" value="{{ old('location', $settings->location) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="Surabaya, Jawa Timur">@error('location')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                <div class="space-y-1.5"><label for="operational_hours" class="block text-xs font-medium text-slate-300">Jam Operasional</label><input id="operational_hours" name="operational_hours" maxlength="255" value="{{ old('operational_hours', $settings->operational_hours) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="Senin - Sabtu (08.00 - 17.00 WIB)">@error('operational_hours')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                <div class="space-y-1.5"><label for="whatsapp_number" class="block text-xs font-medium text-slate-300">Nomor WhatsApp *</label><input id="whatsapp_number" name="whatsapp_number" required maxlength="30" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" placeholder="628123456789" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner"><p class="text-[10px] text-slate-500">Format internasional tanpa tanda +</p>@error('whatsapp_number')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                <div class="space-y-1.5"><label for="email" class="block text-xs font-medium text-slate-300">Email Publik</label><input id="email" type="email" name="email" maxlength="255" value="{{ old('email', $settings->email) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="info@awtour.com">@error('email')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
            </div>
        </div>

        <div class="space-y-5">
            <h3 class="text-sm font-bold text-blue-400 border-b border-white/[0.06] pb-2.5">Partner & Footer</h3>
            <div class="grid grid-cols-1 gap-4">
                <div class="space-y-1.5"><label for="partners_text" class="block text-xs font-medium text-slate-300">Partner/Klien (satu nama per baris)</label><textarea id="partners_text" name="partners_text" rows="5" maxlength="3000" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="ITS Surabaya&#10;UNAIR&#10;UNESA">{{ old('partners_text', implode("\n", $settings->partners ?? [])) }}</textarea><p class="text-[10px] text-slate-500">Hanya cantumkan nama partner/klien yang diizinkan untuk dipublikasikan.</p>@error('partners_text')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
                <div class="space-y-1.5"><label for="footer_text" class="block text-xs font-medium text-slate-300">Footer Copyright Text</label><textarea id="footer_text" name="footer_text" rows="2" maxlength="500" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner" placeholder="AW Tour Operator Surabaya. All rights reserved.">{{ old('footer_text', $settings->footer_text) }}</textarea>@error('footer_text')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror</div>
            </div>
        </div>

        <div class="flex justify-end border-t border-white/[0.06] pt-5">
            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition-all">
                Simpan Pengaturan Situs
            </button>
        </div>
    </form>
</div>
@endsection

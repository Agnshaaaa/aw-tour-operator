@extends('layouts.admin')
@section('title', 'Edit Open Trip — Admin AW Tour')
@section('page_title', 'Edit Jadwal Open Trip')
@section('content')
<div class="max-w-4xl mx-auto rounded-2xl border border-white/[0.06] bg-[#101726] p-6 sm:p-8 shadow-xl">
    <form action="{{ route('admin.open-trips.update', $openTrip->id) }}" method="POST" class="space-y-6 text-xs">
        @csrf @method('PUT')

        <div class="space-y-1.5">
            <label for="destination_id" class="block text-xs font-medium text-slate-300">Destinasi Terkait *</label>
            <select name="destination_id" id="destination_id" required class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                <option value="">Pilih Destinasi</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}" {{ old('destination_id', $openTrip->destination_id) == $dest->id ? 'selected' : '' }}>{{ $dest->name }} ({{ $dest->location }})</option>
                @endforeach
            </select>
            @error('destination_id')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-1.5">
            <label for="title" class="block text-xs font-medium text-slate-300">Judul Open Trip *</label>
            <input type="text" name="title" id="title" required value="{{ old('title', $openTrip->title) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
            @error('title')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="departure_date" class="block text-xs font-medium text-slate-300">Tanggal Keberangkatan *</label>
                <input type="date" name="departure_date" id="departure_date" required value="{{ old('departure_date', $openTrip->departure_date->format('Y-m-d')) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                @error('departure_date')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-1.5">
                <label for="return_date" class="block text-xs font-medium text-slate-300">Tanggal Kepulangan *</label>
                <input type="date" name="return_date" id="return_date" required value="{{ old('return_date', $openTrip->return_date->format('Y-m-d')) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                @error('return_date')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="space-y-1.5">
                <label for="quota" class="block text-xs font-medium text-slate-300">Total Kuota Pax *</label>
                <input type="number" name="quota" id="quota" min="1" required value="{{ old('quota', $openTrip->quota) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                @error('quota')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-1.5">
                <label for="registered" class="block text-xs font-medium text-slate-300">Sudah Terdaftar</label>
                <input type="number" name="registered" id="registered" min="0" value="{{ old('registered', $openTrip->registered) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                @error('registered')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-1.5">
                <label for="price_per_person" class="block text-xs font-medium text-slate-300">Harga per Pax (Rp) *</label>
                <input type="number" name="price_per_person" id="price_per_person" min="0" required value="{{ old('price_per_person', $openTrip->price_per_person) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                @error('price_per_person')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="status" class="block text-xs font-medium text-slate-300">Status Trip *</label>
            <select name="status" id="status" required class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
                <option value="open" {{ old('status', $openTrip->status) === 'open' ? 'selected' : '' }}>Open (Buka Pendaftaran)</option>
                <option value="closed" {{ old('status', $openTrip->status) === 'closed' ? 'selected' : '' }}>Closed (Pendaftaran Ditutup)</option>
                <option value="completed" {{ old('status', $openTrip->status) === 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
            </select>
            @error('status')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-1.5">
            <label for="highlight" class="block text-xs font-medium text-slate-300">Highlight / Ringkasan Trip</label>
            <textarea name="highlight" id="highlight" rows="4" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('highlight', $openTrip->highlight) }}</textarea>
            @error('highlight')<p class="mt-1 text-rose-400 text-xs">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.06]">
            <a href="{{ route('admin.open-trips.index') }}" class="rounded-xl bg-[#0B0F19] hover:bg-[#151e33] border border-white/[0.06] px-5 py-2.5 text-xs text-slate-300 font-medium transition-colors">Batal</a>
            <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition-all">Perbarui Jadwal Open Trip</button>
        </div>
    </form>
</div>
@endsection

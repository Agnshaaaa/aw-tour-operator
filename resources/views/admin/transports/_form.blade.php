@csrf
@if($offering->exists) @method('PUT') @endif
<input type="hidden" name="display_group" value="{{ old('display_group', $offering->display_group ?? 'vehicle') }}">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">
    <div class="sm:col-span-2">
        <label for="name" class="block text-xs font-medium text-slate-300 mb-2">Nama armada *</label>
        <input id="name" name="name" required maxlength="120" value="{{ old('name', $offering->name) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
        @error('name')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="capacity" class="block text-xs font-medium text-slate-300 mb-2">Kapasitas</label>
        <input id="capacity" name="capacity" maxlength="120" value="{{ old('capacity', $offering->capacity) }}" placeholder="Contoh: 30–35 seat" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
    </div>
    <div>
        <label for="price_label" class="block text-xs font-medium text-slate-300 mb-2">Informasi harga</label>
        <input id="price_label" name="price_label" maxlength="160" value="{{ old('price_label', $offering->price_label) }}" placeholder="Contoh: Mulai dari Rp.../hari" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
    </div>
    <div class="sm:col-span-2">
        <label for="description" class="block text-xs font-medium text-slate-300 mb-2">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('description', $offering->description) }}</textarea>
    </div>
    <div class="sm:col-span-2">
        <label for="features" class="block text-xs font-medium text-slate-300 mb-2">Fitur (satu per baris)</label>
        <textarea id="features" name="features" rows="3" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">{{ old('features', is_array($offering->features) ? implode("\n", $offering->features) : '') }}</textarea>
    </div>
    <div class="sm:col-span-2">
        <label for="image" class="block text-xs font-medium text-slate-300 mb-2">Gambar armada</label>
        @if($offering->image)<img src="{{ $offering->image }}" alt="{{ $offering->name }}" class="mb-3 h-36 w-full sm:w-64 rounded-xl object-cover border border-white/[0.06]">@endif
        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-slate-300 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner mb-3">
        <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="Atau masukkan URL gambar https://..." class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
        @error('image')<p class="mt-1 text-rose-400">{{ $message }}</p>@enderror
        @if($offering->image)<label class="block text-xs font-medium text-slate-300 mt-2"><input type="checkbox" name="remove_image" value="1" class="rounded border-white/10 bg-[#0B0F19] text-blue-600 focus:ring-blue-500"> Hapus gambar saat ini</label>@endif
    </div>
    <div>
        <label for="sort_order" class="block text-xs font-medium text-slate-300 mb-2">Urutan tampil</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $offering->sort_order ?? 0) }}" class="block w-full bg-[#0B0F19] border border-white/[0.06] text-white placeholder-slate-500 rounded-xl px-4 py-2.5 text-xs transition-all focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-inner">
    </div>
    <div class="flex items-center pt-5">
        <label class="flex items-center gap-2 text-xs font-medium text-slate-300 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $offering->exists ? $offering->is_active : true)) class="rounded border-white/10 bg-[#0B0F19] text-blue-600 focus:ring-blue-500 w-4 h-4">
            <span>Tampilkan di website</span>
        </label>
    </div>
</div>
<div class="flex justify-end gap-3 border-t border-white/[0.06] pt-5 mt-6">
    <a href="{{ route('admin.transports.index') }}" class="rounded-xl bg-[#0B0F19] hover:bg-[#151e33] border border-white/[0.06] px-5 py-2.5 text-xs text-slate-300 font-medium transition-colors">Batal</a>
    <button type="submit" class="rounded-xl bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-blue-500/25 transition-all">Simpan</button>
</div>

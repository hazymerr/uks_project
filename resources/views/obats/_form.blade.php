@php
    $obat ??= null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    {{-- Nama Obat --}}
    <div>
        <label for="nama_obat" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nama Obat / Perlengkapan P3K <span class="text-rose-600">*</span>
        </label>
        <input type="text"
               id="nama_obat"
               name="nama_obat"
               value="{{ old('nama_obat', $obat?->nama_obat) }}"
               placeholder="Contoh: Paracetamol"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('nama_obat') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        @error('nama_obat')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kategori --}}
    <div>
        <label for="kategori" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Kategori Obat <span class="text-rose-600">*</span>
        </label>
        <input type="text"
               id="kategori"
               name="kategori"
               list="kategori-options"
               value="{{ old('kategori', $obat?->kategori) }}"
               placeholder="Contoh: Obat Demam, Obat Maag, Perlengkapan P3K"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('kategori') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        <datalist id="kategori-options">
            <option value="Obat Demam">
            <option value="Obat Maag">
            <option value="Obat Flu & Batuk">
            <option value="Antiseptik">
            <option value="Perlengkapan P3K">
            <option value="Vitamin & Suplemen">
        </datalist>
        @error('kategori')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jumlah Stok --}}
    <div>
        <label for="jumlah_stok" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Jumlah Stok <span class="text-rose-600">*</span>
        </label>
        <input type="number"
               id="jumlah_stok"
               name="jumlah_stok"
               min="0"
               step="1"
               value="{{ old('jumlah_stok', $obat?->jumlah_stok ?? 0) }}"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('jumlah_stok') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        <p class="mt-1 text-xs text-slate-500">Jumlah stok minimal 0 (tidak boleh negatif).</p>
        @error('jumlah_stok')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Satuan --}}
    <div>
        <label for="satuan" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Satuan <span class="text-rose-600">*</span>
        </label>
        <input type="text"
               id="satuan"
               name="satuan"
               list="satuan-options"
               value="{{ old('satuan', $obat?->satuan) }}"
               placeholder="Contoh: tablet, pcs, botol"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('satuan') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        <datalist id="satuan-options">
            <option value="tablet">
            <option value="kapsul">
            <option value="strip">
            <option value="botol">
            <option value="sachet">
            <option value="pcs">
            <option value="tube">
            <option value="roll">
        </datalist>
        @error('satuan')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal Kadaluarsa --}}
    <div class="md:col-span-2">
        <label for="tanggal_kadaluarsa" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Tanggal Kadaluarsa <span class="text-xs font-normal text-slate-400">(Opsional)</span>
        </label>
        <input type="date"
               id="tanggal_kadaluarsa"
               name="tanggal_kadaluarsa"
               value="{{ old('tanggal_kadaluarsa', optional($obat?->tanggal_kadaluarsa)->format('Y-m-d')) }}"
               class="w-full px-3.5 py-2.5 rounded-xl border @error('tanggal_kadaluarsa') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        @error('tanggal_kadaluarsa')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>

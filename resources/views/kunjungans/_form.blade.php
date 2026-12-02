@php
    $kunjungan ??= null;
    $selectedSiswaId = old('siswa_id', $kunjungan?->siswa_id ?? request('siswa_id'));
    $selectedObatId = old('obat_id', $kunjungan?->obat_id);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    {{-- Pilih Siswa --}}
    <div>
        <label for="siswa_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nama Siswa <span class="text-rose-600">*</span>
        </label>
        <select id="siswa_id"
                name="siswa_id"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border @error('siswa_id') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
            <option value="">-- Pilih Siswa --</option>
            @foreach ($siswas as $siswa)
                <option value="{{ $siswa->id }}" @selected((string) $selectedSiswaId === (string) $siswa->id)>
                    {{ $siswa->nama }} ({{ $siswa->kelas }} &bull; {{ $siswa->jurusan }})
                </option>
            @endforeach
        </select>
        @error('siswa_id')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tanggal Kunjungan --}}
    <div>
        <label for="tanggal_kunjungan" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Tanggal Kunjungan <span class="text-rose-600">*</span>
        </label>
        <input type="date"
               id="tanggal_kunjungan"
               name="tanggal_kunjungan"
               value="{{ old('tanggal_kunjungan', $kunjungan?->tanggal_kunjungan?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('tanggal_kunjungan') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        @error('tanggal_kunjungan')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Pilih Obat --}}
    <div>
        <label for="obat_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Obat / Perlengkapan P3K yang Diberikan <span class="text-rose-600">*</span>
        </label>
        <select id="obat_id"
                name="obat_id"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border @error('obat_id') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
            <option value="">-- Pilih Obat --</option>
            @foreach ($obats as $obat)
                @php
                    $isCurrentObat = (string) ($kunjungan?->obat_id ?? '') === (string) $obat->id;
                    $isOutOfStock = $obat->jumlah_stok < 1 && !$isCurrentObat;
                @endphp
                <option value="{{ $obat->id }}"
                        @selected((string) $selectedObatId === (string) $obat->id)
                        @disabled($isOutOfStock)>
                    {{ $obat->nama_obat }} &mdash; Stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }}{{ $obat->jumlah_stok < 1 ? ' (Habis)' : '' }}
                </option>
            @endforeach
        </select>
        @error('obat_id')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jumlah Obat --}}
    <div>
        <label for="jumlah_obat" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Jumlah Obat Diberikan <span class="text-rose-600">*</span>
        </label>
        <input type="number"
               id="jumlah_obat"
               name="jumlah_obat"
               min="1"
               step="1"
               value="{{ old('jumlah_obat', $kunjungan?->jumlah_obat ?? 1) }}"
               required
               class="w-full px-3.5 py-2.5 rounded-xl border @error('jumlah_obat') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">
        <p class="mt-1 text-xs text-slate-500">Stok obat akan otomatis berkurang sesuai jumlah yang diberikan.</p>
        @error('jumlah_obat')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    {{-- Keluhan --}}
    <div class="md:col-span-2">
        <label for="keluhan" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Keluhan Siswa <span class="text-rose-600">*</span>
        </label>
        <textarea id="keluhan"
                  name="keluhan"
                  rows="3"
                  placeholder="Jelaskan keluhan kesehatan yang dialami siswa..."
                  required
                  class="w-full px-3.5 py-2.5 rounded-xl border @error('keluhan') border-rose-400 bg-rose-50/40 @else border-slate-300 @enderror focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 text-sm outline-none transition">{{ old('keluhan', $kunjungan?->keluhan) }}</textarea>
        @error('keluhan')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>
